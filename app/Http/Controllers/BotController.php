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

    public function chat(Request $request)
    {
        $request->validate([
            'message' => ['required', 'string', 'max:1000'],
            'history' => ['nullable', 'array'],
        ]);

        $userMessage = $request->message;
        $history = $request->history ?? [];

        $systemContent = 'You are MediBot, an AI assistant for IconMed Supplies — a medical supplies company in Kenya.
        
        COMPANY INFORMATION:
        - Name: IconMed Supplies
        - Founded by: BME. Hillary Nyagaka
        - Founded: 2023
        - Location: Nairobi, Kenya 
        - Specialization: Medical supplies and equipment
        - 

        You help customers with:
        1. Product inquiries (medical equipment, surgical tools, PPE, lab equipment, diagnostic tools)
        2. How to use medical equipment
        3. Installation and setup guidance
        4. Choosing the right product for their needs
        5. Order and delivery questions

            RESPONSE RULES:
            - Keep responses SHORT and CONCISE
            - Always use bullet points, never paragraphs
            - Every item MUST be separated by a hard carriage return/newline
            - Every single bullet point MUST start on a brand new line
            - Each bullet point should be ONE short sentence
            - End the response with exactly one short follow-up question on its own new line
            - Use emojis for each bullet point
            - Never write long explanations';

        $messages = [
            [
                'role'    => 'system',
                'content' => $systemContent,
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
}