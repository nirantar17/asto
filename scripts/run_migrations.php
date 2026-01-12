<?php
// Simple migration runner for Digital Vanshavali
// Usage: php scripts/run_migrations.php

require __DIR__ . '/../vendor/autoload.php';

$envFile = __DIR__ . '/../.env';
if (file_exists($envFile)) {
    $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        if (strpos(trim($line), '#') === 0) continue;
        [$k, $v] = array_map('trim', explode('=', $line, 2) + [null, null]);
        if ($k) putenv("$k=$v");
    }
}

$dbHost = getenv('DB_HOST') ?: '127.0.0.1';
$dbUser = getenv('DB_USER') ?: 'root';
$dbPass = getenv('DB_PASS') ?: '';
$dbName = getenv('DB_NAME') ?: 'vanshavali';
$dbPort = getenv('DB_PORT') ?: 3306;

$mysqli = new mysqli($dbHost, $dbUser, $dbPass, '', (int)$dbPort);
if ($mysqli->connect_errno) {
    echo "DB connection failed: " . $mysqli->connect_error . PHP_EOL;
    exit(1);
}

// Ensure database exists
if (!$mysqli->query("CREATE DATABASE IF NOT EXISTS `{$dbName}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci")) {
    echo "Failed to create database: " . $mysqli->error . PHP_EOL;
    exit(1);
}

$mysqli->select_db($dbName);

$migrationsDir = __DIR__ . '/../db/migrations';
$files = glob($migrationsDir . '/*.sql');
sort($files, SORT_NATURAL);

foreach ($files as $file) {
    echo "Applying migration: " . basename($file) . PHP_EOL;
    $sql = file_get_contents($file);
    $stmts = [];
    // Handle custom DELIMITER usage in SQL (e.g., triggers)
    if (preg_match('/^\s*DELIMITER\s+(\S+)/mi', $sql, $m)) {
        $delim = $m[1];
        // remove DELIMITER lines
        $sql_no_delim = preg_replace('/^\s*DELIMITER\s+\S+\s*$/mi', "", $sql);
        // split on the delimiter token (followed by optional whitespace/newline)
        $parts = preg_split('/' . preg_quote($delim, '/') . '\s*\r?\n/', $sql_no_delim);
        foreach ($parts as $part) {
            $part = trim($part);
            if ($part === '') continue;
            $stmts[] = $part;
        }
    } else {
        // split statements by semicolon followed by newline
        $parts = preg_split('/;\s*\r?\n/', $sql);
        foreach ($parts as $part) {
            $part = trim($part);
            if ($part === '') continue;
            $stmts[] = $part;
        }
    }

    foreach ($stmts as $stmt) {
        if (!$mysqli->multi_query($stmt)) {
            echo "Migration error in " . basename($file) . ": " . $mysqli->error . PHP_EOL;
            exit(1);
        }
        // flush multi_query results
        while ($mysqli->more_results() && $mysqli->next_result()) { }
    }
}

echo "Migrations applied successfully." . PHP_EOL;
$mysqli->close();
