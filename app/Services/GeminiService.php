<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use RuntimeException;

class GeminiService
{
    public function generate(string $userPrompt, string $context, array $history = []): array
    {
        $apiKey = (string) config('gemini.api_key');

        if ($apiKey === '') {
            throw new RuntimeException('Gemini is not configured.');
        }

        $history = collect($history)
            ->filter(fn (array $turn): bool => in_array($turn['role'] ?? '', ['user', 'model'], true)
                && is_string($turn['content'] ?? null))
            ->take(config('gemini.history_limit'))
            ->map(fn (array $turn): array => [
                'role' => $turn['role'],
                'parts' => [['text' => mb_substr(trim($turn['content']), 0, config('gemini.max_input_chars'))]],
            ])
            ->values()
            ->all();

        $prompt = $this->safePrompt($userPrompt);
        $contents = array_merge($history, [[
            'role' => 'user',
            'parts' => [['text' => "Verified store context:\n".$context."\n\nUser request:\n".$prompt]],
        ]]);

        $response = Http::timeout(config('gemini.timeout'))
            ->retry(config('gemini.retries'), 250)
            ->post($this->endpoint($apiKey), [
                'systemInstruction' => [
                    'parts' => [['text' => config('gemini.system_instruction')]],
                ],
                'contents' => $contents,
                'generationConfig' => [
                    'temperature' => config('gemini.temperature'),
                    'topP' => config('gemini.top_p'),
                    'maxOutputTokens' => config('gemini.max_output_tokens'),
                    'responseMimeType' => 'application/json',
                    'responseSchema' => [
                        'type' => 'object',
                        'properties' => [
                            'answer' => ['type' => 'string'],
                            'product_ids' => [
                                'type' => 'array',
                                'items' => ['type' => 'integer'],
                            ],
                        ],
                        'required' => ['answer', 'product_ids'],
                    ],
                ],
            ]);

        if (! $response->successful()) {
            throw new RuntimeException('Gemini request failed.');
        }

        $text = data_get($response->json(), 'candidates.0.content.parts.0.text');

        if (! is_string($text)) {
            throw new RuntimeException('Gemini returned an invalid response.');
        }

        $decoded = json_decode($text, true);

        if (! is_array($decoded) || ! is_string($decoded['answer'] ?? null) || ! is_array($decoded['product_ids'] ?? null)) {
            throw new RuntimeException('Gemini returned malformed output.');
        }

        return [
            'answer' => mb_substr(trim($decoded['answer']), 0, config('gemini.max_output_chars')),
            'product_ids' => collect($decoded['product_ids'])
                ->filter(fn ($id): bool => is_int($id) || ctype_digit((string) $id))
                ->map(fn ($id): int => (int) $id)
                ->unique()
                ->take(config('gemini.max_recommendations'))
                ->values()
                ->all(),
        ];
    }

    private function endpoint(string $apiKey): string
    {
        $base = rtrim((string) config('gemini.endpoint'), '/');
        $model = rawurlencode((string) config('gemini.model'));

        return "{$base}/models/{$model}:generateContent?key={$apiKey}";
    }

    private function safePrompt(string $prompt): string
    {
        $prompt = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/', ' ', $prompt) ?? $prompt;

        return mb_substr(trim($prompt), 0, config('gemini.max_input_chars'));
    }
}
