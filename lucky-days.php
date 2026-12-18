<?php
$page_key = 'case';
$page_title = 'Lucky Days case study — GoStellar AI';
$page_description = 'Case study: how GoStellar AI found the gaps competitors missed for Lucky Days, an online casino, and turned them into ads that perform.';
$page_styles = ['product.css', 'gapmap.css', 'adtrace.css', 'home.css', 'case.css'];
require __DIR__ . '/includes/head.php';
?>
  <body class="page-case pd">
<?php require __DIR__ . '/includes/header.php'; ?>

<main>
      <!-- Cinematic hero -->
      <section class="ld-hero">
        <img class="ld-hero__deco ld-hero__deco--left" src="assets/images/figma/ld-hero-deco-left.png?v=2" alt="" width="644" height="1037" />
        <img class="ld-hero__deco ld-hero__deco--right" src="assets/images/figma/ld-hero-deco-right.png?v=2" alt="" width="624" height="1037" />

        <!-- Left: chip stack + dice (pure CSS) -->
        <div class="ld-deco ld-deco--left" aria-hidden="true" hidden>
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
        <div class="ld-deco ld-deco--right" aria-hidden="true" hidden>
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
            <span class="cs-headline__accent">THE GAPS COMPETITORS</span>
            <span class="cs-headline__accent">MISSED.</span>
          </h2>
          <div class="cs-intro__cols">
            <div>
              <p class="cs-intro__lead">
                We identified what players care about and where competitors fall short, turning those
                insights into distinctive creative campaigns.
              </p>
              <a class="btn btn--purple btn--md" href="mailto:info@gostellarai.com?subject=Book%20a%20Demo%20Call">Book a demo <span aria-hidden="true">›</span></a>
            </div>
            <p class="cs-intro__lead">
              GapMap uncovered what players want. AdTrace revealed how competitors advertise. We
              combined both to identify untapped opportunities, develop creative concepts and produce
              the ads.
            </p>
          </div>
        </div>
      </section>

      <section class="cs-stats" aria-label="Sample run in numbers">
        <div class="container">
          <div class="cs-stats__grid cs-stats__grid--four">
            <div class="cs-stats__item"><strong>11,469</strong><span>Comments read</span></div>
            <div class="cs-stats__item"><strong>584</strong><span>Competitor ads decoded</span></div>
            <div class="cs-stats__item"><strong>20+</strong><span>Hooks in the bank</span></div>
            <div class="cs-stats__item"><strong>100s</strong><span>Ad variations created</span><small>Video · Static · Social</small></div>
          </div>
        </div>
      </section>

      <!-- Ads created -->
      <section class="cs-made" aria-labelledby="ads-created-title">
        <div class="container cs-made__head">
          <div>
            <div class="cs-made__meta">
              <p class="cs-meta">THE ADS · AI PRODUCTION</p>
              <span class="cs-pill">SAMPLE RUN • LUCKY DAYS • IGAMING</span>
            </div>
            <h2 class="cs-made__title" id="ads-created-title">
              <span>THE ADS WE CREATED</span>
              <span>FOR LUCKY DAYS.</span>
            </h2>
          </div>
          <p class="cs-made__aside">
            Video ads, each tagged with the creative angle it answers.
            <strong>Hundreds of variations</strong> came out of these concepts: video, static and social.
          </p>
        </div>
      </section>

      <!-- Creatives reel -->
      <section class="cs-reel" aria-label="Creatives produced for Lucky Days">
        <div class="cs-reel__track">
          <figure class="cs-reel__item">
            <img src="assets/images/case/reel-slots-card.png" alt="Lucky Days slots video ad" width="219" height="382" />
          </figure>
          <figure class="cs-reel__item">
            <img src="assets/images/case/reel-roulette-card.png" alt="Lucky Days roulette video ad" width="219" height="382" />
          </figure>
          <figure class="cs-reel__item">
            <img src="assets/images/case/reel-blackjack-card.png" alt="Lucky Days blackjack video ad" width="219" height="382" />
          </figure>
          <figure class="cs-reel__item">
            <img src="assets/images/case/reel-cashout-card.png" alt="Lucky Days cash out video ad" width="219" height="382" />
          </figure>
          <figure class="cs-reel__item">
            <img src="assets/images/case/reel-waiting-card.png" alt="Lucky Days waiting video ad" width="219" height="382" />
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
              <span class="cs-title__accent">MISSED</span>
              <span class="cs-title__accent">OPPORTUNITIES.</span>
            </h2>
            <p class="cs-text">
              Competitor advertising was dominated by free-play offers and game showcases, leaving
              key player needs largely unaddressed. Lucky Days needed a way to stand out with
              creative campaigns grounded in real customer insights, not assumptions.
            </p>
          </div>

          <aside class="cs-paid" aria-label="What competitors paid to say">
            <h3>What competitors paid to say</h3>
            <div class="cs-paid__row"><span>Free play</span><span class="cs-paid__track"><i style="--w:100%" class="lime"></i></span><b>229 ads</b></div>
            <div class="cs-paid__row"><span>Game-specific</span><span class="cs-paid__track"><i style="--w:78%" class="lime"></i></span><b>178 ads</b></div>
            <div class="cs-paid__row"><span>Brand authority</span><span class="cs-paid__track"><i style="--w:62%" class="lime"></i></span><b>141 ads</b></div>
            <div class="cs-paid__row"><span>Regional pride</span><span class="cs-paid__track"><i style="--w:18%"></i></span><b>26 ads</b></div>
            <div class="cs-paid__row"><span>Trust / safety</span><span class="cs-paid__track"><i style="--w:6%" class="pain"></i></span><b>4 ads</b></div>
            <p class="cs-paid__foot">One operator runs nearly half of all casino ads.</p>
          </aside>
        </div>
        <div class="container">
          <div class="cs-problem-cta">
            <p>Are your ads saying the same thing as everyone else’s?</p>
            <div>
              <a class="btn btn--purple btn--md" href="<?= gs_e(gs_page('gapmap')) ?>">Order GapMap <span aria-hidden="true">›</span></a>
              <a class="btn btn--outline btn--md" href="mailto:info@gostellarai.com?subject=Book%20a%20Demo%20Call">Book a demo <span aria-hidden="true">›</span></a>
            </div>
          </div>
        </div>
      </section>

      <!-- 02 The solution -->
      <section class="pd-section pd-section--paper ld-solution" id="solution">
        <div class="container">
          <p class="pd-eyebrow">02 · The solution</p>
          <h2 class="pd-h2">TWO PROPRIETARY ENGINES.<br /><em>ONE ANSWER.</em></h2>
          <div class="ld-engines">
            <article class="ld-engine">
              <header>50% · What customers ask for</header>
              <h3><span>GAP</span>MAP</h3>
              <ul>
                <li>AI read 11,469 comments on 7 competitors’ pages</li>
                <li>1,679 genuine customer signals, spam removed</li>
                <li>20 themes scored by demand and competition</li>
              </ul>
              <a href="<?= gs_e(gs_page('gapmap')) ?>">See the full GapMap demo <span aria-hidden="true">›</span></a>
            </article>
            <article class="ld-engine">
              <header>50% · What competitors run</header>
              <h3>AD<span>TRACE</span></h3>
              <ul>
                <li>AI read 451 casino ads and 205 distinct creatives</li>
                <li>Run time, hooks, offers and funnels, brand by brand</li>
                <li>Five briefs, each tied to its evidence</li>
              </ul>
              <a href="<?= gs_e(gs_page('adtrace')) ?>">See the full AdTrace demo <span aria-hidden="true">›</span></a>
            </article>
          </div>
          <div class="ld-steps">
            <article><b>01</b><strong>AI READS</strong><span>comments and competitor ads</span></article>
            <article><b>02</b><strong>WE CALCULATE</strong><span>demand × open space</span></article>
            <article><b>03</b><strong>WE BRIEF</strong><span>hooks and angles</span></article>
            <article class="is-lime"><b>04</b><strong>WE CREATE</strong><span>video, static, social</span></article>
          </div>
          <div class="pd-strip">
            <h3>Run both engines on your market.</h3>
            <div class="pd-strip__actions">
              <a class="btn btn--indigo btn--md pd-btn-chev" href="<?= gs_e(gs_page('gapmap')) ?>">Order GapMap</a>
              <a class="btn btn--lime btn--md pd-btn-chev" href="<?= gs_e(gs_page('adtrace')) ?>">Start AdTrace</a>
            </div>
          </div>
        </div>
      </section>

      <section class="pd-section pd-section--paper gm-ask" id="customers">
        <div class="container">
          <div class="gm-ask__meta">
            <span class="pd-eyebrow">50% · What customers ask for</span>
            <span class="gm-ask__chip">Sample run · Lucky Days · iGaming</span>
          </div>
          <h2 class="pd-h2">WHAT YOUR CUSTOMERS<br /><em>ACTUALLY CARE ABOUT.</em></h2>
          <p class="gm-ask__pill">
            <span aria-hidden="true">⌕</span> Their pains and needs that nobody addresses.
          </p>
          <p class="pd-lede gm-ask__lede">
            AI analysed 11,469 comments, identifying 1,679 as genuine customer conversations rather
            than spam. Of these, 207<br />
            related to one of 20 key themes. Each theme is supported by
            authentic customer quotes, ready to inspire copywriters.
          </p>
          <div class="gm-ask__stats">
            <article class="gm-ask__stat">
              <strong>11,469</strong>
              <span>Comments read</span>
            </article>
            <article class="gm-ask__stat">
              <strong>1,679</strong>
              <span>Genuine signals</span>
              <small>in scope, spam removed</small>
            </article>
            <article class="gm-ask__stat">
              <strong>20</strong>
              <span>Themes found</span>
            </article>
            <article class="gm-ask__stat gm-ask__stat--lime">
              <strong>26%</strong>
              <span>Free-play ritual</span>
              <small>54 of 207 themed comments</small>
            </article>
          </div>
          <div class="gm-sentiment" aria-label="Theme share by sentiment">
            <div class="gm-sentiment__head">
              <h3>Every theme, ranked</h3>
              <span>Share of 207 themed comments</span>
            </div>
            <div class="gm-sentiment__scale" aria-hidden="true">
              <span>Theme</span>
              <div class="gm-sentiment__scale-track">
                <span>0%</span><span>10%</span><span>20%</span><span>30%</span>
              </div>
              <b>Share</b>
            </div>
            <div class="gm-sentiment__row is-lead">
              <span>Free-play ritual</span>
              <i class="gm-sentiment__bar gm-sentiment__bar--pos" style="--w: 86.7%"></i>
              <b>26%</b>
            </div>
            <div class="gm-sentiment__row">
              <span>High-value prize interest</span>
              <i class="gm-sentiment__bar gm-sentiment__bar--pos" style="--w: 53.3%"></i>
              <b>16%</b>
            </div>
            <div class="gm-sentiment__row">
              <span>Favourite game titles</span>
              <i class="gm-sentiment__bar gm-sentiment__bar--neutral" style="--w: 46.7%"></i>
              <b>14%</b>
            </div>
            <div class="gm-sentiment__row">
              <span>Trust / no scams</span>
              <i class="gm-sentiment__bar gm-sentiment__bar--pain" style="--w: 30%"></i>
              <b>9%</b>
            </div>
            <div class="gm-sentiment__row">
              <span>High-value prize proof</span>
              <i class="gm-sentiment__bar gm-sentiment__bar--pos" style="--w: 26.7%"></i>
              <b>8%</b>
            </div>
            <div class="gm-sentiment__row">
              <span>Responsible-gambling loss</span>
              <i class="gm-sentiment__bar gm-sentiment__bar--pain" style="--w: 23.3%"></i>
              <b>7%</b>
            </div>
            <div class="gm-sentiment__row">
              <span>Live table experience</span>
              <i class="gm-sentiment__bar gm-sentiment__bar--pain" style="--w: 13.3%"></i>
              <b>4%</b>
            </div>
            <div class="gm-sentiment__row">
              <span>Promo fulfilment</span>
              <i class="gm-sentiment__bar gm-sentiment__bar--pain" style="--w: 13.3%"></i>
              <b>4%</b>
            </div>
            <div class="gm-sentiment__row">
              <span>Game-specific hooks</span>
              <i class="gm-sentiment__bar gm-sentiment__bar--neutral" style="--w: 10%"></i>
              <b>3%</b>
            </div>
            <div class="gm-sentiment__row">
              <span>Fast withdrawals</span>
              <i class="gm-sentiment__bar gm-sentiment__bar--pain" style="--w: 3.3%"></i>
              <b>1%</b>
            </div>
            <div class="gm-sentiment__row">
              <span>Rewards programme</span>
              <i class="gm-sentiment__bar gm-sentiment__bar--pos" style="--w: 3.3%"></i>
              <b>1%</b>
            </div>
            <div class="gm-sentiment__row">
              <span>Community / conversation</span>
              <i class="gm-sentiment__bar gm-sentiment__bar--pos" style="--w: 3.3%"></i>
              <b>1%</b>
            </div>
            <div class="gm-sentiment__foot">
              <div class="gm-sentiment__legend">
                <span><i class="pos"></i>Positive</span>
                <span><i class="pain"></i>Pain / negative</span>
                <span><i class="neu"></i>Neutral</span>
              </div>
              <p>+ 8 smaller themes under 1% each</p>
            </div>
          </div>
        </div>
      </section>

      <section class="pd-section pd-section--paper" id="what-you-get">
        <div class="container">
          <div class="pd-section__head">
            <span class="pd-eyebrow">What you get</span>
            <h2 class="pd-h2">EVERY COMPETITOR AD,<br /><em>READ AND EXPLAINED.</em></h2>
            <p class="pd-lede at-chapters__lede">
              Ten chapters, from the whole market down to one brief.
              <span class="at-chapters__chip">Refreshed every month.</span>
            </p>
          </div>
          <div class="at-chapters at-chapters--full">
            <article class="at-chapter">
              <header><span>01</span><h3>The market</h3></header>
              <ul>
                <li>Who runs ads</li>
                <li>Ad formats</li>
                <li>Where they run</li>
              </ul>
            </article>
            <article class="at-chapter">
              <header><span>02</span><h3>What has lasted</h3></header>
              <ul>
                <li>The shortlist: each brand’s longest&#8209;running creative</li>
                <li>Run time per creative, by brand</li>
              </ul>
              <p class="at-chapter__note">
                <strong>Run time is our measure.</strong> Ad libraries show no spend or results. So we use run time: an ad that keeps running is one its advertiser keeps paying for. A sign of confidence, measured fairly against each brand’s own habits.
              </p>
            </article>
            <article class="at-chapter">
              <header><span>03</span><h3>Creative anatomy</h3></header>
              <ul>
                <li>Opening hook × run so far</li>
                <li>Video vs static</li>
                <li>Video length &amp; format</li>
                <li>The first 5 seconds of the video</li>
                <li>What they show</li>
                <li>Hook and copy trends</li>
                <li>Does an offer, a call to action or the format help a creative last?</li>
                <li>Production style</li>
              </ul>
            </article>
            <article class="at-chapter">
              <header><span>04</span><h3>The offer</h3></header>
              <ul>
                <li>Offer type, market-wide and by brand</li>
                <li>Their offers, in their own words</li>
              </ul>
            </article>
            <article class="at-chapter">
              <header><span>05</span><h3>What they say</h3></header>
              <ul>
                <li>The words competitors put on screen, say out loud and write above the ad</li>
                <li>Competitor scripts: how their videos open</li>
                <li>Headline and primary-text families</li>
              </ul>
            </article>
            <article class="at-chapter">
              <header><span>06</span><h3>Where they send people</h3></header>
              <ul>
                <li>The CTA and its position</li>
                <li>The words they use</li>
                <li>Where the ad sends people: app store or website</li>
              </ul>
            </article>
            <article class="at-chapter">
              <header><span>07</span><h3>Brand by brand</h3></header>
              <ul>
                <li>Creative analysis per brand</li>
                <li>Creative swipe board</li>
                <li>Creative library: every ad stored, even after it stops</li>
              </ul>
            </article>
            <article class="at-chapter">
              <header><span>08</span><h3>Compliance phrasing radar</h3></header>
              <ul>
                <li>Age and safer-gambling lines seen, by brand</li>
                <li>Claims to check before your ads go live</li>
              </ul>
            </article>
            <article class="at-chapter">
              <header><span>09</span><h3>What’s in it for your brand</h3></header>
              <ul>
                <li>Five briefs, each tied to its evidence</li>
                <li>A caveat and a test for every brief</li>
                <li>A brief template your team can reuse</li>
              </ul>
            </article>
          </div>
          <div class="at-create">
            <div>
              <h3>
                <em>10.</em> Ad creation: <span>then we make the ads</span>
              </h3>
              <p>
                The briefs go straight to production. We create video, static and social ads from
                them, in 9:16, 1:1 and every placement, ready for your team to launch.
              </p>
            </div>
            <div class="at-create__actions">
              <a class="btn btn--indigo btn--md pd-btn-chev" href="<?= gs_e(gs_page('index', 'book-demo')) ?>">Order creatives</a>
              <a class="btn btn--lime btn--md" href="<?= gs_e(gs_page('creative-gallery')) ?>">See the gallery</a>
            </div>
          </div>
        </div>
      </section>

      <section class="pd-section pd-section--paper" id="where-the-gap-is">
        <div class="container">
          <div class="pd-section__head" style="margin-bottom: 0">
            <span class="pd-eyebrow">The two datasets, crossed</span>
            <h2 class="pd-h2">WHERE <em>THE GAP IS.</em></h2>
            <p class="pd-lede" style="max-width: 760px">
              One answer to one question: <strong>where should we spend first?</strong><br />
              We scored all 20 themes on how loudly customers ask and how much competitor creative
              already answers.
            </p>
          </div>
          <div class="gm-status">
            <div class="gm-status__card gm-status__card--go"><strong>3</strong><span>Go zone</span></div>
            <div class="gm-status__card gm-status__card--stakes"><strong>0</strong><span>High stakes</span></div>
            <div class="gm-status__card"><strong>11</strong><span>Niche</span></div>
            <div class="gm-status__card gm-status__card--skip"><strong>3</strong><span>Skip</span></div>
            <div class="gm-status__card"><strong>3</strong><span>Kept out</span></div>
          </div>
          <h3 class="gm-chart-title">All 20 themes on one map</h3>
          <p class="gm-chart-sub">
            Higher up = customers ask for it more loudly. Further right = more competitor ad-days
            already sit on it.<br />
            Left of the line, nobody is answering yet. Numbers are ranks.
          </p>
          <div class="gm-plot" role="img" aria-label="Scatter plot of 20 themes by customer demand and competitor ad-days">
            <div class="gm-plot__voice" aria-hidden="true">Customer voice</div>
            <div class="gm-plot__rows">
              <div class="gm-plot__row"><b>Very loud</b><small>demand 8–10</small></div>
              <div class="gm-plot__row"><b>Loud</b><small>demand 6–8</small></div>
              <div class="gm-plot__row"><b>Quiet</b><small>demand 4–6</small></div>
              <div class="gm-plot__row"><b>Barely there</b><small>demand under 4</small></div>
            </div>
            <div class="gm-plot__area">
              <div class="gm-plot__zone gm-plot__zone--go"></div>
              <div class="gm-plot__zone gm-plot__zone--mid"></div>
              <div class="gm-plot__zone gm-plot__zone--sat"></div>
              <span class="gm-plot__zonelabel" style="left: 2%">Nobody’s ads ←</span>
              <span class="gm-plot__zonelabel" style="left: 38%">0.20 · open | crowded →</span>
              <span class="gm-plot__zonelabel" style="left: 72%">→ The busiest theme’s ad-days</span>
              <span class="gm-dot gm-dot--go" style="--x: 4.0%; --y: 11.7%">1</span>
              <span class="gm-dot gm-dot--go" style="--x: 9.5%; --y: 11.7%">2</span>
              <span class="gm-dot gm-dot--go" style="--x: 4.0%; --y: 35.7%">3</span>
              <span class="gm-dot" style="--x: 8.9%; --y: 59.4%">4</span>
              <span class="gm-dot" style="--x: 3.8%; --y: 59.4%">5</span>
              <span class="gm-dot" style="--x: 19.0%; --y: 80.0%">6</span>
              <span class="gm-dot" style="--x: 3.8%; --y: 80.0%">7</span>
              <span class="gm-dot" style="--x: 29.1%; --y: 80.0%">8</span>
              <span class="gm-dot" style="--x: 8.9%; --y: 80.0%">9</span>
              <span class="gm-dot" style="--x: 24.1%; --y: 80.0%">10</span>
              <span class="gm-dot gm-dot--skip" style="--x: 67.9%; --y: 59.6%">11</span>
              <span class="gm-dot gm-dot--skip" style="--x: 91.4%; --y: 85.8%">12</span>
              <span class="gm-dot" style="--x: 8.9%; --y: 92.0%">13</span>
              <span class="gm-dot" style="--x: 3.8%; --y: 92.0%">14</span>
              <span class="gm-dot" style="--x: 13.9%; --y: 80.0%">15</span>
              <span class="gm-dot" style="--x: 13.9%; --y: 92.0%">16</span>
              <span class="gm-dot gm-dot--skip" style="--x: 96.4%; --y: 85.8%">17</span>
            </div>
            <div class="gm-plot__axis">
              <span>Competitor activity</span>
            </div>
          </div>
        </div>
        <div class="ld-gap-lower">
          <div class="container">
          <div class="ld-gapstats">
            <article>
              <strong>48%</strong>
              <span>Of player pain points are slow withdrawals</span>
            </article>
            <article>
              <strong>24%</strong>
              <span>Are fraud or scam worries</span>
            </article>
            <article>
              <strong class="is-lime">0</strong>
              <span>Competitors address withdrawal speed in their ads</span>
            </article>
          </div>
          <article class="ld-play">
            <div class="ld-play__top">
              <div>
                <p class="ld-play__id">#1 · H03</p>
                <h3>FAST WITHDRAWALS.<br /><em>NO EXCUSES.</em></h3>
                <p>Position Lucky Days as the fast-payout casino. Lead with speed, not bonuses. Show the withdrawal flow in real time.</p>
              </div>
              <div class="ld-play__score"><strong>9.00</strong><span>Go zone</span></div>
            </div>
            <div class="ld-play__metrics">
              <div><span>Demand</span><b>9/10</b></div>
              <div><span>Saturation</span><b>0.00</b></div>
              <div><span>Format</span><b>Video (screen recording)</b></div>
              <div><span>Trigger</span><b>Launch &amp; ongoing</b></div>
              <div><span>Target</span><b>Experienced players</b></div>
            </div>
            <p class="ld-play__evidence"><strong>Evidence.</strong> 48% of player pain points (12 of 25 direct pain signals) mention withdrawal speed or payout frustration: the single<br />largest pain cluster in the data. On Operator C’s Facebook page, one player reports a 17-hour withdrawal delay with 5<br />unanswered emails. <strong>No competitor addresses withdrawal speed in its advertising.</strong></p>
          </article>
          <article class="ld-play">
            <div class="ld-play__top">
              <div>
                <p class="ld-play__id">#4 · H23</p>
                <h3>WE DON’T DO SPORTS.<br /><em>WE DO SLOTS.</em></h3>
                <p>A bold, casino-first line. Works as a standalone tagline or as an answer<br />to competitor sports noise during NHL and NBA playoffs.</p>
              </div>
              <div class="ld-play__score"><strong>6.88</strong><span>Go zone</span></div>
            </div>
            <div class="ld-play__metrics">
              <div><span>Demand</span><b>8/10</b></div>
              <div><span>Saturation</span><b>0.14</b></div>
              <div><span>Format</span><b>Static (bold type)</b></div>
              <div><span>Trigger</span><b>Seasonal (playoff counter)</b></div>
              <div><span>Target</span><b>Casino-first players</b></div>
            </div>
            <p class="ld-play__evidence"><strong>Evidence.</strong> Most competitors are sportsbooks first. Only one competitor, Operator E, has a genuine casino community, which<br />proves the casino-first audience exists and engages.</p>
          </article>
          <div class="pd-strip">
            <h3>Find the gaps nobody answers in your market.</h3>
            <div class="pd-strip__actions">
              <a class="btn btn--indigo btn--md pd-btn-chev" href="<?= gs_e(gs_page('gapmap')) ?>">Order GapMap</a>
              <a class="btn btn--lime btn--md pd-btn-chev" href="<?= gs_e(gs_page('adtrace')) ?>">Start AdTrace</a>
            </div>
          </div>
          </div>
        </div>
      </section>

      <section class="pd-section pd-section--paper" id="angles">
        <div class="container">
          <p class="pd-eyebrow">04 · What we briefed</p>
          <h2 class="pd-h2">FROM GAPS TO<br /><em>CREATIVE ANGLES.</em></h2>
          <div class="ld-angles">
            <article class="ld-angle ld-angle--purple">
              <header><span>Angle A04</span><span>Hooks: H03 · H10 · H13</span></header>
              <h3>NO FINE PRINT</h3>
              <p>Attack the trust deficit. Lead with transparent terms, fast payouts and licensed play as brand values.</p>
              <p class="ld-angle__label">Proof points</p>
              <ul>
                <li>48% of player pain = withdrawal speed</li>
                <li>24% = fraud or scam concerns</li>
                <li>Operator C’s Facebook page:<br />63% negative sentiment, 0% positive</li>
                <li>No competitor proactively addresses the trust deficit</li>
              </ul>
            </article>
            <article class="ld-angle ld-angle--dark">
              <header><span>Angle A01</span><span>Hooks: H02 · H05 · H15 · H23</span></header>
              <h3>THE CASINO-FIRST CASINO</h3>
              <p>Position Lucky Days as the operator built for casino players. Contrast directly with sportsbook-first competitors.</p>
              <p class="ld-angle__label">Proof points</p>
              <ul>
                <li>Operator D scores 1.0 / 5 on casino content focus</li>
                <li>98% of competitor social engagement carries no genuine casino signal</li>
                <li>47% of competitor posts are sports-first</li>
              </ul>
            </article>
          </div>
          <div class="pd-strip">
            <h3>Get creative angles built on your customers.</h3>
            <div class="pd-strip__actions">
              <a class="btn btn--indigo btn--md pd-btn-chev" href="<?= gs_e(gs_page('gapmap')) ?>">Order GapMap</a>
              <a class="btn btn--lime btn--md pd-btn-chev" href="<?= gs_e(gs_page('adtrace')) ?>">Start AdTrace</a>
            </div>
          </div>
        </div>
      </section>

      <section class="pd-section" id="hook-bank">
        <div class="container">
          <div class="gm-ask__meta">
            <span class="pd-eyebrow">05 · Hook bank</span>
            <span class="gm-ask__chip">Sample run · Lucky Days · iGaming</span>
          </div>
          <h2 class="pd-h2">20+ HOOKS, WRITTEN<br /><em>FROM REAL COMMENTS.</em></h2>
          <p class="ld-hooks__lede">Every hook answers a want or need players wrote in their own words.<br /><mark>No guessing, no generic casino copy.</mark></p>
          <div class="ld-hooks">
            <article><span>Real customer comment</span><h3>“Fast Withdrawals. No Excuses.”</h3><p>“How do I get my money out?”</p><b>Need · Fast payouts</b></article>
            <article><span>Real customer comment</span><h3>“Skip the Search. Play Your Favourite.”</h3><p>“The one I like is the crown exclusive...”</p><b>Need · Favourite games</b></article>
            <article><span>Real customer comment</span><h3>“For Players Who Know Their Games.”</h3><p>“Blazing 7s 🔥🔥🔥”</p><b>Need · Favourite games</b></article>
            <article><span>Real customer comment</span><h3>“No Fine-Print Games. Good Offers Don’t Need Decoding.”</h3><p>“Five percent chance at max win? You call that...”</p><b>Need · Clear terms</b></article>
            <article><h3>“Live Tables, Your Pace, Your Stakes.”</h3><b class="is-lime">Need · Live tables</b></article>
            <article><h3>“Baccarat Night?<br />You Know the Feeling.”</h3><b class="is-lime">Need · Live tables</b></article>
            <article><h3>“Smooth Play, However You Like It.”</h3><b class="is-lime">Need · Easy play</b></article>
            <article><h3>“From Sign-Up to Your Game, Keep It Moving.”</h3><b class="is-lime">Need · Easy play</b></article>
            <article><h3>“Clear Terms Before You Commit.”</h3><b class="is-lime">Need · Clear terms</b></article>
            <article><h3>“We Don’t Do Sports. We Do Slots.”</h3><b class="is-lime">Need · Casino-first</b></article>
            <article><h3>“Your Money Shouldn’t Keep You Waiting.”</h3><b class="is-lime">Need · Fast payouts</b></article>
            <article><h3>“Your Game’s Already Waiting.”</h3><b class="is-lime">Need · Favourite games</b></article>
          </div>
          <p class="ld-hooks__more">+8 more hooks in the bank, each tied to a customer want or need.</p>
          <div class="pd-strip">
            <h3>Get a hook bank built on your customers’ words.</h3>
            <div class="pd-strip__actions">
              <a class="btn btn--indigo btn--md pd-btn-chev" href="<?= gs_e(gs_page('gapmap')) ?>">Order GapMap</a>
              <a class="btn btn--lime btn--md pd-btn-chev" href="<?= gs_e(gs_page('adtrace')) ?>">Start AdTrace</a>
            </div>
          </div>
        </div>
      </section>

      <section class="pd-section" id="result">
        <div class="container">
          <div class="gm-ask__meta">
            <span class="pd-eyebrow">06 · The result</span>
            <span class="gm-ask__chip">Sample run · Lucky Days · iGaming</span>
          </div>
          <h2 class="pd-h2">FROM DATA-BACKED INSIGHTS.<br /><em>TO LAUNCH-READY CREATIVES.</em></h2>
          <div class="ld-result">
            <article class="ld-result__intel">
              <h3>CREATIVE INTELLIGENCE.</h3>
              <p>Data-backed hooks, distinctive creative angles and clear campaign direction rooted in real customer insights.</p>
            </article>
            <article class="ld-result__prod">
              <h3>CREATIVE PRODUCTION.</h3>
              <p>Video and static ads, adapted to multiple formats and ready to launch.</p>
            </article>
          </div>
          <div class="pd-strip">
            <h3>Turn intelligence into creative advantage.</h3>
            <div class="pd-strip__actions">
              <a class="btn btn--indigo btn--md pd-btn-chev" href="<?= gs_e(gs_page('creative-gallery')) ?>">Explore AI Creative</a>
              <a class="btn btn--outline btn--md" href="<?= gs_e(gs_page('gapmap')) ?>">Start with GapMap</a>
            </div>
          </div>
        </div>
      </section>

      <section class="pd-section" id="ads-from-map">
        <div class="container">
          <div class="cs-made__head ld-maphead">
            <div>
              <div class="cs-made__meta">
                <p class="cs-meta">05 · WHAT TO RUN</p>
                <span class="cs-pill">SAMPLE RUN • LUCKY DAYS • IGAMING</span>
              </div>
              <h2 class="cs-made__title">
                <span>THE ADS WE CREATED</span>
                <span>FROM THIS MAP.</span>
              </h2>
            </div>
            <p class="cs-made__aside">
              Each in 9:16 and 1:1, tagged with the angle it answers.
              <strong>Hundreds of variations came out of these concepts.</strong>
            </p>
          </div>
          <div class="ld-mapads">
            <figure>
              <img src="assets/images/case/map-farmer-card.png" alt="Lucky Days Farmer video ad" width="218" height="382" loading="lazy" />
            </figure>
            <figure>
              <img src="assets/images/case/map-panther-card.png" alt="Lucky Days Panther video ad" width="218" height="382" loading="lazy" />
            </figure>
            <figure>
              <img src="assets/images/case/map-queens-card.png" alt="Lucky Days Queens video ad" width="218" height="382" loading="lazy" />
            </figure>
            <figure>
              <img src="assets/images/case/map-dogs-card.png" alt="Lucky Days Dogs video ad" width="219" height="382" loading="lazy" />
            </figure>
            <figure>
              <img src="assets/images/case/map-retarget-card.png" alt="Lucky Days Retargeting video ad" width="219" height="382" loading="lazy" />
            </figure>
          </div>
          <a class="btn btn--purple btn--md ld-mapcta" href="<?= gs_e(gs_page('index', 'book-demo')) ?>">Order creatives like these <span aria-hidden="true">›</span></a>
        </div>
      </section>

      <section class="pricing" id="pricing">
        <div class="container">
          <p class="how__kicker"><span class="how__kicker-num">07</span> · PROPRIETARY SOLUTIONS &amp; PRICING</p>
          <h2 class="how__title">
            <span class="how__title-line">START WITH THE EVIDENCE.</span>
            <span class="how__title-line how__title-line--accent">SCALE WITH THE ADS.</span>
          </h2>
          <p class="how__lead">Both solutions end in a brief. We turn that brief into ads.</p>
          <div class="pricing__grid">
            <article class="sol sol--dark">
              <span class="sol__tag sol__tag--purple">FIND OPPORTUNITIES</span>
              <h3 class="sol__title">THE <em>GAP</em> MAP</h3>
              <p class="sol__for">FOR: “WE DON'T KNOW WHAT OUR CUSTOMERS WANT.”</p>
              <p class="sol__text">
                Customers and competitors on one map. Every theme scored, with hooks and angles ready
                to brief.
              </p>
              <div class="sol__price"><strong>$3,500</strong><span>one-off</span></div>
              <a class="btn btn--purple btn--sm" href="<?= gs_e(gs_page('gapmap')) ?>"
                >Explore The Gap Map <span class="gs-chev" data-icon="icon-chevron-right" data-icon-size="12" aria-hidden="true"></span></a
              >
            </article>
            <article class="sol sol--light">
              <span class="sol__tag sol__tag--lime">TRACK COMPETITORS</span>
              <h3 class="sol__title">AD<em>TRACE</em></h3>
              <p class="sol__for">FOR: “WE'RE RUNNING OUT OF ANGLES TO TEST.”</p>
              <p class="sol__text">
                Every competitor ad, kept even after it's deleted on Meta. See what runs longest,
                what's new and which angles nobody touches.
              </p>
              <div class="sol__price"><strong>$900</strong><span>/ month</span></div>
              <a class="btn btn--lime btn--sm" href="<?= gs_e(gs_page('adtrace')) ?>"
                >Start Ad Trace <span class="gs-chev" data-icon="icon-chevron-right" data-icon-size="12" aria-hidden="true"></span></a
              >
            </article>
            <article class="sol sol--purple">
              <span class="sol__tag sol__tag--white">CREATE ADS</span>
              <h3 class="sol__title">AD PRODUCTION</h3>
              <p class="sol__for">FOR: “WE KEEP MAKING ADS THAT ALL<br />LOOK THE SAME.”</p>
              <p class="sol__text">
                Fresh creative angles. Standout visuals. Video and static ads ready to launch.
              </p>
              <div class="sol__price"><strong>$5,000</strong><span>minimum pack</span></div>
              <a class="btn btn--outline btn--sm sol__btn-light" href="<?= gs_e(gs_page('creative-gallery')) ?>"
                >See Sample Ads <span class="gs-chev" data-icon="icon-chevron-right" data-icon-size="12" aria-hidden="true"></span></a
              >
            </article>
          </div>
          <p class="pricing__note">Prices in USD, excluding tax. Ad Trace runs on a 12-month contract.</p>
          <div class="pricing__banner">
            <div>
              <h3 class="pricing__banner-title">
                NOT SURE <span>WHERE TO START!</span>
              </h3>
              <p>
                From understanding your customers and competitors to creating ads that stand out.
                Let's explore what your brand needs.
              </p>
            </div>
            <a class="btn btn--purple btn--md" href="#book-demo">Let's Discuss</a>
          </div>
        </div>
      </section>

      <section class="demo" id="book-demo">
        <div class="demo__grid">
          <div class="demo__copy">
            <p class="demo__eyebrow">LIVE DEMO</p>
            <h2 class="demo__title">
              <span>DON'T GUESS WHAT</span>
              <span>CUSTOMERS WANT</span>
              <span class="demo__title-accent">KNOW IT.</span>
            </h2>
            <p class="demo__sub">See how we find the Gaps and Create the Ads.</p>
            <p class="demo__text">
              Get a live walkthrough of GapMap and AdTrace, see how customer insights and competitor
              analysis turn into creative opportunities, and explore our video and static ad
              portfolio.
            </p>
            <a class="btn btn--purple demo__cta" href="mailto:info@gostellarai.com?subject=Book%20a%20Demo%20Call">Book a Demo Call</a>
            <p class="demo__note">See the reports. Explore the creative. Ask us anything.</p>
          </div>
          <div class="demo__visual" aria-hidden="true">
            <img src="assets/images/figma/demo-collage.png" alt="" loading="lazy" width="740" height="798" />
          </div>
        </div>
      </section>
    </main>

<?php require __DIR__ . '/includes/footer.php'; ?>
<?php require __DIR__ . '/includes/scripts.php'; ?>
  </body>
</html>
