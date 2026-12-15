<?php
$page_key = 'gallery';
$page_title = 'Creative gallery — GoStellar AI';
$page_description = 'One client, one quarter: video, static and social ads, each tagged with the customer theme it answers. See the GoStellar AI Lucky Days sample run.';
$page_styles = ['gallery.css'];
$page_scripts = ['gallery.js'];
require __DIR__ . '/includes/head.php';
?>
  <body class="page-gallery">
<?php require __DIR__ . '/includes/header.php'; ?>

<main>
      <!-- Hero -->
      <section class="g-hero">
        <div class="container g-hero__top">
          <div class="g-hero__copy">
            <p class="g-hero__eyebrow">AI PRODUCTION · SAMPLE RUN · LUCKY DAYS · IGAMING</p>
            <h1 class="g-hero__title">
              <span>EVERY AD STARTS</span>
              <span class="g-hero__title-accent">FROM AN INSIGHT.</span>
            </h1>
            <p class="g-hero__sub">
              GapMap found what customers ask for. AdTrace showed what competitors run. Then we
              created the ads.
            </p>
          </div>

          <div class="g-hero__aside">
            <p class="g-hero__desc">
              One client, one quarter: video, static and social ads, each tagged with the customer
              theme it answers. Hundreds of variations came out of these concepts.
            </p>
            <div class="g-hero__cta">
              <a
                class="btn btn--purple btn--md"
                href="mailto:info@gostellarai.com?subject=Order%20creatives"
                >Order creatives <span aria-hidden="true">›</span></a
              >
              <a class="btn btn--lime btn--md" href="<?= gs_e(gs_page('gapmap')) ?>">Start with GapMap</a>
            </div>
          </div>
        </div>

        <div class="g-fan" aria-label="Sample Lucky Days ad creatives">
          <img
            class="g-fan__shot"
            src="assets/images/gallery/fan-hero.png"
            alt="Fan of Lucky Days creatives on phones, centered on a panther ad held in hand"
            width="1940"
            height="640"
            fetchpriority="high"
          />
        </div>
      </section>

      <!-- Facts band -->
      <section class="g-facts" aria-label="Sample run at a glance">
        <div class="container g-facts__inner">
          <div class="g-facts__grid">
            <div class="g-facts__item">
              <strong>1</strong>
              <span>Client: Lucky Days, iGaming</span>
            </div>
            <div class="g-facts__item">
              <strong>1</strong>
              <span>Quarter of production</span>
            </div>
            <div class="g-facts__item">
              <strong>100s</strong>
              <span>Variations from these concepts</span>
            </div>
          </div>
          <a class="g-facts__case" href="<?= gs_e(gs_page('lucky-days')) ?>">Lucky Days case study ›</a>
        </div>
      </section>

      <!-- Gallery -->
      <section class="g-gallery" id="gallery">
        <div class="container">
          <p class="g-kicker">01 · THE CREATIVES</p>
          <h2 class="g-title">
            <span>EVERY CREATIVE ANSWERS</span>
            <span class="g-title__accent">ONE CUSTOMER THEME.</span>
          </h2>
          <p class="g-lead">
            Filter by the theme customers told us about. Each ad carries the insight it was built
            on, so nothing ships on a hunch.
          </p>

          <div class="g-filters" role="group" aria-label="Filter creatives by customer theme">
            <button class="g-chip is-active" type="button" data-filter="all" aria-pressed="true">
              All themes <span class="g-chip__n" data-count="all"></span>
            </button>
            <button class="g-chip" type="button" data-filter="fast" aria-pressed="false">
              Fast withdrawals <span class="g-chip__n" data-count="fast"></span>
            </button>
            <button class="g-chip" type="button" data-filter="licensed" aria-pressed="false">
              Licensed &amp; secure <span class="g-chip__n" data-count="licensed"></span>
            </button>
            <button class="g-chip" type="button" data-filter="nodrama" aria-pressed="false">
              No drama <span class="g-chip__n" data-count="nodrama"></span>
            </button>
            <button class="g-chip" type="button" data-filter="local" aria-pressed="false">
              Canadian moments <span class="g-chip__n" data-count="local"></span>
            </button>
            <button class="g-chip" type="button" data-filter="play" aria-pressed="false">
              Slots, live &amp; app <span class="g-chip__n" data-count="play"></span>
            </button>
          </div>

          <div class="g-masonry" id="gallery-grid">
            <figure class="g-card" data-themes="nodrama">
              <img src="assets/images/figma/13_img_afa4_70bf_8ee9bd8cf64c1ae1026aaa6a3bfe14cd.png" alt="Lucky Days video ad: white cat in sunglasses and a bathrobe" width="236" height="417" loading="lazy" />
              <figcaption>
                <span class="g-card__tag">No drama · Video 9:16</span>
                <span class="g-card__title">Poolside cat, more time for the good life</span>
              </figcaption>
            </figure>

            <figure class="g-card" data-themes="fast play">
              <img src="assets/images/figma/20_img_a7ed_a836_f740b64cdc3e0bc775c3f45b118a5926.png" alt="Lucky Days static ad: You can almost hear this. Instant withdrawals." width="327" height="484" loading="lazy" />
              <figcaption>
                <span class="g-card__tag">Fast withdrawals · Static</span>
                <span class="g-card__title">You can almost hear this</span>
              </figcaption>
            </figure>

            <figure class="g-card g-card--wide" data-themes="local">
              <img src="assets/images/figma/01_img_f634_4352_eaaf7860d4365d1adf383811a5f860b8.png" alt="Lucky Days video ad: moose in a pilot uniform flying over a city" width="400" height="268" loading="lazy" />
              <figcaption>
                <span class="g-card__tag">Canadian moments · Video</span>
                <span class="g-card__title">Captain Moose takes off</span>
              </figcaption>
            </figure>

            <figure class="g-card" data-themes="fast">
              <img src="assets/images/figma/04_img_1ee0_27ba_6a93eaee4c35b8c9f690244681e1fa03.png" alt="Lucky Days static ad: Play. Score. Cash Out." width="240" height="300" loading="lazy" />
              <figcaption>
                <span class="g-card__tag">Fast withdrawals · Static</span>
                <span class="g-card__title">Play. Score. Cash Out.</span>
              </figcaption>
            </figure>

            <figure class="g-card" data-themes="nodrama">
              <img src="assets/images/figma/14_img_4ec1_c86c_fe1211dba9e374fd51a19f620ea10a7c.png" alt="Lucky Days video ad: woman in green with a white tiger" width="234" height="421" loading="lazy" />
              <figcaption>
                <span class="g-card__tag">No drama · Video 9:16</span>
                <span class="g-card__title">Calm, confident, a tiger on the sofa</span>
              </figcaption>
            </figure>

            <figure class="g-card" data-themes="play">
              <img src="assets/images/figma/21_img_26e5_f4f0_bc62886295088b82eea4a5e222658b61.png" alt="Lucky Days live casino ad: Live now. The rest is up to you." width="326" height="483" loading="lazy" />
              <figcaption>
                <span class="g-card__tag">Live casino · Static</span>
                <span class="g-card__title">Live now. The rest is up to you.</span>
              </figcaption>
            </figure>

            <figure class="g-card g-card--wide" data-themes="local">
              <img src="assets/images/figma/02_img_8e40_5c19_e212258af1628e05a28cbb4579cde62e.png" alt="Lucky Days video ad: gorilla and groundhog at a Labour Day barbecue" width="400" height="225" loading="lazy" />
              <figcaption>
                <span class="g-card__tag">Canadian moments · Video</span>
                <span class="g-card__title">Labour Day specials, grilled</span>
              </figcaption>
            </figure>

            <figure class="g-card" data-themes="licensed">
              <img src="assets/images/figma/22_img_b8d8_fd43_a550d74927719ed29b9356af4b30f1fc.png" alt="Lucky Days card table ad: Licensed and secure" width="328" height="489" loading="lazy" />
              <figcaption>
                <span class="g-card__tag">Licensed &amp; secure · Static</span>
                <span class="g-card__title">You can almost hear it</span>
              </figcaption>
            </figure>

            <figure class="g-card" data-themes="local nodrama">
              <img src="assets/images/figma/15_img_e91f_4412_1dcaee8bb93a2d4d59e62ce3b5c62c1e.png" alt="Lucky Days video ad: cowboy with a bison in front of a green barn" width="235" height="418" loading="lazy" />
              <figcaption>
                <span class="g-card__tag">Canadian moments · Video 9:16</span>
                <span class="g-card__title">Rocky Mountain rancher, no runaround</span>
              </figcaption>
            </figure>

            <figure class="g-card" data-themes="fast">
              <img src="assets/images/figma/05_img_f486_e3fa_c3145a6d6a401b3b139e85bf599025f7.png" alt="Lucky Days static ad: where fast payouts are real" width="240" height="300" loading="lazy" />
              <figcaption>
                <span class="g-card__tag">Fast withdrawals · Static</span>
                <span class="g-card__title">Where fast payouts are real</span>
              </figcaption>
            </figure>

            <figure class="g-card" data-themes="play">
              <img src="assets/images/gallery/fan-slots.jpg" alt="Lucky Days video ad: slot machine phone in a shattering golden bubble" width="480" height="844" loading="lazy" />
              <figcaption>
                <span class="g-card__tag">Slots · Video 9:16</span>
                <span class="g-card__title">Sevens, bells and shattered glass</span>
              </figcaption>
            </figure>

            <figure class="g-card" data-themes="nodrama fast">
              <img src="assets/images/figma/18_img_2dfe_149d_b76acbb5a1a3ae14fea5bcccc5d3f52a.png" alt="Lucky Days social ad: dog on a beach lounger, fast withdrawals" width="163" height="290" loading="lazy" />
              <figcaption>
                <span class="g-card__tag">No drama · Social 9:16</span>
                <span class="g-card__title">More time for the good life</span>
              </figcaption>
            </figure>

            <figure class="g-card g-card--wide" data-themes="local">
              <img src="assets/images/figma/03_img_5f4b_ac4b_36738932cd91c60b69e2a6be5f54d2ae.png" alt="Lucky Days video ad: skydiver with Canadian flags above a city" width="351" height="237" loading="lazy" />
              <figcaption>
                <span class="g-card__tag">Canadian moments · Video</span>
                <span class="g-card__title">Freefall over the skyline</span>
              </figcaption>
            </figure>

            <figure class="g-card" data-themes="play">
              <img src="assets/images/figma/23_img_6684_0bda_4bead2eda0e345d828f652d93e6ab052.png" alt="Lucky Days mobile ad: Whenever you're ready" width="326" height="483" loading="lazy" />
              <figcaption>
                <span class="g-card__tag">App · Static</span>
                <span class="g-card__title">Whenever you're ready</span>
              </figcaption>
            </figure>

            <figure class="g-card" data-themes="nodrama licensed">
              <img src="assets/images/figma/16_img_add0_d4e6_aa3b1efccc7a4bce412bab37820b4842.png" alt="Lucky Days video ad: grandmother with her phone and a white tiger" width="235" height="419" loading="lazy" />
              <figcaption>
                <span class="g-card__tag">No drama · Video 9:16</span>
                <span class="g-card__title">Dinner, a phone and a tiger</span>
              </figcaption>
            </figure>

            <figure class="g-card" data-themes="fast">
              <img src="assets/images/figma/06_img_4f48_da41_3ebc666b20802d4bdd0256f0133d84cb.png" alt="Lucky Days static ad: Cash out fast, no runaround, $1 minimum deposit" width="240" height="300" loading="lazy" />
              <figcaption>
                <span class="g-card__tag">Fast withdrawals · Static</span>
                <span class="g-card__title">Cash out fast, no runaround</span>
              </figcaption>
            </figure>

            <figure class="g-card" data-themes="play licensed">
              <img src="assets/images/figma/17_img_8f85_6060_873c47d4cc66c9c7e590d645178a6d04.png" alt="Lucky Days video ad: man showing the Lucky Days app on his phone" width="235" height="420" loading="lazy" />
              <figcaption>
                <span class="g-card__tag">App · Video 9:16</span>
                <span class="g-card__title">Show, don't tell: the app in hand</span>
              </figcaption>
            </figure>

            <figure class="g-card" data-themes="fast play">
              <img src="assets/images/figma/19_img_79eb_d85d_ba69504219d472ec4b5ea67d2fed9c31.png" alt="Lucky Days static ad: Casino app built for speed" width="248" height="292" loading="lazy" />
              <figcaption>
                <span class="g-card__tag">Fast withdrawals · Static</span>
                <span class="g-card__title">Built for speed</span>
              </figcaption>
            </figure>

            <figure class="g-card g-card--stage" data-themes="fast play">
              <img src="assets/images/figma/12_img_e821_92b4_43abd12a047de4739eb04d9dbee65bd6.png" alt="Lucky Days ad on a tilted phone: Cash out fast, no runaround" width="243" height="427" loading="lazy" />
              <figcaption>
                <span class="g-card__tag">Fast withdrawals · Social</span>
                <span class="g-card__title">The golden cat, in your feed</span>
              </figcaption>
            </figure>
          </div>

          <p class="g-empty" id="gallery-empty" hidden>No creatives for this theme yet.</p>
        </div>
      </section>

      <!-- CTA -->
      <section class="g-cta" id="book-demo">
        <div class="container g-cta__inner">
          <div class="g-cta__copy">
            <p class="g-cta__eyebrow">AI PRODUCTION</p>
            <h2 class="g-cta__title">
              <span>READY FOR ADS</span>
              <span>BUILT ON <em>INSIGHT?</em></span>
            </h2>
            <p class="g-cta__text">
              Tell us the market. We find the gaps, read the competitors, then produce video, static
              and social creative that answers what customers actually want.
            </p>
            <div class="g-cta__buttons">
              <a
                class="btn btn--purple btn--md"
                href="mailto:info@gostellarai.com?subject=Order%20creatives"
                >Order creatives <span aria-hidden="true">›</span></a
              >
              <a
                class="btn btn--outline btn--md"
                href="mailto:info@gostellarai.com?subject=Book%20a%20Demo%20Call"
                >Book a Demo</a
              >
            </div>
            <p class="g-cta__note">See the reports. Explore the creative. Ask us anything.</p>
          </div>

          <div class="g-cta__stack" aria-hidden="true">
            <img class="g-cta__p g-cta__p--a" src="assets/images/figma/20_img_a7ed_a836_f740b64cdc3e0bc775c3f45b118a5926.png" alt="" width="327" height="484" loading="lazy" />
            <img class="g-cta__p g-cta__p--b" src="assets/images/figma/21_img_26e5_f4f0_bc62886295088b82eea4a5e222658b61.png" alt="" width="326" height="483" loading="lazy" />
            <img class="g-cta__p g-cta__p--c" src="assets/images/figma/22_img_b8d8_fd43_a550d74927719ed29b9356af4b30f1fc.png" alt="" width="328" height="489" loading="lazy" />
          </div>
        </div>
      </section>
    </main>

<?php require __DIR__ . '/includes/footer.php'; ?>
<?php require __DIR__ . '/includes/scripts.php'; ?>
  </body>
</html>
