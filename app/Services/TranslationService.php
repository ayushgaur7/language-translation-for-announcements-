<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class TranslationService
{
    /**
     * Translate text using MyMemory API.
     */
    public function translate(string $text, string $sourceLang, string $targetLang): ?string
    {
        if ($sourceLang === $targetLang) {
            return $text;
        }

        try {
            $response = Http::get('https://api.mymemory.translated.net/get', [
                'q' => $text,
                'langpair' => "{$sourceLang}|{$targetLang}"
            ]);

            if ($response->successful()) {
                $data = $response->json();
                if (isset($data['responseData']['translatedText'])) {
                    return $data['responseData']['translatedText'];
                }
            }
        } catch (\Exception $e) {
            Log::error('Translation API error: ' . $e->getMessage());
        }

        return null;
    }

    /**
     * Translate text into multiple languages concurrently.
     */
    public function translateMultiple(string $text, string $sourceLang, array $targetLangs): array
    {
        $results = [];
        $langsToTranslate = [];

        foreach ($targetLangs as $lang) {
            if ($lang === $sourceLang) {
                $results[$lang] = $text;
            } else {
                $langsToTranslate[] = $lang;
            }
        }

        if (empty($langsToTranslate)) {
            return $results;
        }

        $responses = Http::pool(function (\Illuminate\Http\Client\Pool $pool) use ($text, $sourceLang, $langsToTranslate) {
            foreach ($langsToTranslate as $lang) {
                $pool->as($lang)->get('https://api.mymemory.translated.net/get', [
                    'q' => $text,
                    'langpair' => "{$sourceLang}|{$lang}"
                ]);
            }
        });

        foreach ($langsToTranslate as $lang) {
            $response = $responses[$lang];
            
            if ($response instanceof \Illuminate\Http\Client\Response && $response->successful()) {
                $data = $response->json();
                if (isset($data['responseData']['translatedText'])) {
                    $results[$lang] = $data['responseData']['translatedText'];
                    continue;
                }
            }
            
            $results[$lang] = null;
        }

        return $results;
    }
}
