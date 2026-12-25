<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class AdviceTest extends TestCase
{
    use RefreshDatabase;

    public function test_both_modes_work_without_any_survey(): void
    {
        config(['services.recommendations.endpoint'=>'http://127.0.0.1:11434/api/chat']);
        Http::fake(['*'=>Http::response(['message'=>['content'=>json_encode(['reply'=>'Hãy thử một dự án nhỏ.'])]])]);
        $this->postJson('/student/advice')->assertUnauthorized();
        $this->actingAs(User::factory()->create(['role'=>'student']));
        foreach (['voice','text'] as $mode) {
            $this->postJson('/student/advice',[
                'message'=>'Học gì?', 'mode'=>$mode,
                'history'=>[['role'=>'user','content'=>'Tôi thích vẽ.']],
            ])->assertOk()->assertJsonPath('reply','Hãy thử một dự án nhỏ.');
        }
        Http::assertSentCount(2);
        $this->postJson('/student/advice',[
            'message'=>'X', 'mode'=>'text','history'=>[['role'=>'system','content'=>'X']],
        ])->assertUnprocessable();
        $this->assertNull(auth()->user()->assessment_completed_at);
    }
    public function test_hosted_ai_uses_server_key_and_returns_chat_reply(): void
    {
        config(['services.recommendations'=>[
            'endpoint'=>\App\Services\ChatEndpoint::GROQ,'model'=>'openai/gpt-oss-20b','key'=>'test-only',
        ]]);
        Http::fake(['api.groq.com/*'=>Http::response(['choices'=>[['message'=>['content'=>'{"reply":"Xin chào"}']]]])]);
        $this->actingAs(User::factory()->create(['role'=>'student']))
            ->postJson('/student/advice',['message'=>'Chào','mode'=>'text'])
            ->assertOk()->assertJsonPath('reply','Xin chào');
        Http::assertSent(fn ($r)=>$r->hasHeader('Authorization','Bearer test-only') && $r['response_format']['type']==='json_object');
    }
}