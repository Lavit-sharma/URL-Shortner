<?php
class UrlService {
    private $db;

    public function __construct() {
        $dbPath = __DIR__ . '/db/database.sqlite';
        $this->db = new SQLite3($dbPath);
    }

    public function getExistingCode($long_url) {
        $stmt = $this->db->prepare("SELECT short_code FROM urls WHERE long_url = :long_url");
        $stmt->bindValue(':long_url', $long_url, SQLITE3_TEXT);
        $res = $stmt->execute()->fetchArray(SQLITE3_ASSOC);
        return $res['short_code'] ?? null;
    }

    private function generateCode($length = 8) {
        return substr(bin2hex(random_bytes(4)), 0, $length);
    }

    public function createShortUrl($long_url, $expires_at = null) {
        $existing = $this->getExistingCode($long_url);
        if ($existing) return $existing;

        do {
            $code = $this->generateCode();
            $check = $this->db->prepare("SELECT id FROM urls WHERE short_code = :code");
            $check->bindValue(':code', $code, SQLITE3_TEXT);
            $res = $check->execute()->fetchArray(SQLITE3_ASSOC);
        } while ($res);

        $stmt = $this->db->prepare("INSERT INTO urls (long_url, short_code, expires_at) VALUES (:long_url, :code, :expires_at)");
        $stmt->bindValue(':long_url', $long_url, SQLITE3_TEXT);
        $stmt->bindValue(':code', $code, SQLITE3_TEXT);
        $stmt->bindValue(':expires_at', $expires_at, SQLITE3_TEXT);
        $stmt->execute();

        return $code;
    }

    public function getLongUrl($code) {
        $stmt = $this->db->prepare("SELECT long_url, expires_at FROM urls WHERE short_code = :code");
        $stmt->bindValue(':code', $code, SQLITE3_TEXT);
        return $stmt->execute()->fetchArray(SQLITE3_ASSOC);
    }
}
