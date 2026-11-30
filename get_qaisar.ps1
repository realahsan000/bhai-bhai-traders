[Net.ServicePointManager]::SecurityProtocol = [Net.SecurityProtocolType]::Tls12
$client = New-Object System.Net.WebClient
$client.Headers.Add("User-Agent", "Mozilla/5.0 (Windows NT 10.0; Win64; x64)")
$html = $client.DownloadString("https://qaisarpaints.com")
[System.IO.File]::WriteAllText("qaisar_home.html", $html)
Write-Output "Downloaded qaisar_home.html length: $($html.Length)"

$matches = [System.Text.RegularExpressions.Regex]::Matches($html, 'src="([^"]+\.js[^"]*)"')
foreach ($m in $matches) {
    $scriptUrl = $m.Groups[1].Value
    if (!$scriptUrl.StartsWith("http")) {
        if ($scriptUrl.StartsWith("/")) {
            $scriptUrl = "https://qaisarpaints.com" + $scriptUrl
        } else {
            $scriptUrl = "https://qaisarpaints.com/" + $scriptUrl
        }
    }
    Write-Output "Script: $scriptUrl"
    try {
        $js = $client.DownloadString($scriptUrl)
        if ($js.ToLower().Contains("raw") -and $js.ToLower().Contains("material")) {
            Write-Output ">>> FOUND RAW MATERIALS in $scriptUrl (Length: $($js.Length))"
            [System.IO.File]::WriteAllText("qaisar_raw_bundle.js", $js)
        }
    } catch {
        Write-Output "Failed: $scriptUrl"
    }
}
