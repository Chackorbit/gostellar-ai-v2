<?php
/**
 * Design tokens mirror (Figma Colors / Typography).
 * Runtime values live in css/tokens.css — this map is for PHP tooling,
 * inline styles, or docs. Keep in sync with css/tokens.css.
 */

declare(strict_types=1);

const GS_TOKENS = [
    'color' => [
        'purple' => '#5c52e8',
        'purple_deep' => '#4a41d6',
        'purple_soft' => '#8b83f6',
        'lime' => '#b9f94a',
        'lime_soft' => '#c9fb72',
        'bg' => '#17161e',
        'bg_elevated' => '#1c1b24',
        'bg_card_dark' => '#201f29',
        'white' => '#ffffff',
        'off_white' => '#f6f6f8',
        'text' => '#ffffff',
        'text_muted' => 'rgba(255, 255, 255, 0.62)',
        'text_dim' => 'rgba(255, 255, 255, 0.48)',
        'text_dark' => '#17161e',
    ],
    'layout' => [
        'container' => '1160px',
        'gutter' => '40px',
        'header_h' => '80px',
        'radius_btn' => '12px',
        'figma_frame' => 1440,
    ],
    'font' => [
        'sans' => "'Archivo', system-ui, -apple-system, sans-serif",
        'mono' => "'IBM Plex Mono', ui-monospace, monospace",
    ],
];

function gs_token(string $group, string $key, ?string $fallback = null): ?string
{
    return GS_TOKENS[$group][$key] ?? $fallback;
}
