<?php

// Check if task-1208.log or output.txt has the JS content or brand info
$txt = file_get_contents('C:/Users/aLI/.gemini/antigravity/brain/924b8a0a-52eb-4d15-ae74-c42dadf0c792/.system_generated/tasks/task-1208.log');
echo "Log length: " . strlen($txt) . "\n";

// Let's also check if we can fetch https://qaisarpaints.com/assets/index-CHSI2e6-.js using cURL in PHP or cURL CLI
$ch = curl_init('https://qaisarpaints.com/assets/index-CHSI2e6-.js');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0');
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 15);
$js = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$err = curl_error($ch);
curl_close($ch);

echo "CURL HTTP code: $httpCode (Error: $err) Length: " . strlen($js) . "\n";

if ($httpCode === 200 && strlen($js) > 1000) {
    file_put_contents('qaisar_bundle.js', $js);
    echo "Saved qaisar_bundle.js successfully!\n";
}
