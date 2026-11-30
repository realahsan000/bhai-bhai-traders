<?php

$headers = [
    'http' => [
        'method' => 'GET',
        'header' => "User-Agent: Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36\r\n"
    ]
];
$context = stream_context_create($headers);

function fetchUrl($url, $context) {
    return @file_get_contents($url, false, $context);
}

echo "Fetching https://qaisarpaints.com ...\n";
$html = fetchUrl('https://qaisarpaints.com', $context);

if (!$html) {
    echo "Failed to fetch homepage\n";
    exit;
}

echo "HTML length: " . strlen($html) . "\n";

// Find all script tags
preg_match_all('/src=["\']([^"\']+\.js[^"\']*)["\']/', $html, $matches);
$scripts = $matches[1] ?? [];
echo "Scripts count: " . count($scripts) . "\n";

foreach ($scripts as $s) {
    if (!str_starts_with($s, 'http')) {
        $s = (str_starts_with($s, '/') ? 'https://qaisarpaints.com' : 'https://qaisarpaints.com/') . $s;
    }
    echo "Fetching script: $s\n";
    $js = fetchUrl($s, $context);
    if ($js) {
        if (stripos($js, 'raw') !== false && stripos($js, 'material') !== false) {
            echo ">>> MATCH in $s (length: " . strlen($js) . ") <<<\n";
            file_put_contents('found_bundle.js', $js);
            break;
        }
    }
}

if (file_exists('found_bundle.js')) {
    echo "Found bundle saved!\n";
}
