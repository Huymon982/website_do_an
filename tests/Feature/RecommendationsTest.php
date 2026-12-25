<?php

namespace Tests\Feature;

use App\Models\User;
use App\Services\Recommendations;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class RecommendationsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        config(['services.recommendations.endpoint' => null]);
        Http::preventStrayRequests();
        \App\Models\AdminContent::create(['type'=>'questions','title'=>'Sở thích?','data'=>['kind'=>'text'],'is_active'=>true]);
    }

    public function test_local_ollama_response_is_used_for_text_and_speech(): void
    {
        config(['services.recommendations' => [
            'endpoint'=>'http://127.0.0.1:11434/api/chat', 'key'=>null, 'model'=>'qwen3:4b',
        ]]);
        Http::fake(['127.0.0.1:11434/*' => Http::response([
            'message'=>['content'=>'{"ids":["web"],"analysis":"Thử làm trang web."}'],
        ])]);
        $this->actingAs(User::factory()->create(['role'=>'student']));
        $this->putJson('/student/goal', ['goal'=>'lập trình web'])->assertOk()
            ->assertJsonPath('recommendations.analysis', 'Thử làm trang web.');
        Http::assertSent(fn ($request) => $request['think'] === false && $request['stream'] === false
            && !$request->hasHeader('Authorization'));
    }
    public function test_admin_can_only_read_suggestion_catalogs(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'admin']));
        $this->get('/admin')->assertOk()->assertDontSee('Cấu hình AI');
        $this->getJson('/admin/data/ai')->assertNotFound();
        foreach (Recommendations::TYPES as $type) {
            $url = '/admin/data/'.$type;
            $this->getJson($url)->assertOk()->assertJsonPath('data', [])->assertJsonPath('total', 0);
            $this->postJson($url, [])->assertNotFound();
            $this->putJson($url.'/1', [])->assertNotFound();
            $this->deleteJson($url.'/1')->assertNotFound();
        }
        $this->getJson('/admin/data/careers?search=web')->assertJsonPath('total', 0);
        $this->postJson('/admin/data/questions', [])->assertUnprocessable();
    }

    public function test_student_receives_ranked_suggestions_after_saving(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'student']));
        $this->get('/')->assertOk()->assertViewHas('publicContent', fn ($data) => !$data['personalized']);
        $this->getJson('/admin/data/careers')->assertForbidden();
        $this->putJson('/student/assessment', ['revision'=>0,'version'=>\App\Services\Survey::version(\App\Services\Survey::questions()),'answers'=>['q0_0'=>'thiết kế đồ họa'], 'completed'=>false])
            ->assertOk()->assertJsonPath('student.answers.q0_0','thiết kế đồ họa');
        $response = $this->putJson('/student/goal', ['goal'=>'lập trình web javascript']);
        foreach (Recommendations::TYPES as $type) {
            $response->assertOk()->assertJsonPath("recommendations.$type.0.id",'web');
        }
        $this->get('/')->assertViewHas('publicContent', fn ($data) => $data['courses'][0]['id'] === 'web');
    }

    public function test_ai_uses_only_matching_terms_and_caches_valid_ids(): void
    {
        config(['services.recommendations' => [
            'endpoint' => 'https://api.openai.com/v1/chat/completions', 'key' => 'test-key', 'model' => 'test-model',
        ]]);
        Http::fake(['api.openai.com/*' => Http::response([
            'choices' => [['message' => ['content' => '{"ids":["design","web"],"analysis":"Thử thiết kế một trang web."}']]],
        ])]);
        $this->actingAs(User::factory()->create(['role' => 'student']));
        $this->putJson('/student/assessment', ['revision'=>0,'version'=>\App\Services\Survey::version(\App\Services\Survey::questions()),'answers'=>['q0_0'=>'web'], 'completed'=>false])->assertOk();
        Http::assertNothingSent();
        $this->putJson('/student/goal', ['goal'=>'Học lập trình web secret123@example.test'])
            ->assertOk()->assertJsonPath('recommendations.source', 'ai')->assertJsonPath('recommendations.analysis','Thử thiết kế một trang web.')
            ->assertJsonPath('recommendations.careers.0.id', 'design');
        $this->get('/')->assertOk();
        Http::assertSentCount(1);
        Http::assertSent(fn ($request) => $request->hasHeader('Authorization', 'Bearer test-key')
            && $request['response_format']['type'] === 'json_schema' && $request['store'] === false
            && str_contains($request['messages'][1]['content'], 'web')
            && !str_contains($request->body(), 'secret123'));
    }

    public function test_invalid_ai_track_falls_back_to_local_recommendations(): void
    {
        config(['services.recommendations' => [
            'endpoint'=>'http://localhost:11434/v1/chat/completions', 'key'=>null, 'model'=>'test',
        ]]);
        Http::fake(['*' => Http::response(['choices'=>[['message'=>['content'=>'{"ids":["unknown"],"analysis":"Invalid"}']]]])]);
        $this->actingAs(User::factory()->create(['role'=>'student']));
        $this->putJson('/student/goal', ['goal'=>'lập trình web'])->assertOk()
            ->assertJsonPath('recommendations.source', 'local')
            ->assertJsonPath('recommendations.careers.0.id', 'web');
        Http::assertSentCount(1);
    }
}