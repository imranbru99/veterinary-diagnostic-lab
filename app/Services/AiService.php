<?php

namespace App\Services;

use App\Models\ChatLog;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class AiService
{
    /** @var array<int, array{q: string, a: string}> */
    protected array $faq = [
        [
            'q' => 'veterinary diagnostic lab boston chemistry panels',
            'a' => 'Pathlane runs chemistry, hematology, cytology, histopathology, STAT pathways, and courier pickups across Metro Massachusetts.',
        ],
        [
            'q' => 'chemistry panel tat window',
            'a' => 'Pathlane stores panel codes and expected report windows on the accession.',
        ],
        [
            'q' => 'stat pathway courier priority',
            'a' => 'STAT jobs flag courier priority and clinician alerts.',
        ],
        [
            'q' => 'courier pickup chain of custody',
            'a' => 'Courier jobs publish stop times and accession handoff.',
        ],
        [
            'q' => 'boston cambridge quincy service area',
            'a' => 'We serve Boston, Cambridge, Quincy, and Metro Massachusetts.',
        ],
        [
            'q' => 'cost price chemistry panel estimate',
            'a' => 'Fees depend on panel mix. Pathlane quotes by accession.',
        ],
        [
            'q' => 'whatsapp lab accession status',
            'a' => 'Message Pathlane on WhatsApp or call (617) 555-0963 for accession or courier status.',
        ],
    ];

    public function chat(string $message, ?string $sessionId = null): array
    {
        $reply = null;
        $source = 'demo';

        if ($key = config('services.openai.key')) {
            try {
                $reply = $this->callOpenAi($message, $key);
                $source = 'openai';
            } catch (\Throwable) {
                $reply = null;
            }
        }

        if (! $reply && ($gemini = config('services.gemini.key'))) {
            try {
                $reply = $this->callGemini($message, $gemini);
                $source = 'gemini';
            } catch (\Throwable) {
                $reply = null;
            }
        }

        if (! $reply) {
            $reply = $this->demoReply($message);
            $source = 'demo';
        }

        ChatLog::query()->create([
            'session_id' => $sessionId,
            'message' => $message,
            'reply' => $reply,
            'source' => $source,
        ]);

        return ['reply' => $reply, 'source' => $source];
    }

    public function generate(string $type, string $prompt): string
    {
        $message = match ($type) {
            'blog' => "Write a concise blog post outline and intro for a veterinary diagnostic lab about: {$prompt}",
            'description' => "Write a compelling service description for a veterinary diagnostic lab: {$prompt}",
            'automation' => "Suggest 5 practical AI automations for a veterinary diagnostic lab ERP related to: {$prompt}",
            'troubleshoot' => "Troubleshoot this veterinary diagnostic lab operations issue with clear steps: {$prompt}",
            default => $prompt,
        };

        $result = $this->chat($message);

        return $result['reply'];
    }

    protected function demoReply(string $message): string
    {
        $hay = Str::lower($message);
        $best = null;
        $bestScore = 0;

        foreach ($this->faq as $item) {
            $score = 0;
            foreach (explode(' ', $item['q']) as $word) {
                if ($word !== '' && str_contains($hay, $word)) {
                    $score++;
                }
            }
            if ($score > $bestScore) {
                $bestScore = $score;
                $best = $item['a'];
            }
        }

        if ($best && $bestScore > 0) {
            return $best;
        }

        return 'Thanks for reaching Pathlane Vet Diagnostics. We run Boston veterinary panels, STAT paths, and courier pickups. Ask about TAT - or call (617) 555-0963.';
    }

    protected function callOpenAi(string $message, string $key): string
    {
        $response = Http::withToken($key)
            ->timeout(30)
            ->post('https://api.openai.com/v1/chat/completions', [
                'model' => config('services.openai.model', 'gpt-4o-mini'),
                'messages' => [
                    [
                        'role' => 'system',
                        'content' => 'You are the Pathlane Vet Diagnostics assistant for a Boston, MA veterinary diagnostic lab. Be concise about panels, STAT TAT, and courier pickups. Never invent lab results.',
                    ],
                    ['role' => 'user', 'content' => $message],
                ],
                'temperature' => 0.4,
            ]);

        $response->throw();

        return (string) data_get($response->json(), 'choices.0.message.content', 'Unable to generate a response.');
    }

    protected function callGemini(string $message, string $key): string
    {
        $model = config('services.gemini.model', 'gemini-1.5-flash');
        $response = Http::timeout(30)
            ->post("https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key={$key}", [
                'contents' => [
                    [
                        'parts' => [
                            ['text' => "You are the Pathlane Vet Diagnostics assistant for a Boston, MA veterinary diagnostic lab. Be concise about panels, STAT TAT, and courier pickups. Never invent lab results.
{$message}"],
                        ],
                    ],
                ],
            ]);

        $response->throw();

        return (string) data_get($response->json(), 'candidates.0.content.parts.0.text', 'Unable to generate a response.');
    }
}
