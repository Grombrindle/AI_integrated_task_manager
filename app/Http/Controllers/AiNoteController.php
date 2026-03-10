<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class AiNoteController extends Controller
{
    public function showForm()
    {
        return view('note-form');
    }

    public function process(Request $request)
    {
        $request->validate(['note' => 'required|string']);

        $note = $request->input('note');

        // The prompt engineering is key!
        $prompt = "You are an AI assistant for an architecture firm. 
        Analyze the following project note and extract any actionable tasks.
        For each task, provide a clear description.
        Return your response STRICTLY as a JSON object with a single key 'tasks' 
        that contains an array of strings. Do not include any other text or explanation.
        
        Note: '$note'";

        $response = Http::withHeader('Content-Type', 'application/json')
            ->post('https://generativelanguage.googleapis.com/v1beta/models/gemini-2.0-flash:generateContent?key=' . config('services.gemini.api_key'), [
                'contents' => [
                    [
                        'role' => 'user',
                        'parts' => [
                            ['text' => $prompt]
                        ]
                    ]
                ],
                'generationConfig' => [
                    'temperature' => 0.2, // Lower temperature for more predictable JSON output
                    'maxOutputTokens' => 2048,
                ]
            ]);

        if ($response->failed()) {
            return back()->with('error', 'AI API request failed: ' . $response->body());
        }

        $aiResponseText = $response->json('candidates.0.content.parts.0.text');

        // Clean the response (sometimes AI wraps JSON in markdown)
        $cleanedJson = trim($aiResponseText, "```json \n");

        try {
            $tasks = json_decode($cleanedJson, true, 512, JSON_THROW_ON_ERROR);
        } catch (\JsonException $e) {
            // Handle the error - maybe log the raw response
            return back()->with('error', 'Failed to parse AI response as JSON. Raw: ' . $aiResponseText);
        }

        // Here you would save the tasks to your database
        // For now, we just pass them to the view
        return back()->with([
            'success' => 'Note processed successfully!',
            'tasks' => $tasks['tasks'] ?? []
        ]);


    }
}