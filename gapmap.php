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
        <div class="gm-hero__bg" aria-hidden="true"></div>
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
                src="assets/images/gapmap/hero-phone.png"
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
                We score every theme on how loudly customers ask for it and how crowded competitor
                ads already are. <b>High demand, low competition</b> wins.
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
          <h2 class="pd-h2">What your customers<br /><em>actually care about.</em></h2>
          <p class="gm-ask__pill">
            <span aria-hidden="true">⌕</span> Their pains and needs that nobody addresses.
          </p>
          <p class="pd-lede gm-ask__lede">
            AI analysed 11,469 comments, identifying 1,679 as genuine customer conversations rather
            than spam. Of these, 207 related to one of 20 key themes. Each theme is supported by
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
          <span>GoStellarAI</span><span>GoStellarAI</span><span>GoStellarAI</span>
          <span>GoStellarAI</span><span>GoStellarAI</span><span>GoStellarAI</span>
          <span>GoStellarAI</span><span>GoStellarAI</span>
        </div>
      </div>

      <!-- 03 What competitors run -->
      <section class="pd-section pd-section--paper gm-comp" id="competitors">
        <div class="container">
          <div class="gm-ask__meta">
            <span class="pd-eyebrow">03 · 50% · What competitors run</span>
            <span class="gm-ask__chip">Sample run · Lucky Days · iGaming</span>
          </div>
          <h2 class="pd-h2 gm-comp__title">What competitors<br /><em>pay to say.</em></h2>
          <p class="gm-comp__lede">
            You just read what customers ask for. Here’s the answer they get:
            <strong>free-play funnels and sports content,</strong> almost nothing in the customer’s own voice.
          </p>

          <div class="gm-comp__stats">
            <article><strong>451</strong><span>Casino ads,<br />2 May – 31 July</span></article>
            <article><strong>205</strong><span>Distinct creatives read</span></article>
            <article><strong>78</strong><span>Started in the last<br />30 days</span></article>
            <article><strong>194</strong><span>Still running when<br />last seen</span></article>
          </div>

          <h3 class="gm-comp__h">Every hook the category buys, by operator</h3>
          <p class="gm-comp__note">
            Ad counts on one scale: the stronger the green, the more ads behind it. Black is the
            category’s biggest single bet. Competitor names are anonymised in this demo.
          </p>

          <div class="gm-matrix" role="table" aria-label="Hook counts by operator">
            <div class="gm-matrix__row gm-matrix__row--head" role="row">
              <span role="columnheader">Hook</span>
              <span role="columnheader">Operator A</span>
              <span role="columnheader">Operator B</span>
              <span role="columnheader">Operator C</span>
              <span role="columnheader">Operator D</span>
              <span role="columnheader">Operator E</span>
              <span role="columnheader">Operator F</span>
              <span role="columnheader">Operator G</span>
              <span role="columnheader">All</span>
            </div>
            <?php
            $gm_hooks = [
                ['Free play', [18, null, 208, 2, null, null, 1], 229],
                ['Game-specific', [25, 68, 4, 41, 9, 31, null], 178],
                ['Brand authority', [64, 13, 2, 51, 1, 10, null], 141],
                ['Regional pride', [null, 10, null, 2, 12, 2, null], 26],
                ['Trust / safety', [null, null, 3, null, 1, null, null], 4],
                ['Everything else', [null, null, 1, 1, null, 4, null], 6],
            ];
            foreach ($gm_hooks as $row) :
                ?>
            <div class="gm-matrix__row" role="row">
              <span class="gm-matrix__hook" role="rowheader"><?= gs_e($row[0]) ?></span>
              <?php foreach ($row[1] as $count) :
                  $tone = 'is-empty';
                  if ($count !== null) {
                      if ($count >= 200) {
                          $tone = 'is-max';
                      } elseif ($count >= 41) {
                          $tone = 'is-hot';
                      } elseif ($count >= 25) {
                          $tone = 'is-mid';
                      } elseif ($count >= 18) {
                          $tone = 'is-soft';
                      } elseif ($count >= 9) {
                          $tone = 'is-low';
                      } else {
                          $tone = 'is-pale';
                      }
                  }
                  ?>
              <span class="gm-matrix__cell <?= $tone ?>" role="cell"><?= $count === null ? '–' : (int) $count ?></span>
              <?php endforeach; ?>
              <span class="gm-matrix__all" role="cell"><?= (int) $row[2] ?></span>
            </div>
            <?php endforeach; ?>
          </div>

          <h3 class="gm-comp__h">Proven winners: the five longest runs</h3>
          <p class="gm-comp__note">Days live. A run this long means the brand keeps paying because it works.</p>
          <ol class="gm-runs">
            <?php
            $gm_runs = [
                ['adtrace/swipe-01.png', 'Game-specific · brand experience', 538],
                ['adtrace/swipe-02.png', 'Brand authority · brand experience', 538],
                ['adtrace/swipe-03.png', 'Brand authority · brand experience', 495],
                ['adtrace/swipe-04.png', 'Brand authority · app download', 366],
                ['adtrace/swipe-05.png', 'Brand authority · brand experience', 366],
            ];
            foreach ($gm_runs as $i => $run) :
                $width = round(($run[2] / 538) * 100, 1);
                ?>
            <li class="gm-run">
              <span class="gm-run__rank">#<?= $i + 1 ?></span>
              <img src="assets/images/<?= gs_e($run[0]) ?>" alt="" width="48" height="68" />
              <strong>Operator A</strong>
              <span class="gm-run__meta"><?= gs_e($run[1]) ?></span>
              <span class="gm-run__bar" aria-hidden="true"><i style="--w: <?= $width ?>%"></i></span>
              <b><?= (int) $run[2] ?>d</b>
            </li>
            <?php endforeach; ?>
          </ol>

          <h3 class="gm-comp__h gm-comp__h--claims">Three claims the category has left on the table</h3>
          <div class="gm-insights">
            <article class="gm-insight gm-insight--white">
              <span class="gm-insight__tag">Unmet customer need</span>
              <span class="gm-insight__stat">48%</span>
              <h3>Fast withdrawals</h3>
              <p>
                Withdrawal speed accounts for 48% of identified player pain points. None of the
                analysed competitor ads address it.
              </p>
              <span class="gm-insight__foot">Demand: 9/10 · Saturation: 0.00</span>
            </article>
            <article class="gm-insight gm-insight--indigo">
              <span class="gm-insight__tag">Unmet customer need</span>
              <span class="gm-insight__stat">1 of 362</span>
              <h3>Trust &amp; transparency</h3>
              <p>
                Only one of 362 analysed creatives leads with trust, despite strong customer
                concerns about fraud and legitimacy.
              </p>
              <span class="gm-insight__foot">Demand: 9.43 · 22 mentions</span>
            </article>
            <article class="gm-insight gm-insight--dark">
              <span class="gm-insight__tag">Competitive gap</span>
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
                  <div class="gm-bar__track"><i style="--w: 29%"></i><b>11,469</b></div>
                </div>
                <div class="gm-bar">
                  <span>Genuine</span>
                  <div class="gm-bar__track"><i style="--w: 5%"></i><b>1,679</b></div>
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

              <span class="gm-dot gm-dot--go" style="--x: 4.1%; --y: 9.9%">1</span>
              <span class="gm-dot gm-dot--go" style="--x: 9.6%; --y: 9.9%">2</span>
              <span class="gm-dot gm-dot--go" style="--x: 4.1%; --y: 31.5%">3</span>
              <span class="gm-dot" style="--x: 8.9%; --y: 53%">4</span>
              <span class="gm-dot" style="--x: 3.9%; --y: 53%">5</span>
              <span class="gm-dot" style="--x: 19.1%; --y: 71.6%">6</span>
              <span class="gm-dot" style="--x: 3.9%; --y: 71.6%">7</span>
              <span class="gm-dot" style="--x: 29.2%; --y: 71.6%">8</span>
              <span class="gm-dot" style="--x: 8.9%; --y: 71.6%">9</span>
              <span class="gm-dot" style="--x: 24.1%; --y: 71.7%">10</span>
              <span class="gm-dot gm-dot--skip" style="--x: 68%; --y: 53.3%">11</span>
              <span class="gm-dot gm-dot--skip" style="--x: 91.5%; --y: 76.9%">12</span>
              <span class="gm-dot" style="--x: 8.9%; --y: 82.6%">13</span>
              <span class="gm-dot" style="--x: 3.9%; --y: 82.4%">14</span>
              <span class="gm-dot" style="--x: 14%; --y: 71.8%">15</span>
              <span class="gm-dot" style="--x: 14%; --y: 82.6%">16</span>
              <span class="gm-dot gm-dot--skip" style="--x: 96.7%; --y: 76.7%">17</span>
            </div>
            <div class="gm-plot__axis">
              <span>Competitor activity</span>
            </div>
          </div>

          <h3 class="gm-ledger__title">The ledger: every theme, one row each</h3>
          <div class="gm-ledger">
            <div class="gm-ledger__head">
              <span>#</span><span>Theme</span><span>In their words</span><span>Demand</span><span>Competition</span><span>Score</span>
            </div>
            <div class="gm-ledger__row gm-ledger__row--go"><b>1</b><strong>Trust / no scams</strong><span>“Manager: sorry sir, the deck malfunctioned.”</span><span>9.43</span><span>0.07</span><em>8.74</em></div>
            <div class="gm-ledger__row gm-ledger__row--go"><b>2</b><strong>Free-play ritual</strong><span>“Lemme get that gift.”</span><span>10.00</span><span>0.22</span><em>7.78</em></div>
            <div class="gm-ledger__row gm-ledger__row--go"><b>3</b><strong>Favourite game titles</strong><span>“I like the crown exclusive...”</span><span>7.80</span><span>0.01</span><em>7.74</em></div>
            <div class="gm-ledger__row"><b>4</b><span>Live table experience</span><span>“There are no bonuses on...”</span><span>5.71</span><span>0.05</span><em>5.43</em></div>
            <div class="gm-ledger__row"><b>5</b><span>Promo fulfilment</span><span>“How do I get the ...?”</span><span>4.98</span><span>0.02</span><em>4.90</em></div>
            <div class="gm-ledger__row gm-ledger__row--skip"><b>11</b><span>Fast withdrawals</span><span>“How do I get my money out?”</span><span>4.43</span><span>0.65</span><em>1.55</em></div>
          </div>
          <p class="gm-ledger__note">Fast withdrawals: customers ask, but competitors already crowd it (0.65), so it ranks 11th. Strong demand alone is not enough.</p>

          <div class="pd-strip gm-gap-strip">
            <h3>Find the gaps your competitors miss in your market.</h3>
            <div class="pd-strip__actions">
              <a class="btn btn--indigo btn--md pd-btn-chev" href="<?= gs_e(gs_page('index', 'book-demo')) ?>">Order GapMap</a>
              <a class="btn btn--outline btn--md" href="<?= gs_e(gs_page('index', 'book-demo')) ?>">Book a Demo</a>
            </div>
          </div>
        </div>
      </section>

      <section class="pd-section pd-section--paper gm-hooks" id="hooks">
        <div class="container">
          <div class="gm-ask__meta">
            <span class="pd-eyebrow">05 · What to run</span>
            <span class="gm-ask__chip">Sample run · Lucky Days · iGaming</span>
          </div>
          <h2 class="pd-h2"><em>Hooks</em> ready to brief.</h2>
          <p class="gm-hooks__lede"><span><svg viewBox="0 0 16 16" aria-hidden="true"><path d="M6.2 9.8 4.4 11.6a2.1 2.1 0 0 1-3-3L3.2 6.8a2.1 2.1 0 0 1 3 0" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round"/><path d="M9.8 6.2 11.6 4.4a2.1 2.1 0 0 1 3 3L12.8 9.2a2.1 2.1 0 0 1-3 0" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round"/><path d="M6.4 9.6 9.6 6.4" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round"/></svg>Every hook traced to a customer quote</span>, never to a competitor ad. We shortlist; you pick.</p>
          <div class="gm-hookstats">
            <article><strong>20</strong><span>Hooks developed</span></article>
            <article class="is-dark"><strong>11</strong><span>Hooks shortlisted for testing</span></article>
            <article class="is-lime"><strong>3</strong><span>Strategic creative opportunities</span></article>
          </div>
          <h3 class="gm-launch__title">Launch sequence</h3>
          <div class="gm-launch">
            <div>
              <p>Week 1–2</p>
              <ol>
                <li><b>01</b><span>“Skip the Search. Play Your Favourite.”</span></li>
                <li><b>02</b><span>“Live Tables, Your Pace, Your Stakes.”</span></li>
                <li><b>03</b><span>“No Fine-Print Games. Good Offers. Don’t Need Decoding.”</span></li>
                <li><b>04</b><span>“For Players Who Know Their Games.”</span></li>
              </ol>
            </div>
            <div>
              <p>Week 3–4</p>
              <ol>
                <li><b>01</b><span>“Smooth Play, However You Like It.”</span></li>
                <li><b>02</b><span>“Looks Sharp. Plays Smooth.”</span></li>
                <li><b>03</b><span>“Fast Withdrawals. Your Money, Without the Wait.”</span></li>
                <li><b>04</b><span>“Clear Terms Before You Commit.”</span></li>
              </ol>
            </div>
            <div class="is-now">
              <p>Ongoing rotation</p>
              <ol>
                <li><b>01</b><span>“From Sign-Up to Your Game, Keep It Moving.”</span></li>
                <li><b>02</b><span>“Everything Where You Expect It.”</span></li>
                <li><b>03</b><span>“Baccarat Night? You Know the Feeling.”</span></li>
              </ol>
            </div>
          </div>

          <h2 class="pd-h2 gm-angles__title">Creative angles to brief.</h2>
          <p class="pd-lede">A hook is one ad. An angle is a campaign. Hand one to a creative team and they can start.</p>
          <div class="gm-angles">
            <article>
              <p class="gm-angles__kicker">A01 · Priority 1</p>
              <span class="gm-angles__tag">Fast withdrawals. No drama.</span>
              <h3>Address customer frustration with slow payouts.</h3>
              <ul>
                <li>48% of identified player pain points relate to withdrawals.</li>
                <li>0 of 362 competitor ads lead with this message.</li>
                <li>Highest-scoring recommended hook: 9.00.</li>
              </ul>
              <p class="gm-angles__need">Customer need: fast payouts</p>
            </article>
            <article class="is-indigo">
              <p class="gm-angles__kicker">A02 · Priority 2</p>
              <span class="gm-angles__tag">Fast withdrawals, no drama</span>
              <h3>Address trust gaps with clear terms and licensed operations.</h3>
              <ul>
                <li>24% of identified player pain points relate to fraud or scam concerns.</li>
                <li>Only 1 of 362 analysed creatives leads with trust.</li>
                <li>Trust demand score: 9.43.</li>
              </ul>
              <p class="gm-angles__need">Customer need: trust &amp; transparency</p>
            </article>
            <article class="is-dark">
              <p class="gm-angles__kicker">A03 · Priority 3</p>
              <span class="gm-angles__tag">Casino-first positioning.</span>
              <h3>Address the market gap left by sportsbook-focused operators.</h3>
              <ul>
                <li>47% of competitor posts are sports-first.</li>
                <li>Casino-first demand score: 8/10.</li>
                <li>Competitive saturation score: 0.14.</li>
              </ul>
              <p class="gm-angles__need">1 lead · 5 mention · 362 ads read</p>
            </article>
          </div>
          <div class="pd-strip">
            <h3>Get hooks and angles traced to your customers.</h3>
            <div class="pd-strip__actions">
              <a class="btn btn--indigo btn--md pd-btn-chev" href="<?= gs_e(gs_page('index', 'book-demo')) ?>">Order GapMap</a>
              <a class="btn btn--outline btn--md" href="<?= gs_e(gs_page('index', 'book-demo')) ?>">Book a Demo</a>
            </div>
          </div>
        </div>
      </section>

      <section class="pd-section gm-made" id="created-ads">
        <div class="container">
          <div class="gm-made__head">
            <div>
              <div class="gm-ask__meta">
                <span class="pd-eyebrow">05 · What to run</span>
                <span class="gm-ask__chip">Sample run · Lucky Days · iGaming</span>
              </div>
              <h2 class="pd-h2">The ads we created<br /><em>from this map.</em></h2>
            </div>
            <p>Each ad is tagged with the angle or GO ZONE theme it answers. <strong>Hundreds of variations</strong> came out of these concepts: video, static and social.</p>
          </div>
          <div class="gm-made__grid">
            <img src="assets/images/gapmap/video-slots.png" alt="Lucky Days video ad: Slots" width="224" height="384" />
            <img src="assets/images/gapmap/video-roulette.png" alt="Lucky Days video ad: Roulette" width="224" height="384" />
            <img src="assets/images/gapmap/video-blackjack.png" alt="Lucky Days video ad: Blackjack" width="224" height="384" />
            <img src="assets/images/gapmap/video-snails.png" alt="Lucky Days video ad: Snails" width="224" height="384" />
            <img src="assets/images/gapmap/video-waiting.png" alt="Lucky Days video ad: Waiting" width="224" height="384" />
            <img src="assets/images/gapmap/static-candy.png" alt="Lucky Days static ad: Candy or Thunder?" width="224" height="388" />
            <img src="assets/images/gapmap/static-shuffle.png" alt="Lucky Days static ad: Shuffle Up and Deal" width="224" height="388" />
            <img src="assets/images/gapmap/static-ace.png" alt="Lucky Days static ad: Play Your Ace" width="224" height="388" />
            <img src="assets/images/gapmap/static-slot-feeling.png" alt="Lucky Days static ad: That Slot Feeling" width="224" height="388" />
            <img src="assets/images/gapmap/static-hear.png" alt="Lucky Days static ad: Hear the Shuffle" width="224" height="388" />
          </div>
          <a class="btn btn--indigo btn--md pd-btn-chev" href="<?= gs_e(gs_page('creative-gallery')) ?>">Order creatives like these</a>
        </div>
      </section>

      <section class="gm-price" id="pricing">
        <div class="container gm-price__grid">
          <div>
            <p class="gm-price__eyebrow">From insight to ads · AI production</p>
            <h2>Don’t debate the<br />hooks. <em>Test them.</em></h2>
            <p>Every hook traces to a quote, an ad or a scored opportunity. The next step is a live test, not another slide: order GapMap, see it on a live demo first, or go straight to creatives: you pick the hooks, we create the video, static and social ads, ready for your team to launch.</p>
            <div class="gm-price__actions">
              <a class="btn btn--indigo btn--md pd-btn-chev" href="<?= gs_e(gs_page('index', 'book-demo')) ?>">Order creatives</a>
              <a class="btn btn--outline btn--md" href="<?= gs_e(gs_page('index', 'book-demo')) ?>">Book a Demo</a>
            </div>
          </div>
          <aside class="gm-price__card">
            <div class="gm-price__top">
              <strong>$3,500</strong>
              <span>GapMap</span>
            </div>
            <p class="gm-price__meta">One-off · USD</p>
            <ul>
              <li><b>Customer comments collected</b><span>Real customer needs</span></li>
              <li><b>Competitor ads analysed</b><span>Creative trends &amp; market gaps</span></li>
              <li><b>Creative hooks &amp; angles</b><span>Data-backed recommendations</span></li>
              <li><b>Intelligence report</b><span>Prioritised creative testing plan</span></li>
            </ul>
            <a class="btn btn--lime btn--md pd-btn-chev" href="<?= gs_e(gs_page('index', 'book-demo')) ?>">Explore The Gap Map</a>
          </aside>
        </div>
      </section>
    </main>

<?php require __DIR__ . '/includes/footer.php'; ?>
<?php require __DIR__ . '/includes/scripts.php'; ?>
  </body>
</html>
