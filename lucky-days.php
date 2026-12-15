<?php
$page_key = 'case';
$page_title = 'Lucky Days case study — GoStellar AI';
$page_description = 'Case study: how GoStellar AI found the gaps competitors missed for Lucky Days, an online casino, and turned them into ads that perform.';
$page_styles = ['case.css'];
require __DIR__ . '/includes/head.php';
?>
  <body class="page-case">
<?php require __DIR__ . '/includes/header.php'; ?>

<main>
      <!-- Cinematic hero -->
      <section class="ld-hero">
        <!-- Left: chip stack + dice (pure CSS) -->
        <div class="ld-deco ld-deco--left" aria-hidden="true">
          <span class="ld-chip ld-chip--red ld-chip--float" style="--d: 92px; left: 12px; top: 18px; --rz: -24deg; --rx: 38deg"></span>
          <span class="ld-chip ld-chip--dark ld-chip--float ld-chip--blur" style="--d: 64px; left: 150px; top: 36px; --rz: 12deg; --rx: 50deg"></span>
          <span class="ld-chip ld-chip--red ld-chip--float ld-chip--blur" style="--d: 38px; left: 6px; top: 150px; --rz: 0deg; --rx: 55deg"></span>
          <div class="ld-stack">
            <span class="ld-chip ld-chip--dark" style="--i: 0"></span>
            <span class="ld-chip ld-chip--cream" style="--i: 1"></span>
            <span class="ld-chip ld-chip--red" style="--i: 2"></span>
            <span class="ld-chip ld-chip--dark" style="--i: 3"></span>
            <span class="ld-chip ld-chip--cream" style="--i: 4"></span>
            <span class="ld-chip ld-chip--red" style="--i: 5"></span>
            <span class="ld-chip ld-chip--dark" style="--i: 6"></span>
            <span class="ld-chip ld-chip--red" style="--i: 7"></span>
          </div>
          <span class="ld-chip ld-chip--red ld-chip--lean" style="--d: 176px"></span>
          <span class="ld-die ld-die--red"></span>
          <span class="ld-die ld-die--dark"></span>
        </div>

        <!-- Right: roulette wheel + chips (pure CSS) -->
        <div class="ld-deco ld-deco--right" aria-hidden="true">
          <span class="ld-chip ld-chip--dark ld-chip--float" style="--d: 112px; right: 30px; top: 8px; --rz: 20deg; --rx: 42deg"></span>
          <span class="ld-chip ld-chip--red ld-chip--float ld-chip--blur" style="--d: 56px; right: 190px; top: 0; --rz: -10deg; --rx: 50deg"></span>
          <span class="ld-chip ld-chip--cream ld-chip--float ld-chip--blur" style="--d: 36px; right: 118px; top: 96px; --rz: 0deg; --rx: 55deg"></span>
          <div class="ld-wheel">
            <span class="ld-wheel__ring"></span>
            <span class="ld-wheel__core"></span>
            <span class="ld-wheel__spire"></span>
          </div>
          <span class="ld-chip ld-chip--dark ld-chip--float" style="--d: 130px; right: 150px; bottom: 6px; --rz: -14deg; --rx: 48deg"></span>
        </div>

        <div class="container ld-hero__inner">
          <h1 class="ld-hero__title">LUCKY DAYS</h1>

          <ul class="ld-features" aria-label="What Lucky Days promises">
            <li class="ld-feature">
              <svg class="ld-feature__icon" viewBox="0 0 24 24" width="30" height="30" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M13 2 4.5 13.5H11L10 22l9-12h-6.5L13 2z" />
              </svg>
              <span>Fast<br />Withdrawals</span>
            </li>
            <li class="ld-feature">
              <svg class="ld-feature__icon" viewBox="0 0 24 24" width="30" height="30" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M12 3 5 6v5.5c0 4.6 3 7.7 7 9.5 4-1.8 7-4.9 7-9.5V6l-7-3z" />
                <path d="m9 12 2.2 2.2L15.5 10" />
              </svg>
              <span>Licensed &amp;<br />Approved</span>
            </li>
            <li class="ld-feature">
              <svg class="ld-feature__icon" viewBox="0 0 24 24" width="30" height="30" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="m12 3 2.7 5.6 6.1.9-4.4 4.3 1 6.1L12 17l-5.4 2.9 1-6.1-4.4-4.3 6.1-.9L12 3z" />
              </svg>
              <span>No<br />Drama</span>
            </li>
          </ul>

          <div class="ld-tagline">
            <span class="ld-tagline__line" aria-hidden="true"></span>
            <p class="ld-tagline__text">A BETTER KIND OF <em>CASINO BREAK.</em></p>
            <span class="ld-tagline__line" aria-hidden="true"></span>
          </div>
        </div>
      </section>

      <!-- Intro -->
      <section class="cs-intro">
        <div class="container">
          <div class="cs-intro__meta">
            <p class="cs-meta">CASE STUDY · ONLINE CASINO</p>
            <span class="cs-pill">SAMPLE RUN • LUCKY DAYS • IGAMING</span>
          </div>
          <h2 class="cs-headline">
            <span>HOW LUCKY DAYS FOUND</span>
            <span class="cs-headline__accent">THE GAPS COMPETITORS MISSED</span>
          </h2>
          <p class="cs-intro__lead">
            One online casino, one crowded market. We read what customers ask for, mapped what
            competitors run, and produced the ads that sit in the gap between the two.
          </p>
        </div>
      </section>

      <!-- Creatives reel -->
      <section class="cs-reel" aria-label="Creatives produced for Lucky Days">
        <div class="cs-reel__track">
          <figure class="cs-reel__item">
            <img src="assets/images/figma/20_img_a7ed_a836_f740b64cdc3e0bc775c3f45b118a5926.png" alt="" />
            <figcaption><b>Slots</b><span>9:16 · Video</span></figcaption>
          </figure>
          <figure class="cs-reel__item">
            <img src="assets/images/figma/24_img_5450_ffac_0a2ab627b356d4a09ab77363f17b8df4.png" alt="" />
            <figcaption><b>Roulette</b><span>9:16 · Video</span></figcaption>
          </figure>
          <figure class="cs-reel__item">
            <img src="assets/images/figma/22_img_b8d8_fd43_a550d74927719ed29b9356af4b30f1fc.png" alt="" />
            <figcaption><b>Blackjack</b><span>9:16 · Video</span></figcaption>
          </figure>
          <figure class="cs-reel__item">
            <img src="assets/images/figma/12_img_e821_92b4_43abd12a047de4739eb04d9dbee65bd6.png" alt="" />
            <figcaption><b>Cash Out</b><span>9:16 · Video</span></figcaption>
          </figure>
          <figure class="cs-reel__item">
            <img src="assets/images/figma/23_img_6684_0bda_4bead2eda0e345d828f652d93e6ab052.png" alt="" />
            <figcaption><b>Waiting</b><span>9:16 · Video</span></figcaption>
          </figure>
        </div>
      </section>

      <!-- Project meta -->
      <section class="cs-meta-bar" aria-label="Project facts">
        <div class="container cs-meta-bar__grid">
          <div><span>Client</span><strong>Lucky Days, online casino</strong></div>
          <div><span>Vertical</span><strong>iGaming</strong></div>
          <div><span>Window</span><strong>Last 90 days of market activity</strong></div>
          <div><span>Competitors</span><strong>7 analysed, anonymised here</strong></div>
          <div><span>Solutions used</span><strong>GapMap · AdTrace · AI production</strong></div>
        </div>
      </section>

      <!-- 01 The problem -->
      <section class="cs-sec cs-sec--light" id="challenge">
        <div class="container cs-split">
          <div class="cs-split__main">
            <p class="cs-kicker">01 · The problem</p>
            <h2 class="cs-title">
              <span>SAME MESSAGES.</span>
              <span class="cs-title__accent">MISSED OPPORTUNITIES.</span>
            </h2>
            <p class="cs-text">
              Competitor advertising was dominated by free-play offers and jackpot spectacle. Lucky
              Days needed a clearer way to stand out before spending another quarter of budget on
              the same promises.
            </p>
            <p class="cs-text">
              The team needed to know what players really care about, and where competitors were
              leaving the door open.
            </p>
          </div>

          <aside class="cs-paid" aria-label="What competitors paid to say">
            <h3>What competitors paid to say</h3>
            <div class="cs-paid__row"><span>Free play</span><i style="--w:100%" class="lime"></i><b>229 ads</b></div>
            <div class="cs-paid__row"><span>Game-specific</span><i style="--w:78%" class="lime"></i><b>178 ads</b></div>
            <div class="cs-paid__row"><span>Brand authority</span><i style="--w:62%" class="lime"></i><b>141 ads</b></div>
            <div class="cs-paid__row"><span>Regional pride</span><i style="--w:18%"></i><b>26 ads</b></div>
            <div class="cs-paid__row"><span>Trust / safety</span><i style="--w:6%" class="pain"></i><b>4 ads</b></div>
            <p class="cs-paid__foot">One operator runs nearly half of all casino ads.</p>
          </aside>
        </div>
      </section>

      <!-- 02 GapMap -->
      <section class="cs-sec cs-sec--light" id="gapmap-findings">
        <div class="container">
          <p class="cs-kicker">02 · GAPMAP FINDINGS</p>
          <h2 class="cs-title">
            <span>WHAT CUSTOMERS ASK FOR.</span>
            <span class="cs-title__accent">WHAT NOBODY ANSWERS.</span>
          </h2>
          <p class="cs-lead">
            GapMap read every customer comment on competitors' pages and scored where demand is
            loud and competitor ads are silent.
          </p>

          <div class="cs-themes">
            <article class="cs-theme">
              <span class="cs-theme__icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" width="26" height="26" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M13 2 4.5 13.5H11L10 22l9-12h-6.5L13 2z" /></svg>
              </span>
              <h3 class="cs-theme__title">Fast withdrawals</h3>
              <p class="cs-theme__text">
                Players want winnings in their account without chasing support. A recurring theme in
                customer comments, and one few competitor ads speak to.
              </p>
              <span class="cs-theme__tag">Gap · competitors silent</span>
            </article>
            <article class="cs-theme">
              <span class="cs-theme__icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" width="26" height="26" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3 5 6v5.5c0 4.6 3 7.7 7 9.5 4-1.8 7-4.9 7-9.5V6l-7-3z" /><path d="m9 12 2.2 2.2L15.5 10" /></svg>
              </span>
              <h3 class="cs-theme__title">Licensed &amp; approved</h3>
              <p class="cs-theme__text">
                Trust is the quiet worry behind every deposit. Customers ask who is behind the
                site, and whether it is properly regulated.
              </p>
              <span class="cs-theme__tag">Gap · rarely shown</span>
            </article>
            <article class="cs-theme">
              <span class="cs-theme__icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" width="26" height="26" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="m12 3 2.7 5.6 6.1.9-4.4 4.3 1 6.1L12 17l-5.4 2.9 1-6.1-4.4-4.3 6.1-.9L12 3z" /></svg>
              </span>
              <h3 class="cs-theme__title">No drama</h3>
              <p class="cs-theme__text">
                Players want a relaxed break, not pressure. Calm, playful, human creative stands
                out against a feed of flashing jackpots.
              </p>
              <span class="cs-theme__tag">Gap · open territory</span>
            </article>
          </div>

          <a class="cs-link" href="<?= gs_e(gs_page('gapmap')) ?>">Explore GapMap <span aria-hidden="true">›</span></a>
        </div>
      </section>

      <!-- 03 AdTrace -->
      <section class="cs-sec cs-sec--dark" id="adtrace-learnings">
        <div class="container">
          <p class="cs-kicker">03 · ADTRACE LEARNINGS</p>
          <h2 class="cs-title">
            <span>WHAT COMPETITORS RUN.</span>
            <span class="cs-title__accent">WHAT KEEPS RUNNING.</span>
          </h2>
          <p class="cs-lead cs-lead--dark">
            500+ creatives read from five competitors' casino ads on Meta: what they're made of,
            and which ones keep earning spend.
          </p>

          <div class="cs-compare">
            <div class="cs-compare__col">
              <h3 class="cs-compare__title">What competitors lean on</h3>
              <ul class="cs-compare__list">
                <li>Jackpot and big-win visuals</li>
                <li>Bonus and free-spin offers in the headline</li>
                <li>Flashing slot reels and coin showers</li>
                <li>Urgent, loud, high-contrast copy</li>
              </ul>
            </div>
            <div class="cs-compare__col cs-compare__col--gap">
              <h3 class="cs-compare__title">What's missing</h3>
              <ul class="cs-compare__list cs-compare__list--gap">
                <li>Speed of payout, said plainly</li>
                <li>Licensing and trust, shown not buried</li>
                <li>A calm, human, lifestyle tone</li>
                <li>One clear promise per creative</li>
              </ul>
            </div>
          </div>

          <a class="cs-link cs-link--lime" href="<?= gs_e(gs_page('adtrace')) ?>">Explore AdTrace <span aria-hidden="true">›</span></a>
        </div>
      </section>

      <!-- 04 Creatives -->
      <section class="cs-sec cs-sec--light cs-sec--strip" id="creatives">
        <div class="container">
          <p class="cs-kicker">04 · CREATIVES PRODUCED</p>
          <div class="cs-sec__head">
            <h2 class="cs-title">
              <span>FROM THE GAP</span>
              <span class="cs-title__accent">STRAIGHT TO THE ADS.</span>
            </h2>
            <a class="btn btn--purple btn--md" href="<?= gs_e(gs_page('creative-gallery')) ?>">Open the gallery <span aria-hidden="true">›</span></a>
          </div>
        </div>

        <div class="cs-strip" tabindex="0" aria-label="Creatives produced for Lucky Days">
          <div class="cs-strip__track">
            <figure class="cs-ad">
              <img src="assets/images/figma/20_img_a7ed_a836_f740b64cdc3e0bc775c3f45b118a5926.png" alt="Lucky Days slot ad: You can almost hear this" width="327" height="484" loading="lazy" />
              <figcaption><span>Fast withdrawals</span>You can almost hear this</figcaption>
            </figure>
            <figure class="cs-ad">
              <img src="assets/images/figma/21_img_26e5_f4f0_bc62886295088b82eea4a5e222658b61.png" alt="Lucky Days live casino ad: Live now" width="326" height="483" loading="lazy" />
              <figcaption><span>Live casino</span>Live now. The rest is up to you.</figcaption>
            </figure>
            <figure class="cs-ad">
              <img src="assets/images/figma/22_img_b8d8_fd43_a550d74927719ed29b9356af4b30f1fc.png" alt="Lucky Days card table ad: Licensed and secure" width="328" height="489" loading="lazy" />
              <figcaption><span>Licensed &amp; approved</span>Licensed &amp; secure.</figcaption>
            </figure>
            <figure class="cs-ad">
              <img src="assets/images/figma/23_img_6684_0bda_4bead2eda0e345d828f652d93e6ab052.png" alt="Lucky Days mobile ad: Whenever you're ready" width="326" height="483" loading="lazy" />
              <figcaption><span>No drama</span>Whenever you're ready</figcaption>
            </figure>
            <figure class="cs-ad">
              <img src="assets/images/figma/13_img_afa4_70bf_8ee9bd8cf64c1ae1026aaa6a3bfe14cd.png" alt="Lucky Days video ad: white cat in sunglasses and a bathrobe" width="236" height="417" loading="lazy" />
              <figcaption><span>No drama · Video</span>Poolside cat, more time for the good life</figcaption>
            </figure>
            <figure class="cs-ad">
              <img src="assets/images/figma/14_img_4ec1_c86c_fe1211dba9e374fd51a19f620ea10a7c.png" alt="Lucky Days video ad: woman in green with a white tiger" width="234" height="421" loading="lazy" />
              <figcaption><span>No drama · Video</span>Calm, confident, a tiger on the sofa</figcaption>
            </figure>
            <figure class="cs-ad">
              <img src="assets/images/figma/04_img_1ee0_27ba_6a93eaee4c35b8c9f690244681e1fa03.png" alt="Lucky Days static ad: Play. Score. Cash Out." width="240" height="300" loading="lazy" />
              <figcaption><span>Fast withdrawals</span>Play. Score. Cash Out.</figcaption>
            </figure>
            <figure class="cs-ad">
              <img src="assets/images/figma/01_img_f634_4352_eaaf7860d4365d1adf383811a5f860b8.png" alt="Lucky Days video ad: moose in a pilot uniform" width="400" height="268" loading="lazy" />
              <figcaption><span>Canadian moments · Video</span>Captain Moose takes off</figcaption>
            </figure>
          </div>
        </div>
      </section>

      <!-- 05 Results -->
      <section class="cs-sec cs-sec--dark" id="results">
        <div class="container">
          <p class="cs-kicker">05 · RESULTS</p>
          <h2 class="cs-title">
            <span>INSIGHT IN.</span>
            <span class="cs-title__accent">ADS THAT PERFORM.</span>
          </h2>
          <p class="cs-lead cs-lead--dark">
            Figures are examples from one of our client projects. Here is what moved, and why.
          </p>

          <div class="cs-results">
            <article class="cs-result">
              <strong class="cs-result__num">+30%</strong>
              <h3 class="cs-result__title">Higher click-through rate</h3>
              <p class="cs-result__text">
                Hooks written from real customer themes answered what people were already asking, so
                more of them clicked.
              </p>
            </article>
            <article class="cs-result">
              <strong class="cs-result__num">50%</strong>
              <h3 class="cs-result__title">Lower production costs</h3>
              <p class="cs-result__text">
                AI production turned each insight into video, static and social ads without a
                traditional shoot for every variation.
              </p>
            </article>
            <article class="cs-result">
              <strong class="cs-result__num">2.5x</strong>
              <h3 class="cs-result__title">Faster ad delivery</h3>
              <p class="cs-result__text">
                With the brief already evidence-backed, concepts moved from idea to live creative in
                days, not weeks.
              </p>
            </article>
          </div>
        </div>
      </section>

      <!-- CTA -->
      <section class="cs-cta" id="book-demo">
        <div class="container cs-cta__inner">
          <p class="cs-cta__eyebrow">YOUR MARKET NEXT</p>
          <h2 class="cs-cta__title">
            <span>FIND THE GAPS</span>
            <span><em>YOUR COMPETITORS MISSED.</em></span>
          </h2>
          <p class="cs-cta__text">
            A 30-minute walkthrough of GapMap and AdTrace on a live project, or start with the
            Gap Map for your own market.
          </p>
          <div class="cs-cta__buttons">
            <a
              class="btn btn--purple btn--md"
              href="mailto:info@gostellarai.com?subject=Book%20a%20Demo%20Call"
              >Book a demo <span aria-hidden="true">›</span></a
            >
            <a class="btn btn--lime btn--md" href="<?= gs_e(gs_page('gapmap')) ?>">Order GapMap</a>
          </div>
        </div>
      </section>
    </main>

<?php require __DIR__ . '/includes/footer.php'; ?>
<?php require __DIR__ . '/includes/scripts.php'; ?>
  </body>
</html>
