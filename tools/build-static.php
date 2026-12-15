#!/usr/bin/env php
<?php
/**
 * Render PHP pages to static HTML for GitHub Pages.
 *
 * Usage:
 *   php tools/build-static.php
 *   GS_BASE=/v2 php tools/build-static.php   # optional absolute base
 *
 * Default GS_BASE is empty → relative URLs (works under /v2 and project Pages).
 */

declare(strict_types=1);

$root = dirname(__DIR__);
$outDir = $root . '/dist';
$base = getenv('GS_BASE');
if ($base === false) {
    $base = '';
}
putenv('GS_BASE=' . $base);
// Extensionless links (adtrace) — GitHub Pages still serves adtrace.html for /adtrace
putenv('GS_EXT=');

foreach ($argv as $arg) {
    if (str_starts_with($arg, '--out=')) {
        $outDir = $root . '/' . ltrim(substr($arg, 6), '/');
    }
}

$pages = [
    'index.php' => 'index.html',
    'adtrace.php' => 'adtrace.html',
    'gapmap.php' => 'gapmap.html',
    'creative-gallery.php' => 'creative-gallery.html',
    'lucky-days.php' => 'lucky-days.html',
    'privacy.php' => 'privacy.html',
    'terms.php' => 'terms.html',
];

$copyDirs = ['css', 'js', 'assets'];

if (is_dir($outDir)) {
    passthru('rm -rf ' . escapeshellarg($outDir));
}
mkdir($outDir, 0755, true);

foreach ($pages as $src => $dest) {
    $srcPath = $root . '/' . $src;
    if (!is_file($srcPath)) {
        fwrite(STDERR, "Missing $src\n");
        exit(1);
    }

    // Clear page locals so ?? defaults in head.php don't leak across pages
    foreach ([
        'page_key', 'page_title', 'page_description', 'page_styles',
        'page_extra_head', 'page_canonical', 'page_body_class',
    ] as $var) {
        unset($$var);
    }

    ob_start();
    include $srcPath;
    $html = ob_get_clean();

    // Strip any leftover .php / .html in page links → extensionless
    $html = preg_replace('/\b([a-z0-9\-]+)\.php(\b|#)/i', '$1$2', $html) ?? $html;
    $html = preg_replace('/\b([a-z0-9\-]+)\.html(\b|#)/i', '$1$2', $html) ?? $html;

    file_put_contents($outDir . '/' . $dest, $html);
    echo "Wrote {$dest}\n";
}

foreach ($copyDirs as $dir) {
    $from = $root . '/' . $dir;
    $to = $outDir . '/' . $dir;
    if (!is_dir($from)) {
        continue;
    }
    passthru('cp -R ' . escapeshellarg($from) . ' ' . escapeshellarg($to), $code);
    if ($code !== 0) {
        fwrite(STDERR, "Failed copying $dir\n");
        exit(1);
    }
    echo "Copied {$dir}/\n";
}

// .nojekyll for GitHub Pages (allow folders starting with _)
file_put_contents($outDir . '/.nojekyll', '');

// Apache helper (ignored on GitHub Pages)
$ht = $root . '/.htaccess';
if (is_file($ht)) {
    copy($ht, $outDir . '/.htaccess');
}

echo "\nStatic build ready in {$outDir} (GS_BASE={$base})\n";
