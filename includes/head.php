<?php
/**
 * Document <head>. Expects before include:
 *   $page_title (string)
 *   $page_description (string, optional)
 *   $page_styles (string[] of css filenames, e.g. ['home.css'])
 *   $page_body_class (string, optional — applied later on <body>)
 *   $page_extra_head (string, optional raw HTML)
 */
require_once __DIR__ . '/config.php';

$page_title = $page_title ?? 'GoStellar AI';
$page_description = $page_description ?? 'GoStellar AI turns customer conversations and competitor ads into validated insights, hooks, and creative angles.';
$page_styles = $page_styles ?? [];
$page_extra_head = $page_extra_head ?? '';
$page_key = $page_key ?? '';
$gs_canonical_map = [
    'home' => 'index',
    'adtrace' => 'adtrace',
    'gapmap' => 'gapmap',
    'gallery' => 'creative-gallery',
    'case' => 'lucky-days',
    'privacy' => 'privacy',
    'terms' => 'terms',
];
if (!isset($page_canonical)) {
    $page_canonical = gs_page($gs_canonical_map[$page_key] ?? 'index');
}
?><!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="description" content="<?= gs_e($page_description) ?>" />
    <title><?= gs_e($page_title) ?></title>
    <link rel="canonical" href="<?= gs_e($page_canonical) ?>" />
    <?php /* GitHub Pages keeps *.html files for routing; never leave .html in the address bar */ ?>
    <script>
      (function () {
        var path = location.pathname;
        if (/\.html$/i.test(path)) {
          location.replace(path.replace(/\.html$/i, '') + location.search + location.hash);
        }
      })();
    </script>
    <link rel="stylesheet" href="<?= gs_css('global.css') ?>" />
    <link rel="stylesheet" href="<?= gs_css('header.css') ?>" />
    <link rel="stylesheet" href="<?= gs_css('footer.css') ?>" />
<?php foreach ($page_styles as $style): ?>
    <link rel="stylesheet" href="<?= gs_css($style) ?>" />
<?php endforeach; ?>
    <link rel="stylesheet" href="<?= gs_css('responsive.css') ?>" />
<?= $page_extra_head ?>
  </head>
