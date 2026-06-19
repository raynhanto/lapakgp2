<?php
if (($_GET['token'] ?? '') !== 'gp2deploy2026') {
    http_response_code(403); die('403 Forbidden');
}
$base = dirname(__DIR__);
$dirs = [
    $base . '/storage/framework/views',
    $base . '/storage/framework/cache/data',
    $base . '/storage/framework/sessions',
    $base . '/storage/app/public',
    $base . '/storage/logs',
    $base . '/bootstrap/cache',
];
$log = [];
foreach ($dirs as $d) {
    if (!is_dir($d)) {
        mkdir($d, 0755, true);
        $log[] = "Created: $d";
    } else {
        chmod($d, 0755);
        $log[] = "OK:      $d";
    }
}
echo "<pre style='font-family:monospace;background:#111;color:#8DC63F;padding:1rem'>";
echo implode("\n", $log);
echo "\n\nTesting Laravel bootstrap...\n";
try {
    require $base . '/vendor/autoload.php';
    $app = require $base . '/bootstrap/app.php';
    echo "Bootstrap: OK\n";
    // Re-run artisan cache
    $kernel = $app->make(\Illuminate\Contracts\Console\Kernel::class);
    ob_start(); $kernel->call('config:cache'); $o = ob_get_clean();
    echo "config:cache: " . trim($o) . "\n";
    ob_start(); $kernel->call('route:cache'); $o = ob_get_clean();
    echo "route:cache: " . trim($o) . "\n";
    echo "\n✅ Done. <a href='/' style='color:#8DC63F'>→ Try homepage</a>";
} catch (\Throwable $e) {
    echo "ERROR: " . $e->getMessage() . "\n" . $e->getFile() . ':' . $e->getLine();
}
echo "</pre>";
