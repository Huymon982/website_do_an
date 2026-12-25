<?php

namespace Tests\Feature;

use App\Models\AdminContent;
use App\Models\User;
use App\Services\Survey;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class SurveyTest extends TestCase
{
    use RefreshDatabase;

    public function test_submission_survives_failure_retry_refresh_and_stale_draft(): void
    {
        config(['services.recommendations.endpoint'=>'http://127.0.0.1:11434/api/chat']);
        $user = User::factory()->create(['role'=>'student']);
        $this->actingAs($user);
        $questions=Survey::questions();
        $answers=[];
        foreach ($questions as $key=>$question) {
            $answers[$key]=match($question->data['kind']){
                'choice'=>$question->data['options'][0], 'scale'=>'4', default=>'Vẽ'
            };
        }
        $body = ['version'=>Survey::version($questions),'revision'=>0,'completed'=>true,'answers'=>$answers];
        foreach (['q1_0'=>'8','q0_2'=>'C','bad'=>'x','q0_0'=>''] as $key=>$value) {
            $invalid=$body;
            $invalid['answers'][$key]=$value;
            $this->putJson('/student/assessment',$invalid)->assertUnprocessable();
        }
        $this->putJson('/student/assessment',$body)->assertOk()->assertJsonPath('report.snapshot.items.0.answer',$answers['q0_0']);
        $body['completed']=false;
        $this->putJson('/student/assessment',$body)->assertConflict();
        $this->assertNotNull($user->fresh()->assessment_completed_at);
        $analysis=array_fill_keys(['strength','practice','career','alternative','plan'],'Câu trả lời cho thấy sở thích vẽ.');
        $analysis['alternative']='Thiết kế sản phẩm giúp bạn thử ý tưởng.';
        Http::fakeSequence()->push([],503)->push(['message'=>['content'=>json_encode($analysis)]]);
        $url='/student/reports/1/analyze';
        $this->postJson($url)->assertStatus(503);
        $this->assertDatabaseCount('assessment_reports',1);
        $this->postJson($url)->assertOk()->assertJsonPath('recommendations.source','ai');
        $this->postJson($url)->assertOk();
        Http::assertSentCount(2);
        $this->get('/')->assertOk()->assertViewHas('publicContent',fn($content)=>$content['source']==='ai');
        $this->actingAs(User::factory()->create(['role'=>'admin']));
        $this->getJson('/admin/data/careers')->assertOk()->assertJsonStructure(['data'=>[['title','description','track']]])->assertJsonPath('total',2);
        $this->getJson('/admin/data/reports')->assertOk()->assertJsonPath('completed',1);
        $this->actingAs(User::factory()->create(['role'=>'student']))->postJson($url)->assertNotFound();
    }
}