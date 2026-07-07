<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class ClaudeService
{
    private string $apiKey;
    private string $model = 'claude-3-5-sonnet-20241022';

    public function __construct()
    {
        $this->apiKey = config('services.claude.key');
    }

    public function chat(string $context, string $message): string
    {
        $response = Http::withHeaders([
            'x-api-key'         => $this->apiKey,
            'anthropic-version' => '2023-06-01',
            'content-type'      => 'application/json',
        ])->post('https://api.anthropic.com/v1/messages', [
            'model'      => $this->model,
            'max_tokens' => 1024,
            'system'     => "You are a helpful assistant. Answer questions based solely on the document content below.\n\n---\n{$context}\n---",
            'messages'   => [
                ['role' => 'user', 'content' => $message],
            ],
        ]);

        return $response->json('content.0.text', 'No response from AI.');
    }
}
