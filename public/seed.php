<?php
/**
 * Lapak Golden Park 2 — Run SampleListingSeeder
 * Visit: /seed.php?token=gp2deploy2026
 */
if (($_GET['token'] ?? '') !== 'gp2deploy2026') {
    http_response_code(403); die('403 Forbidden');
}

set_time_limit(300); // 5 minutes for image downloads
ini_set('display_errors', 1);
error_reporting(E_ALL);

$base = dirname(__DIR__);

// Stream output immediately
ob_implicit_flush(true);
ob_end_flush();

?><!DOCTYPE html>
<html>
<head><meta charset="utf-8"><title>Seed Data</title>
<style>
*{box-sizing:border-box;margin:0;padding:0}
body{font-family:monospace;background:#1D3D3A;color:#e2f5e0;padding:2rem}
h1{color:#8DC63F;margin-bottom:1.5rem}
.box{background:#172e2b;border:1px solid #2a5450;border-radius:8px;padding:1.25rem;margin-bottom:1rem}
.ok{color:#8DC63F} .err{color:#f87171} .info{color:#94a3b8}
pre{font-size:.78rem;white-space:pre-wrap;word-break:break-all;margin-top:.5rem;line-height:1.6}
a{color:#8DC63F}
</style>
</head>
<body>
<h1>🌿 Lapak Golden Park 2 — Seed Sample Data</h1>
<?php

function out(string $msg, string $cls = 'info'): void {
    echo "<p class='$cls'>$msg</p>\n";
    ob_flush();
}

function box(string $title, callable $fn): void {
    echo "<div class='box'><strong style='color:#8DC63F'>$title</strong><pre>";
    ob_flush();
    try {
        $fn();
        echo "</pre><p class='ok'>✓ Done</p></div>\n";
    } catch (\Throwable $e) {
        echo htmlspecialchars($e->getMessage() . "\n" . $e->getFile() . ':' . $e->getLine());
        echo "</pre><p class='err'>✗ Error</p></div>\n";
    }
    ob_flush();
}

// Bootstrap Laravel
require $base . '/vendor/autoload.php';
$app = require $base . '/bootstrap/app.php';
$kernel = $app->make(\Illuminate\Contracts\Console\Kernel::class);

box('Running SampleListingSeeder', function() use ($kernel) {
    ob_start();
    $exit = $kernel->call('db:seed', [
        '--class' => 'SampleListingSeeder',
        '--force' => true,
    ]);
    $output = ob_get_clean();
    echo htmlspecialchars($output ?: '(seeder ran silently)');
    echo "\nExit code: $exit";
});

$kernel->terminate(
    \Illuminate\Http\Request::capture(),
    new \Illuminate\Http\Response()
);

?>
<div class="box">
    <p class="ok">✅ Seeding selesai!</p>
    <p style="margin-top:.75rem"><a href="/">→ Lihat Homepage</a></p>
</div>
</body>
</html>
