<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GeminiService
{
    protected string $apiKey;
    protected string $model;
    protected string $baseUrl;

    public function __construct()
    {
        $this->apiKey = (string) (config('services.gemini.api_key') ?: env('GEMINI_API_KEY', ''));

        $this->model = (string) (env('GEMINI_MODEL', 'gemini-2.5-flash'));

        $this->baseUrl = "https://generativelanguage.googleapis.com/v1/models/{$this->model}:generateContent";
    }

    public function askGeneral(string $prompt): string
    {
        if ($this->apiKey === '') {
            return 'API key Gemini belum di-set. Isi GEMINI_API_KEY di file .env.';
        }

        try {
            $response = Http::timeout(30)->post($this->baseUrl . '?key=' . $this->apiKey, [
                'contents' => [
                    [
                        'role'  => 'user',
                        'parts' => [
                            ['text' => $prompt]
                        ]
                    ]
                ]
            ]);

            if ($response->successful()) {
                $data = $response->json();

                if (isset($data['candidates'][0]['content']['parts'][0]['text'])) {
                    return (string) $data['candidates'][0]['content']['parts'][0]['text'];
                }
            }

            Log::error('Gemini API Error', [
                'status' => $response->status(),
                'body'   => $response->body(),
                'model'  => $this->model
            ]);

            return 'Maaf, Gemini tidak memberikan jawaban. Silakan coba lagi beberapa saat.';
        } catch (\Exception $e) {
            Log::error('Gemini API Exception', ['error' => $e->getMessage(), 'model' => $this->model]);
            return 'Terjadi error saat menghubungi Gemini. Silakan coba lagi.';
        }
    }

    public function rewriteFromData(string $userMessage, string $databaseData): string
    {
        $prompt =
            "User bertanya: \"{$userMessage}\"\n\n" .
            "Data dari database:\n{$databaseData}\n\n" .
            "Tugas: Tulis ulang jawaban berdasarkan data database saja (jangan menambah informasi lain), " .
            "bahasa Indonesia yang ramah dan jelas.";

        return $this->askGeneral($prompt);
    }
}
