<?php
if (($_GET['token'] ?? '') !== 'gp2deploy2026') {
    http_response_code(403); die('403 Forbidden');
}

$base = dirname(__DIR__);

// Enable error display temporarily
ini_set('display_errors', 1);
error_reporting(E_ALL);

?><!DOCTYPE html>
<html>
<head><meta charset="utf-8"><title>Lapak Golden Park 2 — Diagnostic</title>
<style>
body{background:#111;color:#d4f5d4;font-family:monospace;padding:1.5rem;font-size:.8rem;line-height:1.5}
h2{color:#8DC63F;margin:1.5rem 0 .5rem;font-size:1rem}
pre{white-space:pre-wrap;word-break:break-all;background:#0a1f1d;padding:.75rem;border-radius:6px}
.ok{color:#8DC63F} .err{color:#f87171} .warn{color:#fbbf24}
table{border-collapse:collapse;width:100%}
td,th{padding:.25rem .75rem;text-align:left;border-bottom:1px solid #1a3a37}
</style>
</head>
<body>
<h1 style="color:#8DC63F;font-size:1.2rem">🌿 Lapak Golden Park 2 — Diagnostic</h1>
<p>PHP <?= PHP_VERSION ?> · <?= date('d M Y H:i') ?></p>

<h2>Key Files</h2>
<table>
<?php
$checks = [
    'public/build/manifest.json' => $base . '/public/build/manifest.json',
    'public/build/assets/'       => $base . '/public/build/assets',
    '.env'                       => $base . '/.env',
    'vendor/autoload.php'        => $base . '/vendor/autoload.php',
    'bootstrap/cache/config.php' => $base . '/bootstrap/cache/config.php',
    'bootstrap/cache/routes*.php'=> glob($base . '/bootstrap/cache/routes*.php') ? 'found' : null,
    'storage/logs/'              => $base . '/storage/logs',
    'public/storage/'            => $base . '/public/storage',
];
foreach ($checks as $label => $path) {
    if ($path === 'found') {
        echo "<tr><td>$label</td><td class='ok'>✓ exists</td></tr>";
    } elseif ($path && (file_exists($path) || is_dir($path))) {
        echo "<tr><td>$label</td><td class='ok'>✓ exists</td></tr>";
    } else {
        echo "<tr><td>$label</td><td class='err'>✗ MISSING</td></tr>";
    }
}
?>
</table>

<h2>Laravel Log (last 80 lines)</h2>
<?php
$log = $base . '/storage/logs/laravel.log';
if (!file_exists($log)) {
    echo "<pre class='warn'>Log file not found — no errors yet or wrong path.</pre>";
} else {
    $lines = file($log);
    $tail  = array_slice($lines, -80);
    echo "<pre>" . htmlspecialchars(implode('', $tail)) . "</pre>";
}
?>

<h2>Try Bootstrapping Laravel</h2>
<?php
try {
    require $base . '/vendor/autoload.php';
    $app = require $base . '/bootstrap/app.php';
    echo "<p class='ok'>✓ Bootstrap OK</p>";

    $kernel = $app->make(\Illuminate\Contracts\Http\Kernel::class);
    echo "<p class='ok'>✓ HTTP Kernel OK</p>";
} catch (\Throwable $e) {
    echo "<p class='err'>✗ Bootstrap FAILED: " . htmlspecialchars($e->getMessage()) . "</p>";
    echo "<pre class='err'>" . htmlspecialchars($e->getFile() . ':' . $e->getLine()) . "\n" . htmlspecialchars($e->getTraceAsString()) . "</pre>";
}
?>

</body>
</html>
