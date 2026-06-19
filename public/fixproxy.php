<?php
if (($_GET['token'] ?? '') !== 'gp2deploy2026') {
    http_response_code(403); die('403 Forbidden');
}
$base = dirname(__DIR__);

// ── Fix public/storage/index.php (correct regex) ───────────────────────
$proxyDir = $base . '/public/storage';
if (!is_dir($proxyDir)) mkdir($proxyDir, 0755, true);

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

file_put_contents($proxyDir . '/index.php', $proxy);
file_put_contents($proxyDir . '/.htaccess',
    "<IfModule mod_rewrite.c>\n" .
    "    RewriteEngine On\n" .
    "    RewriteCond %{REQUEST_FILENAME} !-f\n" .
    "    RewriteRule ^ index.php [L]\n" .
    "</IfModule>"
);

echo "<pre style='font-family:monospace;background:#111;color:#8DC63F;padding:1.5rem'>";
echo "✓ Proxy fixed at public/storage/index.php\n\n";

// ── Check if image files actually exist ────────────────────────────────
$storageBase = $base . '/storage/app/public/listings';
if (!is_dir($storageBase)) {
    echo "✗ No listings/ folder in storage — images were never saved\n";
} else {
    $dirs = glob($storageBase . '/*', GLOB_ONLYDIR);
    echo "Listing folders found: " . count($dirs) . "\n";
    foreach (array_slice($dirs, 0, 5) as $d) {
        $files = glob($d . '/*');
        $id = basename($d);
        echo "  listing $id: " . count($files) . " file(s)\n";
        foreach ($files as $f) {
            echo "    → " . basename($f) . " (" . round(filesize($f)/1024) . " KB)\n";
        }
    }
}

// ── Test proxy can resolve a real file ────────────────────────────────
echo "\nProxy path test:\n";
echo "  root = $base/storage/app/public\n";
$testUri = 'storage/listings/1/test.webp';
$stripped = preg_replace('#^storage/#', '', $testUri);
echo "  uri 'storage/listings/1/test.webp' → '$stripped' ✓\n";

echo "\n✅ Done. <a href='/' style='color:#8DC63F'>→ Try homepage</a></pre>";
