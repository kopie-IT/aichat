<?php

class GeminiChatService {
    public static function sendMessage($apiKey, $modelId, $message, $history = [], $systemPrompt = '') {
        $url = "https://generativelanguage.googleapis.com/v1beta/models/" . urlencode($modelId) . ":generateContent?key=" . urlencode($apiKey);

        $contents = [];
        foreach ($history as $h) {
            $parts = [['text' => $h['content'] ?? '']];
            if (!empty($h['images'])) {
                foreach ($h['images'] as $img) {
                    $parts[] = self::imagePart($img);
                }
            }
            $contents[] = [
                'role' => $h['role'] === 'assistant' ? 'model' : 'user',
                'parts' => $parts
            ];
        }
        $contents[] = [
            'role' => 'user',
            'parts' => [['text' => $message]]
        ];

        $payload = ['contents' => $contents];

        if (!empty($systemPrompt)) {
            $payload['systemInstruction'] = [
                'parts' => [['text' => $systemPrompt]]
            ];
        }

        $jsonPayload = json_encode($payload);

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $jsonPayload);
        curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
        curl_setopt($ch, CURLOPT_TIMEOUT, 120);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);
        curl_close($ch);

        if ($error) {
            return ['error' => "Connection failed: $error"];
        }

        $data = json_decode($response, true);

        if ($httpCode !== 200) {
            $msg = $data['error']['message'] ?? "HTTP $httpCode";
            return ['error' => "Gemini API error: $msg"];
        }

        $usage = $data['usageMetadata'] ?? [];
        $candidate = $data['candidates'][0] ?? null;

        if (!$candidate) {
            return ['error' => 'Empty response from Gemini API'];
        }

        if (!empty($candidate['finishReason']) && $candidate['finishReason'] !== 'STOP') {
            return ['error' => 'Response blocked: ' . $candidate['finishReason']];
        }

        $parts = $candidate['content']['parts'] ?? [];
        $texts = [];
        $images = [];

        foreach ($parts as $part) {
            if (!empty($part['text'])) {
                $texts[] = $part['text'];
            }
            if (!empty($part['inlineData'])) {
                $mime = $part['inlineData']['mimeType'] ?? 'image/png';
                $images[] = 'data:' . $mime . ';base64,' . $part['inlineData']['data'];
            }
        }

        return [
            'reply' => implode("\n\n", $texts),
            'images' => $images,
            'promptTokens' => (int)($usage['promptTokenCount'] ?? 0),
            'completionTokens' => (int)($usage['candidatesTokenCount'] ?? 0),
            'totalTokens' => (int)($usage['totalTokenCount'] ?? 0),
        ];
    }

    private static function imagePart($dataUri) {
        if (preg_match('/^data:(image\/\w+);base64,(.+)$/', $dataUri, $m)) {
            return ['inlineData' => ['mimeType' => $m[1], 'data' => $m[2]]];
        }
        return ['text' => ''];
    }
}