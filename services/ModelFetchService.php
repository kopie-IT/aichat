<?php

class ModelFetchService {
    public static function fetchFromProvider($baseUrl, $apiKey) {
        if (stripos($baseUrl, 'generativelanguage.googleapis.com') !== false) {
            return self::fetchGemini($apiKey);
        }
        return self::fetchOpenAICompatible($baseUrl, $apiKey);
    }

    private static function fetchGemini($apiKey) {
        $url = "https://generativelanguage.googleapis.com/v1beta/models?key=" . urlencode($apiKey);

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 15);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);
        curl_close($ch);

        if ($error) {
            return ['error' => "Connection failed: $error"];
        }

        if ($httpCode !== 200) {
            $body = json_decode($response, true);
            $msg = $body['error']['message'] ?? "HTTP $httpCode";
            return ['error' => "Gemini API error: $msg"];
        }

        $data = json_decode($response, true);
        $models = [];

        if (isset($data['models'])) {
            foreach ($data['models'] as $model) {
                $modelId = $model['name'] ?? '';
                $nameParts = explode('/', $modelId);
                $cleanId = end($nameParts);
                $displayName = $model['displayName'] ?? $cleanId;

                if (stripos($displayName, 'PaLM') !== false || stripos($cleanId, 'bison') !== false) {
                    continue;
                }

                $supportedMethods = $model['supportedGenerationMethods'] ?? [];
                if (!in_array('generateContent', $supportedMethods)) {
                    continue;
                }

                $models[] = [
                    'model_id' => $cleanId,
                    'name' => $displayName,
                ];
            }
        }

        return $models;
    }

    private static function fetchOpenAICompatible($baseUrl, $apiKey) {
        $url = rtrim($baseUrl, '/') . '/models';

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 15);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Authorization: Bearer ' . $apiKey,
            'Content-Type: application/json',
        ]);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);
        curl_close($ch);

        if ($error) {
            return ['error' => "Connection failed: $error"];
        }

        if ($httpCode !== 200) {
            $body = json_decode($response, true);
            $msg = $body['error']['message'] ?? ($body['message'] ?? "HTTP $httpCode");
            return ['error' => "API error: $msg"];
        }

        $data = json_decode($response, true);
        $models = [];

        $items = $data['data'] ?? [];
        foreach ($items as $model) {
            $modelId = $model['id'] ?? '';
            if (empty($modelId)) continue;

            $displayName = self::formatModelName($modelId);

            if (stripos($modelId, 'whisper') !== false) continue;
            if (stripos($modelId, 'tts') !== false) continue;
            if (stripos($modelId, 'dall-e') !== false) continue;
            if (stripos($modelId, 'moderation') !== false) continue;
            if (stripos($modelId, 'embedding') !== false) continue;

            $models[] = [
                'model_id' => $modelId,
                'name' => $displayName,
            ];
        }

        return $models;
    }

    private static function formatModelName($modelId) {
        $name = str_replace(['-', '_', '.'], ' ', $modelId);
        $name = ucwords($name);
        $name = str_replace('Gpt', 'GPT', $name);
        $name = str_replace('Gpt ', 'GPT-', $name);
        $name = str_replace('Tts', 'TTS', $name);
        $name = str_replace('Dall E', 'DALL-E', $name);
        return $name;
    }
}