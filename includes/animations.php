<?php
/**
 * Animation helpers — Figma Animations design system.
 * CSS lives in page styles; these helpers emit consistent class names / attrs.
 */

declare(strict_types=1);

/**
 * Wrapper attrs for scroll / entrance motion.
 *
 * @param array{delay?: string, once?: bool} $opts
 */
function gs_anim_attrs(string $name = 'fade-up', array $opts = []): string
{
    $delay = $opts['delay'] ?? null;
    $once = array_key_exists('once', $opts) ? (bool) $opts['once'] : true;
    $parts = [
        'data-anim="' . gs_e($name) . '"',
        'class="gs-anim"',
    ];
    if ($delay !== null && $delay !== '') {
        $parts[] = 'style="--gs-anim-delay:' . gs_e((string) $delay) . '"';
    }
    if ($once) {
        $parts[] = 'data-anim-once';
    }
    return implode(' ', $parts);
}
