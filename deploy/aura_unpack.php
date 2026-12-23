<?php
// One-time deployment extractor; deletes archives and itself upon completion.
$expected = 'AuraUnpack2026If0';
if (!isset($_GET['token']) || !hash_equals($expected, (string) $_GET['token'])) {
    http_response_code(403);
    exit('Forbidden');
}
@set_time_limit(300);
$zips = glob(__DIR__ . '/part_*.zip');
sort($zips);
$extracted = 0;
foreach ($zips as $zf) {
    $zip = new ZipArchive();
    if ($zip->open($zf) === true) {
        $zip->extractTo(__DIR__);
        $zip->close();
        $extracted++;
        @unlink($zf);
    } else {
        echo "Failed: " . basename($zf) . "\n";
    }
}
@unlink(__DIR__ . '/index2.html');
@unlink(__FILE__);
echo "OK: Extracted {$extracted} archive chunks and cleaned up.";
