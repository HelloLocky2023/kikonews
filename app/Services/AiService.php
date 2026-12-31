<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Server-side AI assistant used ONLY for editorial assistance (quality checks,
 * summaries, SEO title suggestions). Never called from the browser.
 * Failures are swallowed so the site keeps working without AI.
 */
class AiService
{
    public function enabled(): bool
    {
        return (bool) config('services.ai.enabled') && ! empty(config('services.ai.key'));
    }

    public function chat(string $system, string $prompt): ?string
    {
        if (! $this->enabled()) return null;
        try {
            $res = Http::timeout(45)->connectTimeout(8)
                ->withToken(config('services.ai.key'))
                ->post(rtrim(config('services.ai.base'), '/') . '/chat/completions', [
                    'model' => config('services.ai.model', 'qwen-plus'),
                    'messages' => [
                        ['role' => 'system', 'content' => $system],
                        ['role' => 'user', 'content' => $prompt],
                    ],
                    'max_tokens' => 1200,
                ]);
            if ($res->successful()) return $res->json('choices.0.message.content');
            Log::warning('AI assistant returned ' . $res->status());
        } catch (\Throwable $e) {
            Log::warning('AI assistant unavailable: ' . $e->getMessage());
        }
        return null;
    }

    public function qualityCheck(string $text): ?array
    {
        $r = $this->chat(
            'You are an English copy editor. Reply with a short JSON object only: {"issues":[...],"score":1-10}. No prose.',
            "Check grammar, spelling, clarity, tone and factual overclaiming in this article excerpt:\n\n" . mb_substr($text, 0, 6000)
        );
        if (! $r) return null;
        if (preg_match('/\{.*\}/s', $r, $m)) {
            $d = json_decode($m[0], true);
            if (is_array($d)) return $d;
        }
        return ['issues' => [], 'score' => null, 'raw' => $r];
    }

    public function summarize(string $text): ?string
    {
        return $this->chat('Write one plain-English sentence (max 30 words) summarising the text. No preamble.', mb_substr($text, 0, 6000));
    }

    public function seoTitles(string $title): ?string
    {
        return $this->chat('Suggest 3 short SEO titles (max 60 chars each), one per line. No numbering.', $title);
    }
}
