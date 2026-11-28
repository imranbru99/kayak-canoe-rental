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
            'q' => 'price cost kayak canoe rental rate',
            'a' => 'Day rates vary by solo kayak, tandem, or canoe. Call Riverbend at (828) 555-0174 or use the contact form for today’s pricing and shuttle add-ons.',
        ],
        [
            'q' => 'shuttle put-in take-out parking',
            'a' => 'Most packages can include shuttle seats so your car stays at one lot. Share preferred put-in when you book.',
        ],
        [
            'q' => 'river level water high low safe',
            'a' => 'We check gauges each morning. If levels exceed our recreational window, we reschedule or offer an alternate time.',
        ],
        [
            'q' => 'sunset paddle evening dark',
            'a' => 'Sunset paddles launch later and recover before full dark. Bring a light layer — mountain evenings cool quickly.',
        ],
        [
            'q' => 'group corporate family outing',
            'a' => 'Group outings block multiple boats with one briefing and staggered launches. Corporate invoices can bill a single company record.',
        ],
        [
            'q' => 'asheville french broad location',
            'a' => 'Riverbend serves Asheville and French Broad put-ins across Western North Carolina. Ask which ramp fits your skill level.',
        ],
        [
            'q' => 'kids dogs pets experience',
            'a' => 'Canoes are usually best for kids or dogs. Tell us ages and pet details so we stage stable boats and PFDs.',
        ],
        [
            'q' => 'schedule book reserve availability',
            'a' => 'Reserve via contact form or (828) 555-0174. Fall color weekends fill early — book ahead.',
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
            'blog' => "Write a concise SEO blog post outline and intro for a kayak and canoe rental company about: {$prompt}",
            'description' => "Write a compelling service description for kayak and canoe rental: {$prompt}",
            'automation' => "Suggest 5 practical AI automations for a kayak and canoe rental SME ERP related to: {$prompt}",
            'troubleshoot' => "Troubleshoot this kayak and canoe rental operations issue with clear steps: {$prompt}",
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

        return 'Thanks for reaching Riverbend Paddle Co. We rent kayaks and canoes on the French Broad near Asheville with shuttles and sunset paddles. Ask about craft choice or call (828) 555-0174.';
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
                        'content' => 'You are the Riverbend Paddle Co. assistant for an Asheville, NC kayak and canoe rental outfitter. Be concise about rentals, shuttles, river levels, and safety.',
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
                            ['text' => "You are the Riverbend Paddle Co. assistant for an Asheville, NC kayak and canoe rental outfitter. Be concise about rentals, shuttles, river levels, and safety.\n{$message}"],
                        ],
                    ],
                ],
            ]);

        $response->throw();

        return (string) data_get($response->json(), 'candidates.0.content.parts.0.text', 'Unable to generate a response.');
    }
}