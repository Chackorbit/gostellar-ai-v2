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
 * Page extension for generated links: php (local) or html (GitHub Pages build).
 * Override with env GS_EXT=html when exporting static files.
 */
if (!defined('GS_EXT')) {
    $ext = getenv('GS_EXT');
    define('GS_EXT', ($ext === 'html' || $ext === 'php') ? $ext : 'php');
}

/** Cache-bust query for shared assets */
const GS_CSS_V = [
    'global' => '12',
    'header' => '12',
    'footer' => '16',
    'product' => '16',
    'home' => '103',
    'gapmap' => '79',
    'adtrace' => '48',
    'gallery' => '37',
    'case' => '34',
    'responsive' => '4',
];

const GS_JS_V = [
    'components' => '2',
    'site' => '10',
    'gallery' => '1',
];

/** Primary nav — same on every page (Figma product nav) */
define('GS_NAV', [
    ['key' => 'home', 'label' => 'Home', 'href' => 'index.' . GS_EXT],
    ['key' => 'adtrace', 'label' => 'AdTrace', 'href' => 'adtrace.' . GS_EXT],
    ['key' => 'gapmap', 'label' => 'Gap Map', 'href' => 'gapmap.' . GS_EXT],
    ['key' => 'gallery', 'label' => 'Creative Gallery', 'href' => 'creative-gallery.' . GS_EXT],
    ['key' => 'case', 'label' => 'Case Study', 'href' => 'lucky-days.' . GS_EXT],
    ['key' => 'pricing', 'label' => 'Pricing', 'href' => 'index.' . GS_EXT . '#pricing'],
]);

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
 * Page filename with current GS_EXT (index.php / index.html).
 */
function gs_page(string $stem, string $hash = ''): string
{
    $stem = preg_replace('/\.(php|html)$/', '', $stem) ?? $stem;
    $url = $stem . '.' . GS_EXT;
    if ($hash !== '') {
        $url .= '#' . ltrim($hash, '#');
    }
    return gs_url($url);
}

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
