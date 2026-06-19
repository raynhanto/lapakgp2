<?php
/**
 * Lapak Golden Park 2 — Emergency fix / cache clear
 * Visit: /fix.php?token=gp2deploy2026
 */
if (($_GET['token'] ?? '') !== 'gp2deploy2026') {
    http_response_code(403); die('403 Forbidden');
}

ini_set('display_errors', 1);
error_reporting(E_ALL);

$base = dirname(__DIR__);
$out  = [];

// ── 1. Clear bootstrap/cache ───────────────────────────────────────────
foreach (glob($base . '/bootstrap/cache/*.php') as $f) {
    @unlink($f);
    $out[] = "Deleted: " . basename($f);
}

// ── 2. Clear compiled views ────────────────────────────────────────────
foreach (glob($base . '/storage/framework/views/*.php') as $f) {
    @unlink($f);
    $out[] = "Deleted view: " . basename($f);
}

// ── 3. Show key file status ────────────────────────────────────────────
$checks = [
    'public/build/manifest.json' => $base . '/public/build/manifest.json',
    'public/build/assets/'       => $base . '/public/build/assets',
    'vendor/autoload.php'        => $base . '/vendor/autoload.php',
    '.env'                       => $base . '/.env',
];

// ── 4. Try to bootstrap Laravel ───────────────────────────────────────
$bootstrapOk = false;
$bootstrapError = '';
try {
    require $base . '/vendor/autoload.php';
    $app = require $base . '/bootstrap/app.php';
    $bootstrapOk = true;
} catch (\Throwable $e) {
    $bootstrapError = $e->getMessage() . ' @ ' . $e->getFile() . ':' . $e->getLine();
}

// ── 5. Read last 60 lines of log ──────────────────────────────────────
$logFile = $base . '/storage/logs/laravel.log';
$logLines = '';
if (file_exists($logFile)) {
    $lines = file($logFile);
    $logLines = implode('', array_slice($lines, -60));
}

?><!DOCTYPE html>
<html>
<head><meta charset="utf-8"><title>Fix</title>
<style>
body{background:#111;color:#d4f5d4;font-family:monospace;padding:1.5rem;font-size:.8rem;line-height:1.5}
h2{color:#8DC63F;margin:1.2rem 0 .4rem} pre{background:#0a1f1d;padding:.75rem;border-radius:6px;white-space:pre-wrap;word-break:break-all}
.ok{color:#8DC63F} .err{color:#f87171} .warn{color:#fbbf24}
</style>
</head>
<body>
<h1 style="color:#8DC63F">🔧 Lapak Golden Park 2 — Fix</h1>

<h2>Cache Cleared</h2>
<pre><?= $out ? htmlspecialchars(implode("\n", $out)) : 'Nothing to clear (already clean)' ?></pre>

<h2>Key Files</h2>
<pre><?php
foreach ($checks as $label => $path) {
    $exists = file_exists($path) || is_dir($path);
    echo ($exists ? '✓' : '✗ MISSING') . "  $label\n";
}
?></pre>

<h2>Laravel Bootstrap</h2>
<pre><?php
if ($bootstrapOk) {
    echo "<span class='ok'>✓ Bootstrap OK</span>";
} else {
    echo "<span class='err'>✗ FAILED: " . htmlspecialchars($bootstrapError) . "</span>";
}
?></pre>

<h2>Laravel Log (last 60 lines)</h2>
<pre><?= $logLines ? htmlspecialchars($logLines) : '<span class="warn">No log file found</span>' ?></pre>

<p style="margin-top:1.5rem;color:#8DC63F">
    Cache is now cleared.
    <a href="/" style="color:#8DC63F">→ Try homepage</a>
</p>
</body>
</html>
