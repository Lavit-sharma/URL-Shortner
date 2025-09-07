<?php
$dbPath = __DIR__ . "/db/database.sqlite";

if (!file_exists(__DIR__ . "/db")) {
    mkdir(__DIR__ . "/db", 0777, true);
}

try {
    $db = new SQLite3($dbPath);
} catch (Exception $e) {
    die("db connection failed " . $e->getMessage());
}
$query = "CREATE TABLE IF NOT EXISTS urls (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    long_url TEXT NOT NULL UNIQUE,
    short_code VARCHAR(8) NOT NULL UNIQUE,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    expires_at DATETIME NULL,
    clicks INTEGER DEFAULT 0
)";

if ($db->exec($query)) {
    echo "db created successfully";
} else {
    echo "error " . $db->lastErrorMsg();
}
