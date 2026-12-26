<?php

namespace AbliHub;

use RuntimeException;

/**
 * Official Zero-Dependency PHP Client for AbliHub (https://abliteratedhub.com/v1)
 */
class AbliHubClient
{
    public const DEFAULT_BASE_URL = 'https://abliteratedhub.com/v1';
    public const DEFAULT_MODEL    = 'abli-1';

    private string $apiKey;
    private string $baseUrl;
    private int $timeout;

    public function __construct(?string $apiKey = null, string $baseUrl = self::DEFAULT_BASE_URL, int $timeout = 180)
    {
        $resolved = trim((string)($apiKey ?? getenv('ABLIHUB_API_KEY') ?: ''));
        if ($resolved === '') {
            throw new RuntimeException(
                'Missing AbliHub API token. Pass "ah-live-..." or set ABLIHUB_API_KEY (generate in 1 click at https://abliteratedhub.com).'
            );
        }
        $this->apiKey  = $resolved;
        $this->baseUrl = rtrim($baseUrl, '/');
        $this->timeout = $timeout;
    }

    public function balance(): array
    {
        return $this->request('GET', '/balance');
    }

    public function models(): array
    {
        return $this->request('GET', '/models');
    }

    /**
     * @param string|array $promptOrMessages
     */
    public function chat($promptOrMessages, string $model = self::DEFAULT_MODEL, ?string $system = null, float $temperature = 0.7): string
    {
        $messages = [];
        if ($system !== null && $system !== '') {
            $messages[] = ['role' => 'system', 'content' => $system];
        }
        if (is_string($promptOrMessages)) {
            $messages[] = ['role' => 'user', 'content' => $promptOrMessages];
        } elseif (is_array($promptOrMessages)) {
            $messages = array_merge($messages, $promptOrMessages);
        }

        $res = $this->request('POST', '/chat/completions', [
            'model'       => $model,
            'messages'    => $messages,
            'temperature' => $temperature,
            'stream'      => false,
        ]);

        return (string)($res['choices'][0]['message']['content'] ?? '');
    }

    private function request(string $method, string $path, ?array $body = null): array
    {
        $ch = curl_init($this->baseUrl . $path);
        $headers = [
            'Content-Type: application/json',
            'Authorization: Bearer ' . $this->apiKey,
            'User-Agent: ablihub-php/0.1.0',
        ];
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CUSTOMREQUEST  => $method,
            CURLOPT_TIMEOUT        => $this->timeout,
            CURLOPT_HTTPHEADER     => $headers,
        ]);
        if ($body !== null) {
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($body, JSON_UNESCAPED_UNICODE));
        }
        $raw = curl_exec($ch);
        $code = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($raw === false || $code >= 400) {
            throw new RuntimeException('AbliHub API HTTP ' . $code . ': ' . (string)$raw);
        }
        $decoded = json_decode($raw, true);
        return is_array($decoded) ? $decoded : [];
    }
}
