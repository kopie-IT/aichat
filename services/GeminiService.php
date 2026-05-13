<?php

class GeminiService {
    public static function fetchModels($apiKey) {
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
                $description = $model['description'] ?? '';

                if (strpos($displayName, 'PaLM') !== false || strpos($cleanId, 'bison') !== false) {
                    continue;
                }

                $supportedMethods = $model['supportedGenerationMethods'] ?? [];
                if (!in_array('generateContent', $supportedMethods)) {
                    continue;
                }

                $models[] = [
                    'model_id' => $cleanId,
                    'name' => $displayName,
                    'description' => $description,
                ];
            }
        }

        return $models;
    }
}