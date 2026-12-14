<?php
/**
 * Button component helpers — Figma Buttons design system.
 *
 * Variants: purple | lime | outline | indigo | ink | outline-ink
 * Sizes: sm | md
 *
 * Usage:
 *   echo gs_btn('Book a Demo', 'index.php#book-demo', ['variant' => 'outline', 'size' => 'sm']);
 *   echo gs_btn('Order GapMap', 'index.php#book-demo', ['variant' => 'indigo', 'chev' => true]);
 */

declare(strict_types=1);

/**
 * Render a CTA button / link.
 *
 * @param array{
 *   variant?: string,
 *   size?: string,
 *   class?: string,
 *   chev?: bool,
 *   attrs?: array<string, string|bool|null>,
 *   tag?: 'a'|'button'
 * } $opts
 */
function gs_btn(string $label, string $href = '#', array $opts = []): string
{
    $variant = $opts['variant'] ?? 'purple';
    $size = $opts['size'] ?? 'md';
    $extra = trim((string) ($opts['class'] ?? ''));
    $chev = !empty($opts['chev']);
    $tag = $opts['tag'] ?? 'a';
    $attrs = $opts['attrs'] ?? [];

    $classes = ['btn', 'btn--' . $variant, 'btn--' . $size];
    if ($chev) {
        $classes[] = 'pd-btn-chev';
    }
    if ($extra !== '') {
        $classes[] = $extra;
    }

    $attrStr = ' class="' . gs_e(implode(' ', $classes)) . '"';
    if ($tag === 'a') {
        $attrStr .= ' href="' . gs_e($href) . '"';
    } else {
        if (!isset($attrs['type'])) {
            $attrs['type'] = 'button';
        }
    }

    foreach ($attrs as $name => $value) {
        if ($value === null || $value === false) {
            continue;
        }
        if ($value === true) {
            $attrStr .= ' ' . gs_e((string) $name);
            continue;
        }
        $attrStr .= ' ' . gs_e((string) $name) . '="' . gs_e((string) $value) . '"';
    }

    $inner = gs_e($label);
    if ($chev) {
        $inner .= ' <span class="gs-chev" aria-hidden="true" data-icon="icon-chevron-right"></span>';
    }

    return '<' . $tag . $attrStr . '>' . $inner . '</' . $tag . '>';
}

/**
 * Pair of primary + secondary CTAs (common product-page pattern).
 *
 * @param array{variant?: string, size?: string, chev?: bool, class?: string} $primaryOpts
 * @param array{variant?: string, size?: string, chev?: bool, class?: string} $secondaryOpts
 */
function gs_btn_pair(
    string $primaryLabel,
    string $primaryHref,
    string $secondaryLabel,
    string $secondaryHref,
    array $primaryOpts = ['variant' => 'indigo', 'chev' => true],
    array $secondaryOpts = ['variant' => 'outline']
): string {
    return gs_btn($primaryLabel, $primaryHref, $primaryOpts)
        . "\n"
        . gs_btn($secondaryLabel, $secondaryHref, $secondaryOpts);
}
