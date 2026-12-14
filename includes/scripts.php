<?php
/**
 * Shared scripts + optional page scripts.
 * Expects: $page_scripts (string[] of js filenames under js/, optional)
 */
require_once __DIR__ . '/config.php';

$page_scripts = $page_scripts ?? [];
?>
    <script src="<?= gs_js('components.js') ?>"></script>
<?php foreach ($page_scripts as $script): ?>
    <script src="<?= gs_js($script) ?>"></script>
<?php endforeach; ?>
    <script src="<?= gs_js('site.js') ?>"></script>
