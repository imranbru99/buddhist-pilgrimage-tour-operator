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
            'q' => 'buddhist pilgrimage tour operator berkeley teacher stupa temple',
            'a' => 'Stupawake runs stupa briefs, teacher-match desks, temple stacks, kit routing, lodging logistics, and journey-week support for Berkeley practitioners.',
        ],
        [
            'q' => 'stupa brief sites dates pilgrim count',
            'a' => 'Stupawake stores teacher windows and the first temple hold with the brief.',
        ],
        [
            'q' => 'teacher match desk temple notes',
            'a' => 'Match jobs publish call times and temple notes.',
        ],
        [
            'q' => 'temple stack hours backup retreat',
            'a' => 'Temple jobs store hours notes and backup retreats.',
        ],
        [
            'q' => 'berkeley oakland san francisco san jose service area',
            'a' => 'We serve Berkeley, Bay Area, and West Coast Buddhist pilgrimage departure corridors.',
        ],
        [
            'q' => 'cost price pilgrimage estimate',
            'a' => 'Fees depend on stops and teacher depth. Stupawake quotes after the brief.',
        ],
        [
            'q' => 'whatsapp pilgrimage status',
            'a' => 'Message Stupawake on WhatsApp or call (510) 555-2104 for journey status.',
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
            'blog' => "Write a concise blog post outline and intro for a buddhist pilgrimage tour operator about: {$prompt}",
            'description' => "Write a compelling service description for a buddhist pilgrimage tour operator: {$prompt}",
            'automation' => "Suggest 5 practical AI automations for a buddhist pilgrimage tour operator ERP related to: {$prompt}",
            'troubleshoot' => "Troubleshoot this buddhist pilgrimage tour operator operations issue with clear steps: {$prompt}",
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

        return 'Thanks for reaching Stupawake Sacred Paths. We run Berkeley Buddhist pilgrimages and teacher matches. Ask about planning - or call (510) 555-2104.';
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
                        'content' => 'You are the Stupawake Sacred Paths assistant for a Berkeley, CA Buddhist pilgrimage tour operator. Be concise, respectful, and accurate about sites and logistics. Never invent retreat access, lineage claims, or guaranteed temple hours.',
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
                            ['text' => "You are the Stupawake Sacred Paths assistant for a Berkeley, CA Buddhist pilgrimage tour operator. Be concise, respectful, and accurate about sites and logistics. Never invent retreat access, lineage claims, or guaranteed temple hours.
{$message}"],
                        ],
                    ],
                ],
            ]);

        $response->throw();

        return (string) data_get($response->json(), 'candidates.0.content.parts.0.text', 'Unable to generate a response.');
    }
}
