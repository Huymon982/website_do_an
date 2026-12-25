<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class ChatEndpoint
{
    public const GROQ = 'https://api.groq.com/openai/v1/chat/completions';

    public static function available(string $url): bool
    {
        return in_array($url, ['http://127.0.0.1:11434/api/chat', 'http://localhost:11434/api/chat'], true)
            || ($url === self::GROQ && filled(config('services.recommendations.key')));
    }

    public static function send(string $url, array $body)
    {
        $http = Http::withoutRedirecting()->connectTimeout(5)->timeout(180);
        if ($url !== self::GROQ) {
            return $http->post($url, $body);
        }
        $messages = $body['messages'];
        $messages[0]['content'] .= ' Return JSON only with exactly these string fields: '.implode(', ', $body['format']['required']);
        foreach ($messages as &$message) {
            $message['content'] = str_replace('/no_think', '', $message['content']);
        }
        unset($message);
        return $http->withToken(config('services.recommendations.key'))->timeout(60)->post($url, [
            'model'=>$body['model'], 'messages'=>$messages,
            'response_format'=>['type'=>'json_object'], 'reasoning_effort'=>'low',
            'include_reasoning'=>false, 'max_completion_tokens'=>1600,
        ]);
    }
}