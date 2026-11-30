<?php
$file = 'C:/Users/aLI/.gemini/antigravity/brain/924b8a0a-52eb-4d15-ae74-c42dadf0c792/.system_generated/steps/1208/output.txt';
if (file_exists($file)) {
    $content = file_get_contents($file);
    echo "Found step 1208 output! Length: " . strlen($content) . "\n";
    // Check if the JS code was dumped in step 1208 or step 1214
}

// Search transcript_full.jsonl for all lines containing parchoon and extract JSON objects
$tfile = 'C:/Users/aLI/.gemini/antigravity/brain/924b8a0a-52eb-4d15-ae74-c42dadf0c792/.system_generated/logs/transcript_full.jsonl';
$fp = fopen($tfile, 'r');
$allParchoonObjects = [];
while (($line = fgets($fp)) !== false) {
    if (strpos($line, 'brandId:"parchoon"') !== false || strpos($line, 'brandId:\"parchoon\"') !== false || strpos($line, 'id:"parchoon-') !== false || strpos($line, 'id:\"parchoon-') !== false) {
        preg_match_all('/\{[^{}]*brandId:[\\\]?"parchoon"[^{}]*\}/', $line, $matches);
        foreach ($matches[0] as $m) {
            $allParchoonObjects[] = $m;
        }
        if (count($allParchoonObjects) == 0) {
            // broader match
            preg_match_all('/\{id:[\\\]?"parchoon-[^}]+\}/', $line, $matches2);
            foreach ($matches2[0] as $m) {
                $allParchoonObjects[] = $m;
            }
        }
    }
}
fclose($fp);

echo "Parchoon objects extracted: " . count($allParchoonObjects) . "\n";
foreach (array_unique($allParchoonObjects) as $obj) {
    echo $obj . "\n";
}
