<?php
/**
 * Site-wide header — Figma Header component.
 * Expects: $page_key (string) — one of GS_NAV keys, or '' for none.
 */
require_once __DIR__ . '/config.php';

$page_key = $page_key ?? '';
?>
    <header class="header" id="site-header">
      <div class="container header__inner">
        <a class="logo" href="<?= gs_e(gs_page('index')) ?>" aria-label="GoStellar AI home">GoStellar<span class="logo__ai">AI</span></a>
        <nav class="header__nav" aria-label="Primary">
<?php foreach (GS_NAV as $item):
    $active = gs_nav_active($item['key'], $page_key);
?>
          <a class="header__link<?= $active ? ' is-active' : '' ?>" href="<?= gs_e(gs_url($item['href'])) ?>"<?= $active ? ' aria-current="page"' : '' ?>><?= gs_e($item['label']) ?></a>
<?php endforeach; ?>
        </nav>
        <div class="header__actions">
          <?= gs_btn('Book a Demo', gs_page('index', 'book-demo'), [
              'variant' => 'outline',
              'size' => 'sm',
              'class' => 'header__demo',
          ]) . "\n" ?>
          <button class="header__burger" type="button" aria-label="Open menu" aria-expanded="false" data-menu-toggle>
            <span></span><span></span><span></span>
          </button>
        </div>
      </div>
      <div class="header__mobile">
<?php foreach (GS_NAV as $item):
    $active = gs_nav_active($item['key'], $page_key);
?>
        <a class="header__mobile-link<?= $active ? ' is-active' : '' ?>" href="<?= gs_e(gs_url($item['href'])) ?>"<?= $active ? ' aria-current="page"' : '' ?>><?= gs_e($item['label']) ?></a>
<?php endforeach; ?>
        <?= gs_btn('Book a Demo', gs_page('index', 'book-demo'), [
            'variant' => 'lime',
            'size' => 'md',
        ]) ?>
      </div>
    </header>
