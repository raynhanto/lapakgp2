<?php
/**
 * Lapak Golden Park 2 — Deploy Script (no exec needed)
 * URL: /deploy.php?token=gp2deploy2026
 */

define('DEPLOY_TOKEN', 'gp2deploy2026');
if (($_GET['token'] ?? '') !== DEPLOY_TOKEN) {
    http_response_code(403); die('<h2>403 Forbidden</h2>');
}

$base = dirname(__DIR__);

?><!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<title>Lapak Golden Park 2 — Deploy</title>
<style>
*{box-sizing:border-box;margin:0;padding:0}
body{font-family:monospace;background:#1D3D3A;color:#e2f5e0;padding:2rem}
h1{color:#8DC63F;margin-bottom:.25rem;font-size:1.4rem}
.sub{color:#8DC63F;opacity:.5;font-size:.8rem;margin-bottom:2rem}
.step{background:#172e2b;border:1px solid #2a5450;border-radius:8px;padding:1rem;margin-bottom:.75rem}
.label{display:flex;align-items:center;gap:.75rem;margin-bottom:.4rem;font-weight:bold}
.ok{background:#8DC63F;color:#1D3D3A;font-size:.7rem;padding:.2rem .6rem;border-radius:999px;font-weight:bold}
.err{background:#f87171;color:#fff;font-size:.7rem;padding:.2rem .6rem;border-radius:999px;font-weight:bold}
pre{font-size:.78rem;opacity:.65;white-space:pre-wrap;word-break:break-all;margin-top:.4rem;max-height:150px;overflow:auto}
.done{background:#8DC63F;color:#1D3D3A;font-weight:bold;padding:1.25rem 1.5rem;border-radius:8px;margin-top:1.5rem;line-height:1.8}
.done a{color:#1D3D3A}
.warn{background:#633806;color:#FAEEDA;padding:1rem;border-radius:8px;margin-top:1rem;font-size:.85rem;line-height:1.6}
</style>
</head>
<body>
<h1>🌿 Lapak Golden Park 2 — Deploy</h1>
<p class="sub">PHP <?= PHP_VERSION ?> · <?= date('d M Y H:i:s') ?></p>

<?php

$allOk = true;

function step(string $label, callable $fn): bool {
    global $allOk;
    echo "<div class='step'>";
    ob_flush(); flush();
    try {
        $out = $fn();
        echo "<div class='label'><span class='ok'>✓ OK</span> $label</div>";
        if ($out) echo "<pre>" . htmlspecialchars($out) . "</pre>";
        echo "</div>";
        ob_flush(); flush();
        return true;
    } catch (\Throwable $e) {
        $allOk = false;
        echo "<div class='label'><span class='err'>✗ ERROR</span> $label</div>";
        echo "<pre>" . htmlspecialchars($e->getMessage()) . "\n" . htmlspecialchars($e->getFile() . ':' . $e->getLine()) . "</pre>";
        echo "</div>";
        ob_flush(); flush();
        return false;
    }
}

// ── Bootstrap Laravel ──────────────────────────────────────────────────
require $base . '/vendor/autoload.php';
$app = require $base . '/bootstrap/app.php';
/** @var \Illuminate\Contracts\Console\Kernel $kernel */
$kernel = $app->make(\Illuminate\Contracts\Console\Kernel::class);

// ── 1. Generate App Key ────────────────────────────────────────────────
step('Generate App Key', function() use ($kernel) {
    ob_start();
    $kernel->call('key:generate', ['--force' => true]);
    return trim(ob_get_clean());
});

// ── 2. Migrate ─────────────────────────────────────────────────────────
step('Migrate Database', function() use ($kernel) {
    ob_start();
    $kernel->call('migrate', ['--force' => true]);
    return trim(ob_get_clean());
});

// ── 3. Seed Subcategories ──────────────────────────────────────────────
step('Seed: Subcategories', function() use ($kernel) {
    ob_start();
    $kernel->call('db:seed', ['--class' => 'SubcategorySeeder', '--force' => true]);
    return trim(ob_get_clean());
});

// ── 4. Seed Admin User ─────────────────────────────────────────────────
step('Seed: Admin User', function() use ($kernel) {
    ob_start();
    $kernel->call('db:seed', ['--class' => 'AdminUserSeeder', '--force' => true]);
    return trim(ob_get_clean());
});

// ── 5. Storage — PHP proxy (no symlink needed) ─────────────────────────
step('Create Storage Proxy', function() use ($base) {
    $publicStorage = $base . '/public/storage';
    $realStorage   = $base . '/storage/app/public';

    if (!is_dir($realStorage)) mkdir($realStorage, 0755, true);
    if (!is_dir($publicStorage)) mkdir($publicStorage, 0755, true);

    file_put_contents($publicStorage . '/.htaccess',
        "<IfModule mod_rewrite.c>\n" .
        "    RewriteEngine On\n" .
        "    RewriteCond %{REQUEST_FILENAME} !-f\n" .
        "    RewriteRule ^ index.php [L]\n" .
        "</IfModule>"
    );

    // NOWDOC — no escaping needed, writes proxy PHP verbatim
    $proxy = <<<'PROXY'
<?php
$root = dirname(__DIR__, 2) . '/storage/app/public';
$uri  = ltrim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');
$uri  = preg_replace('#^storage/#', '', $uri);
$uri  = str_replace('../', '', $uri);
$file = $root . '/' . $uri;
if (!file_exists($file) || is_dir($file)) { http_response_code(404); exit; }
$mime = function_exists('mime_content_type') ? mime_content_type($file) : 'application/octet-stream';
header('Content-Type: ' . $mime);
header('Content-Length: ' . filesize($file));
header('Cache-Control: public, max-age=86400');
readfile($file);
PROXY;

    file_put_contents($publicStorage . '/index.php', $proxy);

    return "Storage proxy created at public/storage/index.php";
});

// ── 6. Set Permissions ─────────────────────────────────────────────────
step('Set Permissions (storage + bootstrap/cache)', function() use ($base) {
    $dirs = [
        $base . '/storage',
        $base . '/bootstrap/cache',
    ];
    $log = [];
    foreach ($dirs as $dir) {
        if (!is_dir($dir)) { mkdir($dir, 0755, true); }
        $iter = new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator($dir, FilesystemIterator::SKIP_DOTS),
            RecursiveIteratorIterator::SELF_FIRST
        );
        chmod($dir, 0755);
        foreach ($iter as $item) {
            chmod($item->getPathname(), $item->isDir() ? 0755 : 0644);
        }
        $log[] = "✓ $dir";
    }
    return implode("\n", $log);
});

// ── 7. Cache Config ────────────────────────────────────────────────────
step('Cache Config', function() use ($kernel) {
    ob_start();
    $kernel->call('config:cache');
    return trim(ob_get_clean());
});

// ── 8. Cache Routes ────────────────────────────────────────────────────
step('Cache Routes', function() use ($kernel) {
    ob_start();
    $kernel->call('route:cache');
    return trim(ob_get_clean());
});

// ── Done ───────────────────────────────────────────────────────────────
$kernel->terminate(
    \Illuminate\Http\Request::capture(),
    new \Illuminate\Http\Response()
);

if ($allOk) {
    @unlink(__FILE__);
    echo "<div class='done'>";
    echo "✅ <b>Deploy selesai!</b> Script sudah dihapus otomatis.<br><br>";
    echo "🔗 <a href='http://lapakgp2.vensalor-kingdom.com'>lapakgp2.vensalor-kingdom.com</a><br>";
    echo "🔐 Admin: <b>admin@pasargp2.com</b> / <b>admin123</b>";
    echo "</div>";
} else {
    echo "<div class='warn'>⚠ Ada step yang gagal — cek output merah di atas.</div>";
}
?>
</body>
</html>
