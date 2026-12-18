<?php
/**
 * GoStellar AI — shared site config & helpers.
 * Figma: GOSTELLAR AI (Copy) design system.
 */

declare(strict_types=1);

if (defined('GS_BOOTSTRAPPED')) {
    return;
}
define('GS_BOOTSTRAPPED', true);

/** Absolute filesystem root of the site */
define('GS_ROOT', dirname(__DIR__));

/**
 * Public URL base ('' at domain root, '/v2' or '/gostellar-ai-v2' under a path).
 * Override with env GS_BASE, else infer from SCRIPT_NAME when not CLI.
 */
if (!defined('GS_BASE')) {
    $fromEnv = getenv('GS_BASE');
    if ($fromEnv !== false && $fromEnv !== '') {
        define('GS_BASE', rtrim(str_replace('\\', '/', (string) $fromEnv), '/'));
    } elseif (PHP_SAPI !== 'cli' && !empty($_SERVER['SCRIPT_NAME'])) {
        $dir = str_replace('\\', '/', dirname((string) $_SERVER['SCRIPT_NAME']));
        define('GS_BASE', ($dir === '/' || $dir === '.' || $dir === '') ? '' : rtrim($dir, '/'));
    } else {
        define('GS_BASE', '');
    }
}

/**
 * Page extension for generated links:
 * - php  → local / Apache (adtrace.php)
 * - ''   → extensionless pretty URLs (adtrace) — GitHub Pages serves adtrace.html
 * - html → legacy static (adtrace.html) — avoid; leaves .html in the URL
 * Override with env GS_EXT when exporting static files.
 */
if (!defined('GS_EXT')) {
    $ext = getenv('GS_EXT');
    if ($ext === false) {
        $ext = 'php';
    }
    define('GS_EXT', ($ext === 'html' || $ext === 'php' || $ext === '') ? $ext : 'php');
}

/** Cache-bust query for shared assets */
const GS_CSS_V = [
    'global' => '14',
    'header' => '18',
    'footer' => '17',
    'product' => '16',
    'home' => '127',
    'gapmap' => '144',
    'adtrace' => '83',
    'gallery' => '80',
    'case' => '95',
    'responsive' => '4',
];

const GS_JS_V = [
    'components' => '3',
    'site' => '11',
    'gallery' => '2',
];

require_once __DIR__ . '/buttons.php';
require_once __DIR__ . '/tokens.php';
require_once __DIR__ . '/animations.php';

/**
 * Escape for HTML text/attributes.
 */
function gs_e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Build a site-relative URL (respects GS_BASE).
 * Prefer relative paths (no leading slash) so /v2 and project Pages both work.
 */
function gs_url(string $path = ''): string
{
    $path = ltrim(str_replace('\\', '/', $path), '/');
    $base = rtrim(GS_BASE, '/');

    if ($path === '') {
        if ($base === '') {
            return './';
        }
        return $base . '/';
    }

    // Absolute URLs / mailto / hash-only pass through
    if (preg_match('#^(https?:)?//|^mailto:|^tel:|^/#', $path)) {
        return $path;
    }

    if ($base === '') {
        return $path;
    }
    return $base . '/' . $path;
}

/**
 * Page URL for current GS_EXT: index.php / adtrace / index.html
 */
function gs_page(string $stem, string $hash = ''): string
{
    $stem = preg_replace('/\.(php|html)$/', '', $stem) ?? $stem;
    $hash = ltrim($hash, '#');

    // Extensionless home must stay path-qualified (./#id), or same-page hashes break off-home
    if (GS_EXT === '' && $stem === 'index') {
        $home = gs_url('');
        if ($hash === '') {
            return $home;
        }
        return ($home === './') ? './#' . $hash : rtrim($home, '/') . '/#' . $hash;
    }

    if (GS_EXT === '') {
        $url = $stem;
    } else {
        $url = $stem . '.' . GS_EXT;
    }

    if ($hash !== '') {
        $url .= '#' . $hash;
    }
    return gs_url($url);
}

/** Primary nav — same on every page (Figma product nav) */
define('GS_NAV', [
    ['key' => 'home', 'label' => 'Home', 'href' => gs_page('index')],
    ['key' => 'adtrace', 'label' => 'AdTrace', 'href' => gs_page('adtrace')],
    ['key' => 'gapmap', 'label' => 'Gap Map', 'href' => gs_page('gapmap')],
    ['key' => 'gallery', 'label' => 'Creative Gallery', 'href' => gs_page('creative-gallery')],
    ['key' => 'case', 'label' => 'Case Study', 'href' => gs_page('lucky-days')],
    ['key' => 'pricing', 'label' => 'Pricing', 'href' => gs_page('index', 'pricing')],
]);

/**
 * CSS href with version from GS_CSS_V when key matches filename stem.
 */
function gs_css(string $file, ?string $version = null): string
{
    $stem = preg_replace('/\.css$/', '', basename($file));
    $v = $version ?? (GS_CSS_V[$stem] ?? '1');
    return gs_e(gs_url('css/' . $file . '?v=' . $v));
}

/**
 * JS href with version.
 */
function gs_js(string $file, ?string $version = null): string
{
    $stem = preg_replace('/\.js$/', '', basename($file));
    $v = $version ?? (GS_JS_V[$stem] ?? '1');
    return gs_e(gs_url('js/' . $file . '?v=' . $v));
}

/**
 * Whether nav item matches current page key.
 */
function gs_nav_active(string $itemKey, string $pageKey): bool
{
    return $itemKey !== '' && $itemKey === $pageKey;
}
