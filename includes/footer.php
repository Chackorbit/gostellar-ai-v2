<?php
/**
 * Site-wide footer — Figma Footer component.
 */
require_once __DIR__ . '/config.php';

$year = (int) date('Y');
?>
    <footer class="footer">
      <div class="container footer__top">
        <div class="footer__brand">
          <a class="logo" href="<?= gs_e(gs_page('index')) ?>" aria-label="GoStellar AI home">
            <img class="logo__img" src="<?= gs_e(gs_url('assets/logo/logo-wordmark-header.svg')) ?>" alt="" width="160" height="22" decoding="async" />
          </a>
          <p class="footer__tagline">Evidence first, then the ads.</p>
        </div>
        <div class="footer__col">
          <h3 class="footer__col-title">Solutions</h3>
          <ul class="footer__list">
            <li><a href="<?= gs_e(gs_page('gapmap')) ?>">Gap Map</a></li>
            <li><a href="<?= gs_e(gs_page('adtrace')) ?>">AdTrace</a></li>
            <li><a href="<?= gs_e(gs_page('creative-gallery')) ?>">Ad production</a></li>
          </ul>
        </div>
        <div class="footer__col">
          <h3 class="footer__col-title">Company</h3>
          <ul class="footer__list">
            <li><a href="<?= gs_e(gs_page('index', 'how-it-works')) ?>">How it works</a></li>
            <li><a href="<?= gs_e(gs_page('lucky-days')) ?>">Case study</a></li>
            <li><a href="<?= gs_e(gs_page('index', 'pricing')) ?>">Pricing</a></li>
          </ul>
        </div>
        <div class="footer__col">
          <h3 class="footer__col-title">Contact</h3>
          <ul class="footer__list">
            <li><a href="mailto:info@gostellarai.com">info@gostellarai.com</a></li>
          </ul>
        </div>
      </div>
      <div class="container">
        <div class="footer__bar">
          <p class="footer__copy">© <?= $year ?> GOSTELLARAI</p>
          <p class="footer__tags">AI ANALYTICS · AI PRODUCTION · PROPRIETARY AI TECH</p>
          <p class="footer__legal"><a href="<?= gs_e(gs_page('privacy')) ?>">[PRIVACY]</a> · <a href="<?= gs_e(gs_page('terms')) ?>">[TERMS]</a></p>
        </div>
      </div>
      <div class="footer__mark" aria-hidden="true">
        <img class="footer__wordmark" src="<?= gs_e(gs_url('assets/images/figma/footer-wordmark.png')) ?>" alt="" width="1440" height="322" />
      </div>
    </footer>
