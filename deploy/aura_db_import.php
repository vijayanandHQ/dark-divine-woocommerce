<?php
$expected = 'AuraDbImport2026If0';
if (!isset($_GET['token']) || !hash_equals($expected, (string) $_GET['token'])) {
    http_response_code(403);
    exit('Forbidden');
}
@set_time_limit(300);

$gz_path = __DIR__ . '/aura_stmts.json.gz';
if (!file_exists($gz_path)) {
    exit('Missing aura_stmts.json.gz');
}
$raw = gzdecode(file_get_contents($gz_path));
$stmts = json_decode($raw, true);
if (!is_array($stmts) || count($stmts) < 10) {
    exit('Invalid statements payload');
}

$mysqli = new mysqli('sql209.infinityfree.com', 'if0_43736214', 's1Td4zZbSg7Ft', 'if0_43736214_aura', 3306);
if ($mysqli->connect_errno) {
    exit('DB Connect Error: ' . $mysqli->connect_error);
}
$mysqli->set_charset('utf8mb4');

$ok = 0;
$errors = [];
foreach ($stmts as $idx => $sql) {
    if (!$mysqli->query($sql)) {
        $errors[] = "Stmt #{$idx}: " . $mysqli->error;
        if (count($errors) >= 10) break;
    } else {
        $ok++;
    }
}

$res = $mysqli->query("SELECT COUNT(*) AS c FROM aura_posts WHERE post_type='product' AND post_status='publish'");
$prod_cnt = $res ? $res->fetch_assoc()['c'] : 'err';
$mysqli->close();

if (empty($errors)) {
    @unlink($gz_path);
    @unlink(__FILE__);
    echo "OK: Executed {$ok} SQL statements. Published products: {$prod_cnt}. Cleaned up.";
} else {
    echo "Executed {$ok}, Errors:\n" . implode("\n", $errors);
}
