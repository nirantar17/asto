#!/usr/bin/env php
<?php
/**
 * Simple validation script (PHP) to enforce repo rules for Digital Vanshavali.
 * Scans repository files for disallowed patterns and required phrases.
 */

$root = realpath(__DIR__ . DIRECTORY_SEPARATOR . '..');

$disallowed = [
    '/\bhard[-_ ]?delete\b/i',
    '/\bDROP\s+TABLE\b/i',
    '/\bdelete\s+from\b/i',
    '/auto-?create/i',
    '/auto-?generate/i',
    '/infer relation/i',
    '/guess relationship/i',
];

$required = [
    'Append-Only',
    'Human verification',
    'AI may be used only for',
];

$problems = [];

$it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root));
foreach ($it as $file) {
    if (!$file->isFile())
        continue;
    $path = $file->getPathname();
    $rel = str_replace($root . DIRECTORY_SEPARATOR, '', $path);
    if (preg_match('#(^|/)\.(git|svn)|node_modules|__pycache__#i', $rel))
        continue;
    if (!preg_match('/\.(php|py|js|ts|sql|md|yml|yaml)$/i', $rel))
        continue;
    $text = @file_get_contents($path);
    if ($text === false)
        continue;
    foreach ($disallowed as $pat) {
        if (preg_match($pat, $text)) {
            $problems[] = "Disallowed pattern '{$pat}' found in {$rel}";
        }
    }
}

$rulesPath = $root . DIRECTORY_SEPARATOR . 'rules.md';
if (!file_exists($rulesPath)) {
    $problems[] = "rules.md missing";
} else {
    $text = file_get_contents($rulesPath);
    foreach ($required as $phrase) {
        if (stripos($text, $phrase) === false) {
            $problems[] = "Missing required phrase in rules.md: '{$phrase}'";
        }
    }
}

if (!empty($problems)) {
    echo "Repository rule validation failed:\n\n";
    foreach ($problems as $p) {
        echo " - {$p}\n";
    }
    exit(1);
}

echo "Repository rule validation passed.\n";
exit(0);
