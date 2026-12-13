<?php

namespace App\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use RuntimeException;

class AiService
{
    public function ask(string $system, string $prompt, int $maxTokens = 400): string
    {
        if (! config('services.ai.enabled')) {
    throw new RuntimeException('AI abhi band hai.');
}
        $key   = config('services.gemini.key');
        $model = config('services.gemini.model');

        if (! $key || ! $model) {
            throw new RuntimeException('AI key ya model set nahi hai.');
        }

        try {
            $response = Http::withHeaders(['x-goog-api-key' => $key])
                ->timeout(20)
                ->post("https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent", [
                    'systemInstruction' => ['parts' => [['text' => $system]]],
                    'contents'          => [['role' => 'user', 'parts' => [['text' => $prompt]]]],
                    'generationConfig'  => ['maxOutputTokens' => $maxTokens],
                ]);
        } catch (ConnectionException $e) {
            Log::warning('AI timeout/connection: ' . $e->getMessage());
            throw new RuntimeException('AI abhi jawab nahi de raha, thori der baad try karein.');
        }

        if ($response->status() === 429) {
            throw new RuntimeException('AI ki limit poori ho gayi, thori der baad try karein.');
        }

        if ($response->failed()) {
            Log::warning('AI error', ['status' => $response->status(), 'body' => $response->body()]);
            throw new RuntimeException('AI abhi available nahi hai, thori der baad try karein.');
        }

        return trim($response->json('candidates.0.content.parts.0.text', ''));
    }
}