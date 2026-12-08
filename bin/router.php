<?php
declare(strict_types=1);

// Development server router. Never return arbitrary existing project files.
$root = dirname(__DIR__);
try {
    $config = require $root . '/config/bootstrap.php';
    $path = explode('?', $_SERVER['REQUEST_URI'] ?? '/', 2)[0];
    if ($config->basePath !== '' && str_starts_with($path, $config->basePath . '/')) {
        $path = substr($path, strlen($config->basePath));
    } elseif ($config->basePath !== '') {
        $path = '';
    }
    $allowed = ['assets/vendor/bootstrap.min.css' => 'text/css; charset=utf-8',
        'assets/vendor/bootstrap.bundle.min.js' => 'text/javascript; charset=utf-8',
        'assets/css/tokens.css' => 'text/css; charset=utf-8',
        'assets/css/components.css' => 'text/css; charset=utf-8',
        'assets/css/public.css' => 'text/css; charset=utf-8',
        'assets/images/login-inventory-480.webp' => 'image/webp',
        'assets/images/login-inventory-960.webp' => 'image/webp',
        'assets/images/login-inventory-1280.webp' => 'image/webp',
        'assets/images/stockroom-480.webp' => 'image/webp',
        'assets/images/stockroom-960.webp' => 'image/webp',
        'assets/images/stockroom-1440.webp' => 'image/webp',
        'assets/css/layout.css' => 'text/css; charset=utf-8',
        'assets/css/usability.css' => 'text/css; charset=utf-8',
        'assets/js/components.js' => 'text/javascript; charset=utf-8',
        'assets/js/images.js' => 'text/javascript; charset=utf-8',
        'assets/js/api-client.js' => 'text/javascript; charset=utf-8',
        'assets/js/business.js' => 'text/javascript; charset=utf-8',
        'assets/js/pages/products.js' => 'text/javascript; charset=utf-8',
        'assets/js/pages/product-form.js' => 'text/javascript; charset=utf-8',
        'assets/js/pages/movements.js' => 'text/javascript; charset=utf-8',
        'assets/js/pages/history.js' => 'text/javascript; charset=utf-8',
        'assets/js/pages/dashboard.js' => 'text/javascript; charset=utf-8',
        'assets/js/pages/reports.js' => 'text/javascript; charset=utf-8',
        'assets/js/pages/stock-counts.js' => 'text/javascript; charset=utf-8',
        'assets/js/pages/analytics.js' => 'text/javascript; charset=utf-8',
        'assets/js/pages/users.js' => 'text/javascript; charset=utf-8',
        'assets/js/pages/audit-events.js' => 'text/javascript; charset=utf-8',
        'assets/js/pages/auth.js' => 'text/javascript; charset=utf-8',
        'assets/js/pages/account.js' => 'text/javascript; charset=utf-8',
        'assets/js/pages/lookups.js' => 'text/javascript; charset=utf-8',
        'assets/js/pages/preview.js' => 'text/javascript; charset=utf-8'];
    $relative = ltrim($path, '/');
    if (isset($allowed[$relative]) && is_file($root . '/public/' . $relative)) {
        if (!in_array($_SERVER['REQUEST_METHOD'] ?? 'GET', ['GET', 'HEAD'], true)) {
            http_response_code(405);
            header('Allow: GET, HEAD');
            return true;
        }
        $file = $root . '/public/' . $relative;
        $size = (int) filesize($file);
        $modified = (int) filemtime($file);
        $compressible = str_starts_with($allowed[$relative], 'text/') && function_exists('gzencode');
        $gzip = $compressible && preg_match('/\bgzip\b/i', (string) ($_SERVER['HTTP_ACCEPT_ENCODING'] ?? '')) === 1;
        $etag = '"' . dechex($modified) . '-' . dechex($size) . ($gzip ? '-gz' : '') . '"';
        header('Content-Type: ' . $allowed[$relative]);
        header('X-Content-Type-Options: nosniff');
        // Ui::asset() appends a content hash, so versioned URLs are safe to cache as immutable.
        // Unversioned files (preview fixtures, public artwork) keep a short cache and revalidate.
        $versioned = preg_match('/^[0-9a-f]{12}$/', (string) ($_GET['v'] ?? '')) === 1;
        header('Cache-Control: ' . ($versioned ? 'public, max-age=31536000, immutable' : 'public, max-age=3600'));
        header('ETag: ' . $etag);
        header('Last-Modified: ' . gmdate('D, d M Y H:i:s', $modified) . ' GMT');
        if ($compressible) {
            header('Vary: Accept-Encoding');
        }
        $ifNoneMatch = trim((string) ($_SERVER['HTTP_IF_NONE_MATCH'] ?? ''));
        $ifModifiedSince = trim((string) ($_SERVER['HTTP_IF_MODIFIED_SINCE'] ?? ''));
        if (($ifNoneMatch !== '' && $ifNoneMatch === $etag)
            || ($ifNoneMatch === '' && $ifModifiedSince !== '' && (int) strtotime($ifModifiedSince) >= $modified)) {
            http_response_code(304);
            return true;
        }
        if ($gzip) {
            $body = gzencode((string) file_get_contents($file), 6);
            header('Content-Encoding: gzip');
            header('Content-Length: ' . strlen($body));
            if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'GET') {
                echo $body;
            }
            return true;
        }
        header('Content-Length: ' . $size);
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'GET') {
            readfile($file);
        }
        return true;
    }
} catch (Throwable) {
    // Front controller owns safe bootstrap error responses.
}
require $root . '/public/index.php';
return true;
