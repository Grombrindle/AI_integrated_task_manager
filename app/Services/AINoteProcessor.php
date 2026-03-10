<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use App\Models\User;
use Illuminate\Support\Facades\Log;

class AINoteProcessor
{
    protected $apiKey;
    protected $model;

    public function __construct()
    {
        $this->apiKey = config('services.openrouter.api_key');
        // Use a model that is good at following JSON instructions – free models may vary.
        // For best results, consider a cheap paid model like "openai/gpt-3.5-turbo"
        $this->model = 'stepfun/step-3.5-flash:free'; // or any model you prefer
        // stepfun/step-3.5-flash:free
        // deepseek/deepseek-r1-0528:free
    }

    /**
     * Process a note and return extracted tasks with suggested assignees.
     */
    public function processNote(string $noteContent): array
    {
        // Fetch all users and their roles to include in the prompt
        $users = User::all(['id', 'name', 'role'])->toArray();
        $usersList = json_encode($users, JSON_PRETTY_PRINT);

        // Craft the prompt
        $prompt = "You are a project management AI. Your job is to analyze the following project note and break it down into 1–10 actionable tasks. For each task, provide a clear title and a short description. Then, based on the list of team members below, suggest the most suitable person to assign the task to. Return ONLY a valid JSON object with a key 'tasks' that is an array of objects. Each object must have 'title', 'description', and 'assigned_to_role_or_name' (use the role or name exactly as it appears in the team list). Do not include any extra text.

Team members (id, name, role):
{$usersList}

Note:
\"\"\"
{$noteContent}
\"\"\"

Output JSON format:
{
  \"tasks\": [
    {
      \"title\": \"...\",
      \"description\": \"...\",
      \"assigned_to_role_or_name\": \"...\"
    }
  ]
}";

        $response = $this->callOpenRouter($prompt);

        if (!$response) {
            return [];
        }

        // Parse the JSON response
        $cleaned = $this->extractJson($response);
        $data = json_decode($cleaned, true);

        if (json_last_error() !== JSON_ERROR_NONE || !isset($data['tasks'])) {
            Log::error('AI returned invalid JSON', ['response' => $response]);
            return [];
        }

        return $data['tasks'];
    }

    /**
     * Make the actual HTTP request to OpenRouter.
     */
    protected function callOpenRouter(string $prompt)
    {
        $url = 'https://openrouter.ai/api/v1/chat/completions';

        $headers = [
            'Authorization' => 'Bearer ' . config('services.openrouter.api_key'),
            'Content-Type' => 'application/json',
            // Optional but recommended headers for identification
            'HTTP-Referer' => config('services.openrouter.site_url', 'http://localhost'),
            'X-Title' => config('services.openrouter.app_name', 'Laravel AI App'),
        ];


        $payload = [
            'model' => $this->model,
            'messages' => [
                ['role' => 'user', 'content' => $prompt],
            ],
            // 'temperature' => 0.2,
            // 'max_tokens' => 2048,
        ];

        try {
            $response = Http::withHeaders($headers)
                ->timeout(12000)
                ->connectTimeout(3000)
                ->post($url, $payload);

            if ($response->failed()) {
                Log::error('OpenRouter API error', ['body' => $response->body()]);
                return null;
            }

            $data = $response->json();
            return $data['choices'][0]['message']['content'] ?? null;
        } catch (\Exception $e) {
            Log::error('OpenRouter exception', ['error' => $e->getMessage()]);
            return null;
        }
    }

    /**
     * Extract JSON from the AI response (handles markdown code fences).
     */
    protected function extractJson(string $text): string
    {
        // Remove markdown code fences if present
        $text = trim($text);
        if (str_starts_with($text, '```json')) {
            $text = substr($text, 7);
            $text = substr($text, 0, -3);
        } elseif (str_starts_with($text, '```')) {
            $text = substr($text, 3);
            $text = substr($text, 0, -3);
        }
        return trim($text);
    }
}