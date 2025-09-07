<?php
require_once __DIR__ . '/UrlService.php';

class UrlController {
    private $service;

    public function __construct() {
        $this->service = new UrlService();
        $this->loadEnv();
    }

    private function loadEnv() {
        $path = __DIR__ . '/.env';
        if (!file_exists($path)) return;

        $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        foreach ($lines as $line) {
            $line = trim($line);
            if ($line === '' || strpos($line, '#') === 0) continue;
            list($key, $value) = explode('=', $line, 2);
            $_ENV[trim($key)] = trim($value);
        }
    }

    public function shorten($long_url) {
        if (!filter_var($long_url, FILTER_VALIDATE_URL)) {
            return ['error' => 'url format is wrong'];
        }

        $ttl = isset($_ENV['URL_TTL_MINUTES']) ? intval($_ENV['URL_TTL_MINUTES']) : 0;
        $expires_at = $ttl > 0 ? date('Y-m-d H:i:s', time() + $ttl * 60) : null;

        $code = $this->service->createShortUrl($long_url, $expires_at);
        $short_url = "http://localhost/Url_shortner/u/" . $code;

        return [
            'short_code' => $code,
            'short_url' => $short_url
        ];
    }

    public function redirect($code) {
        $record = $this->service->getLongUrl($code);

        if (!$record) {
            http_response_code(404);
            echo "Link nahi mila!";
            exit;
        }

        if (!empty($record['expires_at']) && strtotime($record['expires_at']) < time()) {
            http_response_code(410);
            echo "Link expire ho chuka hai!";
            exit;
        }

        header("Location: " . $record['long_url'], true, 302);
        exit;
    }
}
