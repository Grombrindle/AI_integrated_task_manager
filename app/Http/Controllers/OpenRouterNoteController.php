<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class OpenRouterNoteController extends Controller
{
    public function showForm()
    {
        return view('note-form');
    }

    public function process(Request $request)
    {
        $request->validate(['note' => 'required|string']);

        $note = $request->input('note');

        // The same prompt as before, but ensure we request JSON output
        $prompt = "You are an AI assistant for an architecture firm. 
        Analyze the following project note and extract any actionable tasks.
        For each task, provide a clear description.
        Return your response STRICTLY as a JSON object with a single key 'tasks' 
        that contains an array of strings. Do not include any other text or explanation.
        
        Note: '$note'";

        // OpenRouter API endpoint
        $url = 'https://openrouter.ai/api/v1/chat/completions';

        // Headers required by OpenRouter
        $headers = [
            'Authorization' => 'Bearer ' . config('services.openrouter.api_key'),
            'Content-Type' => 'application/json',
            // Optional but recommended headers for identification
            'HTTP-Referer' => config('services.openrouter.site_url', 'http://localhost'),
            'X-Title' => config('services.openrouter.app_name', 'Laravel AI App'),
        ];

        // Payload – using the free DeepSeek model
        $payload = [
            'model' => 'deepseek/deepseek-r1-0528:free', // Free model
            'messages' => [
                [
                    'role' => 'user',
                    'content' => $prompt,
                ],
            ],
            // 'temperature' => 0.2,
            // 'max_tokens' => 2048,
            // Optional: force JSON mode if the model supports it (OpenRouter passes it through)
            // 'response_format' => ['type' => 'json_object'],
        ];

        try {
            $response = Http::withHeaders($headers)
                ->timeout(12000)
                ->connectTimeout(3000)
                ->post($url, $payload);

            if ($response->failed()) {
                return back()->with('error', 'OpenRouter API request failed: ' . $response->body());
            }

            $data = $response->json();

            // The response structure is similar to OpenAI: data['choices'][0]['message']['content']
            $aiResponseText = $data['choices'][0]['message']['content'] ?? null;

            if (!$aiResponseText) {
                return back()->with('error', 'No content in AI response.');
            }

            // Clean the response (sometimes AI wraps JSON in markdown)
            $cleanedJson = trim($aiResponseText, "```json \n");
            $tasks = json_decode($cleanedJson, true, 512, JSON_THROW_ON_ERROR);

            // Validate that we got the expected structure
            if (!isset($tasks['tasks']) || !is_array($tasks['tasks'])) {
                throw new \Exception('Unexpected JSON structure from AI.');
            }

            return back()->with([
                'success' => 'Note processed successfully with OpenRouter!',
                'tasks' => $tasks['tasks'],
            ]);

        } catch (\Exception $e) {
            return back()->with('error', 'Failed to process note: ' . $e->getMessage());
        }
    }
}