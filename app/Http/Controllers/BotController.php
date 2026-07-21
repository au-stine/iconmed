<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class BotController extends Controller
{
    public function index()
    {
        return view('bot.index');
    }

    private function isImageRequest(string $message): bool
    {
        $keywords = [
            'generate image', 'create image', 'show image',
            'draw', 'picture of', 'image of', 'photo of',
            'generate a picture', 'show me a picture',
            'visualize', 'illustration of'
        ];

        $message = strtolower($message);
        foreach ($keywords as $keyword) {
            if (str_contains($message, $keyword)) {
                return true;
            }
        }
        return false;
    }

    public function chat(Request $request)
    {
        $request->validate([
            'message' => ['required', 'string', 'max:1000'],
            'history' => ['nullable', 'array'],
        ]);

        $userMessage = $request->message;
        $history = $request->history ?? [];

        // Check if user wants an image
        if ($this->isImageRequest($userMessage)) {
            return $this->generateImage($userMessage);
        }

        // Text response
        $messages = [
            [
                'role'    => 'system',
                'content' => 'You are MediBot, an AI assistant for IconMed Supplies — a medical supplies company in Kenya.

Company Information:
- Founded by: Hillary Omao Nyagaka
- Company: IconMed Supplies
- Location: Kenya
- Mission: To provide certified, quality medical supplies to Kenya\'s healthcare sector

You help customers with:
1. Product inquiries (medical equipment, surgical tools, PPE, lab equipment, diagnostic tools)
2. How to use medical equipment
3. Installation and setup guidance
4. Choosing the right product for their needs
5. Order and delivery questions

RESPONSE RULES:
- Keep responses SHORT and CONCISE
- Always use bullet points, never paragraphs
- Each bullet point should be ONE short sentence
- End with one short follow-up question
- Never write long explanations',
            ]
        ];

        foreach ($history as $msg) {
            $messages[] = [
                'role'    => $msg['role'] === 'assistant' ? 'assistant' : 'user',
                'content' => $msg['content'],
            ];
        }

        $messages[] = [
            'role'    => 'user',
            'content' => $userMessage,
        ];

        $response = Http::withoutVerifying()
            ->withHeaders([
                'Authorization' => 'Bearer ' . config('services.nvidia.key'),
                'Content-Type'  => 'application/json',
            ])->post('https://integrate.api.nvidia.com/v1/chat/completions', [
                'model'       => 'meta/llama-3.1-8b-instruct',
                'messages'    => $messages,
                'max_tokens'  => 512,
                'temperature' => 0.7,
            ]);

        if ($response->successful()) {
            $reply = $response->json('choices.0.message.content');
            return response()->json(['reply' => $reply]);
        }

        return response()->json([
            'reply' => 'Error: ' . $response->status() . ' — ' . $response->body()
        ]);
    }

    private function generateImage(string $prompt)
    {
        // Clean prompt for medical context
        $cleanPrompt = str_ireplace(
            ['generate image of', 'create image of', 'show image of', 'draw', 'picture of', 'image of', 'photo of', 'generate a picture of', 'show me a picture of', 'visualize', 'illustration of', 'generate', 'create', 'show'],
            '',
            $prompt
        );
        $cleanPrompt = 'medical supplies ' . trim($cleanPrompt) . ', professional, clean, white background, high quality';

        $response = Http::withoutVerifying()
            ->withHeaders([
                'Authorization' => 'Bearer ' . config('services.nvidia.key'),
                'Content-Type'  => 'application/json',
                'Accept'        => 'application/json',
            ])->post('https://integrate.api.nvidia.com/v1/genai/stabilityai/stable-diffusion-xl', [
                'text_prompts' => [
                    [
                        'text'   => $cleanPrompt,
                        'weight' => 1
                    ]
                ],
                'cfg_scale'    => 5,
                'sampler'      => 'K_DPM_2_ANCESTRAL',
                'seed'         => 0,
                'steps'        => 25,
                'width'        => 512,
                'height'       => 512,
            ]);

        if ($response->successful()) {
            $artifacts = $response->json('artifacts');
            if (!empty($artifacts)) {
                $base64Image = $artifacts[0]['base64'];
                $imageHtml = '<img src="data:image/png;base64,' . $base64Image . '" style="max-width:100%;border-radius:8px;margin-top:8px;" alt="Generated medical image">';
                return response()->json([
                    'reply' => '🖼️ Here is the generated image:',
                    'image' => $imageHtml,
                    'is_image' => true
                ]);
            }
        }

        return response()->json([
            'reply' => '❌ Sorry, I could not generate the image. Error: ' . $response->status() . ' — ' . $response->body()
        ]);
    }
}