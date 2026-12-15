<?php
$page_key = 'gapmap';
$page_title = 'GapMap — GoStellar AI';
$page_description = 'GapMap crosses what customers ask for with what competitors pay to say, and shows you the gap.';
$page_styles = ['product.css', 'gapmap.css'];
require __DIR__ . '/includes/head.php';
?>
  <body class="pd page-gapmap">
<?php require __DIR__ . '/includes/header.php'; ?>

<main>
      <!-- Hero -->
      <section class="pd-hero gm-hero">
        <div class="gm-hero__bg" aria-hidden="true">
          <img src="assets/images/figma/04_img_1ee0_27ba_6a93eaee4c35b8c9f690244681e1fa03.png" alt="" />
          <img src="assets/images/figma/21_img_26e5_f4f0_bc62886295088b82eea4a5e222658b61.png" alt="" />
          <img src="assets/images/figma/17_img_8f85_6060_873c47d4cc66c9c7e590d645178a6d04.png" alt="" />
          <img src="assets/images/figma/22_img_b8d8_fd43_a550d74927719ed29b9356af4b30f1fc.png" alt="" />
          <img src="assets/images/figma/15_img_e91f_4412_1dcaee8bb93a2d4d59e62ce3b5c62c1e.png" alt="" />
          <img src="assets/images/figma/20_img_a7ed_a836_f740b64cdc3e0bc775c3f45b118a5926.png" alt="" />
          <img src="assets/images/figma/16_img_add0_d4e6_aa3b1efccc7a4bce412bab37820b4842.png" alt="" />
          <img src="assets/images/figma/23_img_6684_0bda_4bead2eda0e345d828f652d93e6ab052.png" alt="" />
        </div>
        <div class="container gm-hero__grid">
          <div class="gm-hero__copy">
            <p class="pd-eyebrow">Proprietary AI · Demand × Competitor Ads</p>
            <h1 class="pd-display gm-hero__title" aria-label="GapMap">
              <span class="gap">GAP</span><span class="map">MAP</span>
            </h1>
            <p class="gm-hero__text">
              Two datasets on one map: what customers ask for, and what competitors pay to say. AI
              reads every customer comment on competitors’ pages and every competitor ad. We
              calculate where demand is loud and competitor ads are silent. That is the gap, and it
              comes with hooks ready to brief.
            </p>
            <div class="pd-hero__cta">
              <a class="btn btn--indigo btn--md pd-btn-chev" href="<?= gs_e(gs_page('index', 'book-demo')) ?>">Order GapMap</a>
              <a class="btn btn--outline btn--md" href="<?= gs_e(gs_page('index', 'book-demo')) ?>">Book a demo</a>
            </div>
            <p class="gm-hero__caption">Sample run · Lucky Days · iGaming</p>
          </div>

          <div class="gm-visual">
            <div class="gm-phone gm-phone--asset">
              <img
                src="assets/images/figma/26_gapmap_phone_llama.png"
                alt="Lucky Days sample creative: man and llama on a park bench"
              />
            </div>

            <div class="gm-float gm-float--light">
              <div class="gm-float__row">
                <span class="gm-float__name">Trust / safety</span>
                <span class="gm-tag">GAP</span>
              </div>
              <div class="gm-float__num">4 <small>ads</small></div>
              <div class="gm-float__hatch" aria-hidden="true"></div>
              <div class="gm-float__share"><span>Player theme share</span><b>9%</b></div>
            </div>

            <div class="gm-float gm-float--dark">
              <div class="gm-float__row"><span class="gm-float__name">Free play</span></div>
              <div class="gm-float__num">229 <small>ads</small></div>
              <div class="pd-cells" aria-hidden="true"></div>
              <div class="gm-float__share"><span>Player theme share</span><b>26%</b></div>
            </div>
          </div>
        </div>
      </section>

      <!-- Stats -->
      <section class="pd-stats" aria-label="Sample run in numbers">
        <div class="container pd-stats__grid">
          <div class="pd-stats__item"><strong>11,469</strong><span>Comments Read</span></div>
          <div class="pd-stats__item"><strong>1,679</strong><span>Customer Signals</span></div>
          <div class="pd-stats__item"><strong>584</strong><span>Competitor Ads</span></div>
          <div class="pd-stats__item"><strong>7</strong><span>Competitors</span></div>
          <div class="pd-stats__item"><strong>90</strong><span>Day Window</span></div>
        </div>
      </section>

      <!-- 01 How the AI works -->
      <section class="pd-section" id="how-it-works">
        <div class="container">
          <div class="pd-section__head">
            <span class="pd-eyebrow">01 · How the AI works</span>
            <h2 class="pd-h2">Listen. Audit.<br /><em>Find the gap.</em></h2>
          </div>
          <div class="pd-steps">
            <article class="pd-step pd-step--indigo">
              <span class="pd-step__num">01</span>
              <h3 class="pd-step__label">AI listens</h3>
              <p>
                AI reads every comment on competitors’ Facebook and Instagram pages and sorts out
                <b>the pains and needs nobody addresses.</b> Spam and bots are removed.
              </p>
            </article>
            <article class="pd-step pd-step--dark">
              <span class="pd-step__num">02</span>
              <h3 class="pd-step__label">AI audits</h3>
              <p>
                AI reads every competitor ad: hook, angle, offer and days live.
                <b>Long-running ads count for more,</b> because a brand only keeps paying for what
                works.
              </p>
            </article>
            <article class="pd-step pd-step--lime">
              <span class="pd-step__num">03</span>
              <h3 class="pd-step__label">We calculate the gap</h3>
              <p>
                We score how loudly customers ask for it and how crowded competitor ads already
                are. <b>High demand, low competition</b> wins.
              </p>
            </article>
          </div>
          <div class="pd-strip">
            <h3>See your own market mapped this way.</h3>
            <div class="pd-strip__actions">
              <a class="btn btn--indigo btn--md pd-btn-chev" href="<?= gs_e(gs_page('index', 'book-demo')) ?>">Order GapMap</a>
              <a class="btn btn--outline btn--md" href="<?= gs_e(gs_page('index', 'book-demo')) ?>">Book a Demo</a>
            </div>
          </div>
        </div>
      </section>

      <!-- 02 What customers ask for -->
      <section class="pd-section pd-section--paper gm-ask" id="customers">
        <div class="container">
          <div class="gm-ask__meta">
            <span class="pd-eyebrow">02 · 50% · What customers ask for</span>
            <span class="gm-ask__chip">Sample run · Lucky Days · iGaming</span>
          </div>
          <h2 class="pd-h2">What your customers <em>actually care about.</em></h2>
          <p class="gm-ask__pill">
            <span aria-hidden="true">⌕</span> Their pains and needs that nobody addresses.
          </p>
          <p class="pd-lede gm-ask__lede">
            AI analysed 11,469 comments, identifying 1,679 as genuine customer conversations. Those
            map to 20 themes, ranked by how often players raise them — ready to inspire copywriters.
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
            <!-- Bar widths = share / 30% scale (Figma axis) -->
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
            <div class="gm-sentiment__foot">
              <div class="gm-sentiment__legend">
                <span><i class="pos"></i>Positive</span>
                <span><i class="pain"></i>Pain / negative</span>
                <span><i class="neu"></i>Neutral</span>
              </div>
              <p>+ 8 smaller themes under 1% each</p>
            </div>
          </div>

          <div class="gm-voices">
            <article class="gm-voice gm-voice--dark">
              <header class="gm-voice__head">
                <h3>Free-play ritual</h3>
                <div class="gm-voice__badge">
                  <strong>26%</strong>
                  <span class="gm-voice__tag gm-voice__tag--pos">Positive</span>
                </div>
              </header>
              <p class="gm-voice__desc">
                Players ask for free play and coins, and come back for scheduled drops. It is both a
                way in and a reason to return.
              </p>
              <ul class="gm-voice__quotes">
                <li>
                  <span>A player · Competitor Instagram</span>
                  <q>I’m just glad I didn’t have to climb the Empire State Building to get my free coins.</q>
                </li>
                <li>
                  <span>A player · Competitor Instagram</span>
                  <q>let’s get some coins</q>
                </li>
                <li>
                  <span>A player · Competitor Instagram</span>
                  <q>Would love to have some free play</q>
                </li>
              </ul>
            </article>

            <article class="gm-voice gm-voice--indigo">
              <header class="gm-voice__head">
                <h3>Favourite game titles</h3>
                <div class="gm-voice__badge">
                  <strong>14%</strong>
                  <span class="gm-voice__tag gm-voice__tag--neu">Neutral</span>
                </div>
              </header>
              <p class="gm-voice__desc">
                Players name the exact games they love. That tells you which titles to put in front
                of them.
              </p>
              <ul class="gm-voice__quotes">
                <li>
                  <span>A player · Competitor Instagram</span>
                  <q>The one I like is the crown exclusive, the one with the clovers…</q>
                </li>
                <li>
                  <span>A player · Competitor Instagram</span>
                  <q>Blazing 7s 🔥🔥🔥</q>
                </li>
                <li>
                  <span>A player · Competitor Instagram</span>
                  <q>Mad Hit Diamonds</q>
                </li>
              </ul>
            </article>
          </div>

          <p class="pd-note">
            <strong>Why it matters.</strong> This is the foundation of every hook. Instead of
            guessing what your audience cares about, you build creative from their actual words and
            pain points.
          </p>

          <div class="pd-strip">
            <h3>Get your customers’ own words, ranked by theme.</h3>
            <div class="pd-strip__actions">
              <a class="btn btn--indigo btn--md pd-btn-chev" href="<?= gs_e(gs_page('index', 'book-demo')) ?>">Order GapMap</a>
              <a class="btn btn--outline btn--md" href="<?= gs_e(gs_page('index', 'book-demo')) ?>">Book a Demo</a>
            </div>
          </div>
        </div>
      </section>

      <div class="gm-marquee" aria-hidden="true">
        <div class="gm-marquee__track">
          <span>GoStellar AI</span><span>GoStellar AI</span><span>GoStellar AI</span>
          <span>GoStellar AI</span><span>GoStellar AI</span><span>GoStellar AI</span>
          <span>GoStellar AI</span><span>GoStellar AI</span>
        </div>
      </div>

      <!-- 03 What we found -->
      <section class="pd-section pd-section--paper" id="findings">
        <div class="container">
          <div class="pd-section__head">
            <span class="pd-eyebrow">03 · What we found</span>
            <h2 class="pd-h2">Three openings <em>worth acting on.</em></h2>
          </div>
          <div class="gm-insights">
            <article class="gm-insight gm-insight--white">
              <span class="gm-insight__stat">48%</span>
              <h3>Fast withdrawals</h3>
              <p>
                Withdrawal speed accounts for 48% of identified player pain points. None of the
                analysed competitor ads address it.
              </p>
              <span class="gm-insight__foot">Demand: 9/10 · Saturation: 0.00</span>
            </article>
            <article class="gm-insight gm-insight--indigo">
              <span class="gm-insight__stat">1 of 362</span>
              <h3>Trust &amp; transparency</h3>
              <p>
                Only one of 362 analysed creatives leads with trust, despite strong customer
                concerns about fraud and legitimacy.
              </p>
              <span class="gm-insight__foot">Demand: 9.43 · 22 mentions</span>
            </article>
            <article class="gm-insight gm-insight--dark">
              <span class="gm-insight__stat">47%</span>
              <h3>Casino-first positioning</h3>
              <p>
                With 47% of competitor posts focused on sports, there is an opportunity to
                differentiate through casino-first positioning.
              </p>
              <span class="gm-insight__foot">Demand: 8/10 · Saturation: 0.14</span>
            </article>
          </div>

          <div class="pd-banner" role="note">
            <span>Customer demand</span><i aria-hidden="true">•</i>
            <span>Competitive gap</span><i aria-hidden="true">•</i>
            <span>Creative angle</span><i aria-hidden="true">•</i>
            <span>Actionable recommendation</span>
          </div>

          <p class="pd-note">
            <strong>Why it matters.</strong> Ad longevity is the closest public proxy to proven
            spend. It tells you where competitor money flows, and where it doesn’t.
          </p>
        </div>
      </section>

      <!-- Dark CTA -->
      <section class="pd-cta" id="order">
        <div class="container pd-cta__grid">
          <div>
            <p class="pd-eyebrow pd-eyebrow--lime">Your market, your customers</p>
            <h2><em>Want this map</em> for your brand?</h2>
            <div class="pd-hero__cta">
              <a class="btn btn--indigo btn--md pd-btn-chev" href="<?= gs_e(gs_page('index', 'book-demo')) ?>">Order GapMap</a>
              <a class="btn btn--outline btn--md" href="<?= gs_e(gs_page('index', 'book-demo')) ?>">Book a demo</a>
            </div>
          </div>

          <div class="gm-cta-visual" aria-label="Sample GapMap outputs">
            <div class="gm-card gm-card--insights">
              <h3 class="gm-card__title">Customer insights</h3>
              <div class="gm-bars">
                <div class="gm-bar">
                  <span>Comments</span>
                  <div class="gm-bar__track"><i style="--w: 46%"></i><b>11,469</b></div>
                </div>
                <div class="gm-bar">
                  <span>Genuine</span>
                  <div class="gm-bar__track"><i style="--w: 8%"></i><b>1,679</b></div>
                </div>
                <div class="gm-bar">
                  <span>Themes</span>
                  <div class="gm-bar__track"><i style="--w: 2%"></i><b>20</b></div>
                </div>
              </div>
              <div class="gm-axis"><span>0</span><span>5,000</span><span>10,000</span><span>15,000</span></div>
            </div>

            <div class="gm-card gm-card--funnel">
              <h3 class="gm-card__title">Gap discovery</h3>
              <div class="gm-funnel">
                <div class="gm-funnel__row">
                  <div class="gm-funnel__shape" style="--c:#cfc9ff;--t:0%;--b:5%"></div>
                  <div class="gm-funnel__text"><span>Customer comments analysed</span><b>11,469</b></div>
                </div>
                <div class="gm-funnel__row">
                  <div class="gm-funnel__shape" style="--c:#b3a9ff;--t:5%;--b:10%"></div>
                  <div class="gm-funnel__text"><span>Genuine customer comments identified</span><b>1,679</b></div>
                </div>
                <div class="gm-funnel__row">
                  <div class="gm-funnel__shape" style="--c:#9a8dff;--t:10%;--b:15%"></div>
                  <div class="gm-funnel__text"><span>Comments mapped to key themes</span><b>207</b></div>
                </div>
                <div class="gm-funnel__row">
                  <div class="gm-funnel__shape" style="--c:#7f71f5;--t:15%;--b:20%"></div>
                  <div class="gm-funnel__text"><span>Customer themes scored</span><b>20</b></div>
                </div>
                <div class="gm-funnel__row">
                  <div class="gm-funnel__shape" style="--c:#6558e8;--t:20%;--b:25%"></div>
                  <div class="gm-funnel__text"><span>Strategic creative opportunities</span><b>3</b></div>
                </div>
                <div class="gm-funnel__row">
                  <div class="gm-funnel__shape" style="--c:#b6ee4f;--t:25%;--b:30%"></div>
                  <div class="gm-funnel__text"><span>Data-backed hooks developed</span><b>20</b></div>
                </div>
                <div class="gm-funnel__row">
                  <div class="gm-funnel__shape" style="--c:#c8ff57;--t:30%;--b:35%"></div>
                  <div class="gm-funnel__text"><span>Hooks shortlisted for testing</span><b>11</b></div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- 04 Where the gap is -->
      <section class="pd-section" id="where-the-gap-is">
        <div class="container">
          <div class="pd-section__head" style="margin-bottom: 0">
            <span class="pd-eyebrow">04 · The two datasets, crossed</span>
            <h2 class="pd-h2">Where the <em>gap is.</em></h2>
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
            already sit on it. Left of the line, nobody is answering yet. Numbers are ranks.
          </p>

          <div class="gm-plot" role="img" aria-label="Scatter plot of 20 themes by customer demand and competitor ad-days">
            <div class="gm-plot__rows">
              <div class="gm-plot__row"><b>Very loud</b><small>demand 8–10</small></div>
              <div class="gm-plot__row"><b>Loud</b><small>demand 6–8</small></div>
              <div class="gm-plot__row"><b>Moderate</b><small>demand 4–6</small></div>
              <div class="gm-plot__row"><b>Quiet</b><small>demand 0–4</small></div>
            </div>
            <div class="gm-plot__area">
              <div class="gm-plot__zone gm-plot__zone--go"></div>
              <div class="gm-plot__zone gm-plot__zone--mid"></div>
              <div class="gm-plot__zone gm-plot__zone--sat"></div>
              <span class="gm-plot__zonelabel" style="left: 0">Nobody answering</span>
              <span class="gm-plot__zonelabel" style="left: 34%">Contested</span>
              <span class="gm-plot__zonelabel" style="left: 67%">Crowded</span>

              <span class="gm-dot gm-dot--go" style="--x: 11%; --y: 12%">1</span>
              <span class="gm-dot gm-dot--go" style="--x: 21%; --y: 12%">2</span>
              <span class="gm-dot gm-dot--go" style="--x: 28%; --y: 34%">3</span>
              <span class="gm-dot gm-dot--skip" style="--x: 52%; --y: 16%">4</span>
              <span class="gm-dot gm-dot--skip" style="--x: 77%; --y: 26%">5</span>
              <span class="gm-dot gm-dot--skip" style="--x: 89%; --y: 12%">6</span>
              <span class="gm-dot" style="--x: 8%; --y: 48%">7</span>
              <span class="gm-dot" style="--x: 19%; --y: 58%">8</span>
              <span class="gm-dot" style="--x: 27%; --y: 71%">9</span>
              <span class="gm-dot" style="--x: 12%; --y: 76%">10</span>
              <span class="gm-dot" style="--x: 22%; --y: 86%">11</span>
              <span class="gm-dot" style="--x: 37%; --y: 64%">12</span>
              <span class="gm-dot" style="--x: 45%; --y: 52%">13</span>
              <span class="gm-dot" style="--x: 49%; --y: 77%">14</span>
              <span class="gm-dot" style="--x: 59%; --y: 62%">15</span>
              <span class="gm-dot" style="--x: 66%; --y: 84%">16</span>
              <span class="gm-dot" style="--x: 81%; --y: 70%">17</span>
              <span class="gm-dot gm-dot--out" style="--x: 92%; --y: 46%">18</span>
              <span class="gm-dot gm-dot--out" style="--x: 90%; --y: 90%">19</span>
              <span class="gm-dot gm-dot--out" style="--x: 72%; --y: 48%">20</span>
            </div>
            <div class="gm-plot__axis">
              <span>0 ad-days</span>
              <span>Competitor ad-days →</span>
            </div>
          </div>

          <div class="gm-legend">
            <span><i class="go"></i>Go zone</span>
            <span><i></i>Niche</span>
            <span><i class="skip"></i>Skip</span>
            <span><i class="out"></i>Kept out</span>
          </div>
        </div>
      </section>

      <!-- Closing CTA -->
      <section class="pd-final">
        <div class="container pd-final__inner">
          <div>
            <h2>Find the gap <em>before</em> your competitors do.</h2>
            <p>Get your own GapMap: customer demand, competitor ads and hooks ready to brief.</p>
          </div>
          <div class="pd-final__actions">
            <a class="btn btn--lime btn--md pd-btn-chev" href="<?= gs_e(gs_page('index', 'book-demo')) ?>">Order GapMap</a>
            <a class="btn btn--outline btn--md" href="<?= gs_e(gs_page('index', 'book-demo')) ?>">Book a demo</a>
          </div>
        </div>
      </section>
    </main>

<?php require __DIR__ . '/includes/footer.php'; ?>
<?php require __DIR__ . '/includes/scripts.php'; ?>
  </body>
</html>
