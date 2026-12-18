<?php
$page_key = 'home';
$page_title = 'GoStellar AI';
$page_description = 'GoStellar AI turns customer conversations and competitor ads into validated insights, hooks, and creative angles.';
$page_styles = ['home.css'];
require __DIR__ . '/includes/head.php';
?>
  <body class="page-home">
<?php require __DIR__ . '/includes/header.php'; ?>

<main>
      <section class="hero">
        <div class="container hero__grid">
          <div class="hero__copy">
            <p class="hero__eyebrow">AI ANALYTICS · AI PRODUCTION · PROPRIETARY AI TECH</p>
            <h1 class="hero__title">
              <span>STOP GUESSING WHAT YOUR ADS SHOULD SAY.</span>
              <span class="hero__title-accent">YOUR CUSTOMERS ALREADY TOLD YOU.</span>
            </h1>
            <p class="hero__subtitle">
              GoStellar AI turns real customer conversations and competitor ads into validated
              insights, ready-to-use <em>hooks and creative angles, in days.</em>
            </p>
            <div class="hero__cta">
              <a class="btn btn--purple btn--md" href="<?= gs_e(gs_page('gapmap')) ?>">Discover Customer Wants</a>
              <a class="btn btn--lime btn--md" href="<?= gs_e(gs_page('adtrace')) ?>">See What Ads Work</a>
            </div>
          </div>

          <div class="hero__visual" aria-hidden="true">
            <div class="hero__phones">
              <!-- paint back→front: tiger, slots, cat -->
              <img
                class="hero-phone hero-phone--tiger"
                src="assets/images/hero/phone-back-tiger.png?v=33"
                alt=""
                width="148"
                height="266"
              />
              <img
                class="hero-phone hero-phone--slots"
                src="assets/images/hero/phone-back-slots.png?v=33"
                alt=""
                width="172"
                height="310"
              />
              <img
                class="hero-phone hero-phone--cat"
                src="assets/images/hero/phone-front-cat.png?v=33"
                alt=""
                width="228"
                height="390"
                fetchpriority="high"
              />
            </div>
          </div>
        </div>
        <p class="hero__caption">ADS WE MADE · EACH BUILT ON ONE CUSTOMER THEME</p>
      </section>

      <section class="stats" aria-label="Key results">
        <div class="container stats__inner">
          <div class="stats__grid">
            <div class="stats__item">
              <strong>+30%</strong>
              <span>Higher click-through rate</span>
            </div>
            <div class="stats__item">
              <strong>50%</strong>
              <span>Lower production costs</span>
            </div>
            <div class="stats__item">
              <strong>2.5x</strong>
              <span>Faster ad delivery</span>
            </div>
          </div>
          <a class="stats__case" href="<?= gs_e(gs_page('lucky-days')) ?>">Lucky Days case study <span class="gs-chev" data-icon="icon-chevron-right" data-icon-size="12" aria-hidden="true"></span></a>
        </div>
      </section>

      <section class="how" id="how-it-works">
        <div class="container">
          <p class="how__kicker">01 · HOW IT WORKS</p>
          <h2 class="how__title">
            <span class="how__title-line">CUSTOMER SIGNALS IN.</span>
            <span class="how__title-line how__title-line--accent">WINNING ADS OUT.</span>
          </h2>
          <p class="how__lead">
            AI reads both sides of your market with equal weight. The opportunity shows up where
            they meet.
          </p>

          <div class="how__cards">
            <article class="how__card how__card--light">
              <h3>CUSTOMER INSIGHTS</h3>
              <p class="how__desc">What customers need, fear and want, in their own words.</p>
              <div class="how__block">
                <p class="how__label">
                  <span class="how__label-icon" data-icon="icon-sparkle" data-icon-size="16" aria-hidden="true"></span>
                  AI Reads
                </p>
                <ul class="how__pills">
                  <li>
                    <span data-icon="brand-youtube" data-icon-size="20" aria-hidden="true"></span>
                    Youtube
                  </li>
                  <li>
                    <span data-icon="brand-google" data-icon-size="20" aria-hidden="true"></span>
                    Google
                  </li>
                  <li>
                    <span data-icon="brand-reddit" data-icon-size="20" aria-hidden="true"></span>
                    Reddit threads
                  </li>
                  <li>
                    <span data-icon="brand-social" data-icon-size="20" aria-hidden="true"></span>
                    Social comments
                  </li>
                  <li>
                    <span data-icon="brand-amazon" data-icon-size="20" aria-hidden="true"></span>
                    Amazon reviews
                  </li>
                </ul>
              </div>
              <div class="how__block">
                <p class="how__label how__label--chart">
                  <span class="how__label-icon" data-icon="icon-chart" data-icon-size="16" aria-hidden="true"></span>
                  AI Analyses
                </p>
                <ul class="how__pills how__pills--checks">
                  <li><span class="chk" data-icon="icon-check-lime" data-icon-size="14" aria-hidden="true"></span>Pain points</li>
                  <li><span class="chk" data-icon="icon-check-lime" data-icon-size="14" aria-hidden="true"></span>Desires</li>
                  <li><span class="chk" data-icon="icon-check-lime" data-icon-size="14" aria-hidden="true"></span>Objections</li>
                  <li><span class="chk" data-icon="icon-check-lime" data-icon-size="14" aria-hidden="true"></span>Emotional drivers</li>
                  <li><span class="chk" data-icon="icon-check-lime" data-icon-size="14" aria-hidden="true"></span>Buying triggers</li>
                </ul>
              </div>
            </article>

            <article class="how__card how__card--lime">
              <h3>WHAT CUSTOMERS WANT. WHAT COMPETITORS MISS</h3>
              <div class="how__chart">
                <span class="how__axis-y">CUSTOMER INTEREST</span>
                <div class="how__plot">
                  <div class="how__matrix" aria-hidden="true">
                    <div class="how__cell how__cell--hot">
                      <span class="how__cell-icon" data-icon="matrix-opportunity" data-icon-size="24"></span>
                      <span>OPPORTUNITY</span>
                    </div>
                    <div class="how__cell">
                      <span class="how__cell-icon" data-icon="matrix-crowded" data-icon-size="24"></span>
                      <span>CROWDED</span>
                    </div>
                    <div class="how__cell">
                      <span class="how__cell-icon" data-icon="matrix-niche" data-icon-size="24"></span>
                      <span>NICHE</span>
                    </div>
                    <div class="how__cell">
                      <span class="how__cell-icon" data-icon="matrix-ignore" data-icon-size="24"></span>
                      <span>IGNORE</span>
                    </div>
                  </div>
                </div>
                <span class="how__axis-x">COMPETITOR COVERAGE</span>
              </div>
            </article>

            <article class="how__card how__card--dark">
              <h3>COMPETITOR INSIGHTS</h3>
              <p class="how__desc">What competitors say, which formats they use and where they're over-used.</p>
              <div class="how__block">
                <p class="how__label">
                  <span class="how__label-icon" data-icon="icon-sparkle" data-icon-size="16" aria-hidden="true"></span>
                  AI Reads
                </p>
                <div class="how__terminal">
                  <span>COMPETITOR ADS:</span>
                  <span>VISUAL, AUDIO, ON-SCREEN TEXT</span>
                </div>
              </div>
              <div class="how__block">
                <p class="how__label how__label--chart">
                  <span class="how__label-icon" data-icon="icon-chart" data-icon-size="16" aria-hidden="true"></span>
                  AI Analyses
                </p>
                <ul class="how__pills how__pills--checks">
                  <li><span class="chk" data-icon="icon-check-lime" data-icon-size="14" aria-hidden="true"></span>Messaging themes</li>
                  <li><span class="chk" data-icon="icon-check-lime" data-icon-size="14" aria-hidden="true"></span>Hooks &amp; CTAs</li>
                  <li><span class="chk" data-icon="icon-check-lime" data-icon-size="14" aria-hidden="true"></span>Formats used</li>
                  <li><span class="chk" data-icon="icon-check-lime" data-icon-size="14" aria-hidden="true"></span>What works best</li>
                </ul>
              </div>
            </article>
          </div>

          <div class="bridge__banner">
            <h2 class="bridge__title">
              UNCOVER THE GAP. <em>BUILD THE</em><br />
              <em>HOOK.</em> TEST THE OPPORTUNITY.
            </h2>
            <a class="btn btn--purple btn--md" href="<?= gs_e(gs_page('gapmap')) ?>">Find Customer Pain Points</a>
          </div>
        </div>
      </section>

      <section class="bridge" aria-label="Product bridge">
        <div class="container">
          <div class="bridge__cards">
            <article class="bridge-card">
              <header class="bridge-card__head">DEMAND INTELLIGENCE</header>
              <div class="bridge-card__body">
                <h3><span class="bridge-card__a">GAP</span> MAP</h3>
                <p class="bridge-card__lead">
                  Find What the Market Wants — and Competitors Overlook.
                </p>
                <p class="bridge-card__text">
                  Uncover unmet customer needs, messaging gaps, and differentiated positioning
                  opportunities.
                </p>
                <a class="btn btn--lime btn--sm" href="<?= gs_e(gs_page('gapmap')) ?>"
                  >Discover Customer Wants <span aria-hidden="true">›</span></a
                >
              </div>
            </article>

            <article class="bridge-card">
              <header class="bridge-card__head">COMPETITIVE INTELLIGENCE</header>
              <div class="bridge-card__body">
                <h3>AD<span class="bridge-card__a">TRACE</span></h3>
                <p class="bridge-card__lead">
                  See What Competitors Run — and What They Keep Running.
                </p>
                <p class="bridge-card__text">
                  Analyze advertising patterns, creative hooks, campaign longevity, and emerging
                  competitive approaches.
                </p>
                <a class="btn btn--lime btn--sm" href="<?= gs_e(gs_page('adtrace')) ?>"
                  >See What Ads Work <span aria-hidden="true">›</span></a
                >
              </div>
            </article>
          </div>

          <div class="arch" id="deliverables">
            <p class="arch__kicker">STRATEGIC ARCHITECTURE</p>
            <h2 class="arch__title">
              <span>DELIVERABLES</span>
              <span class="arch__title-accent">BREAKDOWN.</span>
            </h2>
            <p class="arch__lead">
              A clear breakdown of every insight, finding, and opportunity uncovered by the analysis.
            </p>

            <div class="arch__pillars" role="list">
              <div class="arch__pillar arch__pillar--purple" role="listitem">
                <strong>CUSTOMER DEMAND</strong>
                <span>What people actually want</span>
              </div>
              <div class="arch__pillar arch__pillar--dark" role="listitem">
                <strong>COMPETITOR SIGNALS</strong>
                <span>What brands are already saying</span>
              </div>
              <div class="arch__pillar arch__pillar--lime" role="listitem">
                <strong>CREATIVE ROADMAP</strong>
                <span>Where and how to compete</span>
              </div>
            </div>

            <div class="arch-table" role="table" aria-label="Deliverables breakdown">
              <div class="arch-table__head" role="row">
                <span role="columnheader">DELIVERABLE</span>
                <span role="columnheader">WHAT'S INSIDE</span>
                <span role="columnheader">WHY IT MATTERS</span>
              </div>

              <div class="arch-table__row" role="row">
                <div class="arch-table__deliv" role="cell">
                  <span class="arch-table__num">01</span>
                  <span class="arch-table__name">Validated Customer Insights</span>
                </div>
                <p class="arch-table__inside" role="cell">
                  Top pains, desires, objections and buying triggers, ranked by frequency, each
                  backed by <strong>real customer quotes</strong>.
                </p>
                <p class="arch-table__why" role="cell">
                  You build on what customers say, not on internal opinions
                </p>
              </div>

              <div class="arch-table__row" role="row">
                <div class="arch-table__deliv" role="cell">
                  <span class="arch-table__num">02</span>
                  <span class="arch-table__name">Competitor Creative Analysis</span>
                </div>
                <p class="arch-table__inside" role="cell">
                  The angles, formats and offers competitors run, what they keep repeating (a sign it
                  works), and what nobody covers.
                </p>
                <p class="arch-table__why" role="cell">
                  You see where the market is crowded and where there's space
                </p>
              </div>

              <div class="arch-table__row" role="row">
                <div class="arch-table__deliv" role="cell">
                  <span class="arch-table__num">03</span>
                  <span class="arch-table__name">Hook Bank &amp; Creative Angles</span>
                </div>
                <p class="arch-table__inside" role="cell">
                  [20+] hooks in customers' own language, grouped by angle: pain, desire, objection,
                  social proof, curiosity.
                </p>
                <p class="arch-table__why" role="cell">
                  Your team gets weeks of testable openers, not a blank page
                </p>
              </div>

              <div class="arch-table__row" role="row">
                <div class="arch-table__deliv" role="cell">
                  <span class="arch-table__num">04</span>
                  <span class="arch-table__name">Ad Recommendations</span>
                </div>
                <p class="arch-table__inside" role="cell">
                  What's proven to work in your category, what to adopt, what to avoid, and what to
                  test first.
                </p>
                <p class="arch-table__why" role="cell">
                  You skip the expensive trial-and-error and start with what's likely to win
                </p>
              </div>

              <div class="arch-table__row" role="row">
                <div class="arch-table__deliv" role="cell">
                  <span class="arch-table__num">05</span>
                  <span class="arch-table__name">Positioning Angle</span>
                </div>
                <p class="arch-table__inside" role="cell">
                  What customers want most − what competitors already say =
                  <strong>your space to own</strong>.
                </p>
                <p class="arch-table__why" role="cell">
                  Stop competing on the same message. Own the gap.
                </p>
              </div>
            </div>

            <p class="arch__note">Every recommendation comes with the evidence behind it.</p>
          </div>
        </div>
      </section>

      <section class="case-spot" aria-label="Lucky Days case study highlight">
        <div class="container case-spot__grid">
          <div class="case-spot__visual">
            <img
              class="case-spot__art"
              src="assets/images/figma/case-spot-visual.png"
              alt="Lucky Days ad on phone with Ad Impressions card"
              width="540"
              height="683"
            />
          </div>
          <div class="case-spot__copy">
            <p class="case-spot__kicker"><span>02 ·</span> Lucky Days sample</p>
            <h2 class="case-spot__title">
              How Lucky Days<br />found <em>new growth.</em>
            </h2>
            <p>
              <strong>Figures are examples from one of our client projects:</strong>
              We analysed 11,000+ customer comments and 500+ competitor ads, found the
              high-opportunity themes and delivered a new set of ads.
            </p>
            <div class="case-spot__stats">
              <div><strong>+30%</strong><span>Higher click-through rate</span></div>
              <div><strong>50%</strong><span>Lower production costs</span></div>
              <div><strong class="is-dark">2.5x</strong><span>Faster ad delivery</span></div>
            </div>
            <h2 class="case-spot__label">Lucky days study</h2>
            <blockquote class="case-spot__quote">
              “GoStellarAI gave us clear, customer-backed insights we hadn’t seen before, and
              delivered high-performing ads in record time.”
            </blockquote>
            <p class="case-spot__attr">Marketing team · Lucky Days</p>
            <a class="btn btn--purple case-spot__cta" href="<?= gs_e(gs_page('lucky-days')) ?>"
              >Read the Full Case Study <span aria-hidden="true">›</span></a
            >
          </div>
        </div>
        <div class="marquee" aria-hidden="true">
          <div class="marquee__track">
            <span>GoStellarAI</span><span>GoStellarAI</span><span>GoStellarAI</span
            ><span>GoStellarAI</span><span>GoStellarAI</span><span>GoStellarAI</span
            ><span>GoStellarAI</span><span>GoStellarAI</span>
          </div>
        </div>
      </section>

      <section class="gap" id="gapmap">
        <div class="container">
          <p class="solutions-kicker">03 · INSIDE THE SOLUTIONS · IGAMING SAMPLE RUNS</p>
          <h2 class="solutions-banner">
            SEE THE OPPORTUNITIES.
            <span class="solutions-banner__accent">SEE WHAT WORKS.</span>
          </h2>
          <div class="sec-head">
            <div class="sec-head__main">
              <h2 class="sec-title">
                <span class="sec-title__a">THE GAP</span><span class="sec-title__b">MAP.</span>
                <small class="sec-title__tag">WHAT CUSTOMERS WANT</small>
              </h2>
              <p class="sec-sub">See what customers are asking for and competitors are missing.</p>
              <p class="sec-body">
                <strong>Figures are examples from one of our client projects:</strong>
                11,469 comments read against 584 competitor ads from 7 competitors. Every theme
                scored, then turned into hooks.
              </p>
            </div>
            <a class="btn btn--purple btn--md sec-head__cta" href="<?= gs_e(gs_page('gapmap')) ?>"
              >Explore The Gap Map <span aria-hidden="true">›</span></a
            >
          </div>

          <div class="gap__grid">
            <div class="gap__themes">
              <article class="theme">
                <h3 class="theme__title">NO CATCH.<br />READ IT IN ONE LINE.</h3>
                <p class="theme__quote">“Is this actually legit, or is there a catch?”</p>
                <div class="theme__score">
                  <span class="theme__bar" style="--w: 87%"><i></i></span>
                  <strong>8.74</strong>
                </div>
              </article>
              <article class="theme">
                <h3 class="theme__title">TRY IT FIRST.<br />DECIDE LATER.</h3>
                <p class="theme__quote">“Is there a free trial so I can test it first?”</p>
                <div class="theme__score">
                  <span class="theme__bar" style="--w: 78%"><i></i></span>
                  <strong>7.78</strong>
                </div>
              </article>
              <article class="theme">
                <h3 class="theme__title">SKIP THE SEARCH.<br />GET YOUR FAVOURITE.</h3>
                <p class="theme__quote">“I just want my usual one.”</p>
                <div class="theme__score">
                  <span class="theme__bar" style="--w: 77%"><i></i></span>
                  <strong>7.74</strong>
                </div>
              </article>
            </div>

            <div class="omap" role="img" aria-label="Opportunity map: customer demand versus competitor saturation across 20 themes">
              <div class="omap__top">
                <h3>OPPORTUNITY MAP</h3>
                <span>20 THEMES · IGAMING</span>
              </div>
              <div class="omap__plot">
                <span class="omap__y">CUSTOMER DEMAND</span>
                <span class="omap__x">COMPETITOR SATURATION</span>
                <div class="omap__area">
                  <div class="omap__zone"></div>
                  <span class="dot dot--hot" style="left: 11%; top: 17%">1</span>
                  <span class="dot dot--hot" style="left: 36%; top: 30%">2</span>
                  <span class="dot dot--hot" style="left: 3%; top: 33%">3</span>

                  <span class="dot dot--b dot--purple" style="left: 23%; top: 53%; --s: 14px"></span>
                  <span class="dot dot--b dot--purple" style="left: 3%; top: 63%; --s: 8px"></span>
                  <span class="dot dot--b" style="left: 79%; top: 49%; --s: 14px"></span>
                  <span class="dot dot--b" style="left: 95%; top: 54%; --s: 12px"></span>
                  <span class="dot dot--b" style="left: 56%; top: 62%; --s: 20px"></span>
                  <span class="dot dot--b" style="left: 31%; top: 72%; --s: 22px"></span>
                  <span class="dot dot--b" style="left: 8%; top: 84%; --s: 12px"></span>
                  <span class="dot dot--b" style="left: 73%; top: 82%; --s: 26px"></span>
                  <span class="dot dot--b" style="left: 93%; top: 77%; --s: 14px"></span>
                  <span class="dot dot--b" style="left: 51%; top: 93%; --s: 8px"></span>

                  <div class="omap__card">
                    <p>Trust, no hidden catches</p>
                    <dl>
                      <div><dt>Demand</dt><dd>9.43</dd></div>
                      <div><dt>Saturation</dt><dd>0.07</dd></div>
                      <div class="omap__gap"><dt>Gap score</dt><dd>8.74</dd></div>
                    </dl>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div class="why">
            <p class="why__kicker">WHY IT MATTERS</p>
            <p class="why__title">Ads must match how people describe their needs, in their own words.</p>
            <p class="why__body">
              The biggest openings sit in
              <mark>🔑 problem-led questions, comparisons and product education.</mark>
            </p>
          </div>
        </div>
      </section>

      <section class="trace" id="adtrace">
        <div class="container">
          <div class="sec-head">
            <div class="sec-head__main">
              <h2 class="sec-title">
                <span class="sec-title__b">AD</span><span class="sec-title__a">TRACE.</span>
                <small class="sec-title__tag">CREATIVE ANATOMY</small>
              </h2>
              <p class="sec-sub">See what's working for your competitors.</p>
              <p class="sec-body">
                <strong>Figures are examples from one of our client projects:</strong>
                500+ creatives read from five competitors' casino ads on Meta. What they're made of,
                and what keeps running.
              </p>
            </div>
            <a class="btn btn--purple btn--md sec-head__cta" href="<?= gs_e(gs_page('adtrace')) ?>"
              >Explore AdTrace <span aria-hidden="true">›</span></a
            >
          </div>

          <div class="reels">
<figure class="reel-card">
              <div class="reel reel--captured">
                <img src="assets/images/figma/07_img_2247_fe02_e7630bf0971e98e1f0bf6c6c60e6fd67.png" alt="Competitor video ad: Spirit of Mustang slot from Play Alberta" width="174" height="302" loading="lazy" />
              </div>
              <figcaption>
                <div class="reel-card__top">
                  <p class="reel-card__quote">“Big wins, bigger vibes”</p>
                  <span class="reel-card__active">ACTIVE</span>
                </div>
                <span class="reel-card__meta">Video · 0:28 · <span>23 days running</span></span>
                <span class="reel-card__hook">HOOK · CREATOR TO CAMERA</span>
              </figcaption>
            </figure>
            <figure class="reel-card">
              <div class="reel reel--captured">
                <img src="assets/images/figma/08_img_bc48_965f_597faba9b672a105b8474ee44e0b11df.png" alt="Competitor video ad: PlayOJO Big Bass Vegas Double Down Deluxe" width="200" height="355" loading="lazy" />
              </div>
              <figcaption>
                <div class="reel-card__top">
                  <p class="reel-card__quote">“Your lucky day?”</p>
                  <span class="reel-card__active">ACTIVE</span>
                </div>
                <span class="reel-card__meta">Video · 0:31 · <span>12 days running</span></span>
                <span class="reel-card__hook">HOOK · CURIOSITY QUESTION</span>
              </figcaption>
            </figure>
            <figure class="reel-card">
              <div class="reel reel--captured">
                <img src="assets/images/figma/09_img_23ec_a7ac_5de7ab0f24a9a4d39f959db8f00596af.png" alt="Competitor video ad: jester character holding a fireball" width="208" height="356" loading="lazy" />
              </div>
              <figcaption>
                <div class="reel-card__top">
                  <p class="reel-card__quote">“Spin, win, repeat”</p>
                  <span class="reel-card__active">ACTIVE</span>
                </div>
                <span class="reel-card__meta">Video · 0:20 · <span>8 days running</span></span>
                <span class="reel-card__hook">HOOK · GAME ON SCREEN</span>
              </figcaption>
            </figure>
            <figure class="reel-card">
              <div class="reel reel--captured">
                <img src="assets/images/figma/10_img_21f6_eb3c_08c1128b28d11c7630cd7eaf48f138fb.png" alt="Competitor video ad: PlayOJO creator saying Hold up" width="203" height="358" loading="lazy" />
              </div>
              <figcaption>
                <div class="reel-card__top">
                  <p class="reel-card__quote">“Play anywhere”</p>
                  <span class="reel-card__active">ACTIVE</span>
                </div>
                <span class="reel-card__meta">Video · 0:29 · <span>19 days running</span></span>
                <span class="reel-card__hook">HOOK · LIFESTYLE SETTING</span>
              </figcaption>
            </figure>
          </div>

          <div class="anatomy" aria-label="Opening hook analysis">
            <div class="anatomy__head" role="row">
              <span>OPENING HOOK</span>
              <span>CREATIVES</span>
              <span>MEDIAN DAYS</span>
              <span>OUTLASTS ITS BRAND</span>
              <span>OUR READ</span>
            </div>
            <div class="anatomy__row" role="row">
              <span class="anatomy__hook">Problem, then the fix</span>
              <span>6</span>
              <span>80</span>
              <span class="anatomy__pct">67%</span>
              <span class="anatomy__cell"><span class="anatomy__badge anatomy__badge--lead">A LEAD · TEST IT</span></span>
            </div>
            <div class="anatomy__row" role="row">
              <span class="anatomy__hook">Everyday-life creator video</span>
              <span>36</span>
              <span>42</span>
              <span class="anatomy__pct">49%</span>
              <span class="anatomy__cell"><span class="anatomy__badge anatomy__badge--strong">STRONG · USE</span></span>
            </div>
            <div class="anatomy__row" role="row">
              <span class="anatomy__hook">Game on screen · the most used</span>
              <span>43</span>
              <span>21</span>
              <span class="anatomy__pct">30%</span>
              <span class="anatomy__cell"><span class="anatomy__badge anatomy__badge--skip">SKIP AS LEAD</span></span>
            </div>
            <p class="anatomy__note">
              Run time signals an advertiser's confidence, not proven results. “Outlasts its brand” =
              runs longer than that brand's usual ad. Sample data from client runs, shown for
              illustration. Your run reads your own category.
            </p>
          </div>

          <div class="bridge__cards bridge__cards--after-trace">
            <article class="bridge-card">
              <header class="bridge-card__head">DEMAND INTELLIGENCE</header>
              <div class="bridge-card__body">
                <h3><span class="bridge-card__a">GAP</span> MAP</h3>
                <p class="bridge-card__lead">
                  Find What the Market Wants — and Competitors Overlook.
                </p>
                <p class="bridge-card__text">
                  Uncover unmet customer needs, messaging gaps, and differentiated positioning
                  opportunities.
                </p>
                <a class="btn btn--lime btn--sm" href="<?= gs_e(gs_page('gapmap')) ?>"
                  >Discover Customer Wants <span class="gs-chev" data-icon="icon-chevron-right" data-icon-size="12" aria-hidden="true"></span></a
                >
              </div>
            </article>
            <article class="bridge-card">
              <header class="bridge-card__head">COMPETITIVE INTELLIGENCE</header>
              <div class="bridge-card__body">
                <h3>AD<span class="bridge-card__a">TRACE</span></h3>
                <p class="bridge-card__lead">
                  See What Competitors Run — and What They Keep Running.
                </p>
                <p class="bridge-card__text">
                  Analyze advertising patterns, creative hooks, campaign longevity, and emerging
                  competitive approaches.
                </p>
                <a class="btn btn--lime btn--sm" href="<?= gs_e(gs_page('adtrace')) ?>"
                  >See What Ads Work <span class="gs-chev" data-icon="icon-chevron-right" data-icon-size="12" aria-hidden="true"></span></a
                >
              </div>
            </article>
          </div>
        </div>
      </section>


      <section class="ai-prod" id="ai-production" aria-label="AI Productions">
        <div class="container">
          <div class="ai-prod__intro">
            <div>
              <p class="ai-prod__kicker">04 · AI PRODUCTIONS</p>
              <h2 class="ai-prod__title">
                INSIGHTS DON'T<br />
                CREATE ADS. <span>WE DO.</span>
              </h2>
              <p class="ai-prod__lead">
                Most tools stop at a dashboard. We build video and static ads on<br />
                the winning angles, ready to launch, and brief the next round before fatigue sets in.
              </p>
            </div>
            <a class="btn btn--purple btn--md" href="<?= gs_e(gs_page('creative-gallery')) ?>"
              >See Sample Ads <span class="gs-chev" data-icon="icon-chevron-right" data-icon-size="12" aria-hidden="true"></span></a
            >
          </div>

          <h3 class="ai-prod__subhead">Video Samples</h3>
          <div class="ai-prod__grid">
            <article class="ai-card">
              <div class="ai-card__media">
                <img src="assets/images/figma/ai-video-1.png" alt="Video sample: pattern interrupt" loading="lazy" />
              </div>
              <div class="ai-card__meta">
                <span>Pattern interrupt</span>
                <span class="ai-card__ratios"><i>9:16</i><i>1:1</i><b>16:9</b></span>
              </div>
            </article>
            <article class="ai-card">
              <div class="ai-card__media">
                <img src="assets/images/figma/ai-video-2.png" alt="Video sample: local setting" loading="lazy" />
              </div>
              <div class="ai-card__meta">
                <span>Local setting</span>
                <span class="ai-card__ratios"><i>9:16</i><i>1:1</i><b>16:9</b></span>
              </div>
            </article>
            <article class="ai-card">
              <div class="ai-card__media">
                <img src="assets/images/figma/ai-video-3.png" alt="Video sample: character-led hook" loading="lazy" />
              </div>
              <div class="ai-card__meta">
                <span>Character-led hook</span>
                <span class="ai-card__ratios"><i>9:16</i><i>1:1</i><b>16:9</b></span>
              </div>
            </article>
          </div>

          <h3 class="ai-prod__subhead">Banners</h3>
          <div class="ai-prod__grid">
            <article class="ai-card">
              <div class="ai-card__media ai-card__media--banner">
                <img src="assets/images/figma/ai-banner-1.png" alt="Static banner: Play. Score. Cash Out." loading="lazy" />
              </div>
              <div class="ai-card__meta">
                <span>Static · Creator-led</span>
                <span class="ai-card__ratios"><b>16:9</b></span>
              </div>
            </article>
            <article class="ai-card">
              <div class="ai-card__media ai-card__media--banner">
                <img src="assets/images/figma/ai-banner-2.png" alt="Static banner: LuckyDays.ca fast payouts" loading="lazy" />
              </div>
              <div class="ai-card__meta">
                <span>Static · Benefit-first</span>
                <span class="ai-card__ratios"><b>16:9</b></span>
              </div>
            </article>
            <article class="ai-card">
              <div class="ai-card__media ai-card__media--banner">
                <img src="assets/images/figma/ai-banner-3.png" alt="Static banner: Cash Out Fast No Runaround" loading="lazy" />
              </div>
              <div class="ai-card__meta">
                <span>Static · Character hook</span>
                <span class="ai-card__ratios"><b>16:9</b></span>
              </div>
            </article>
          </div>
        </div>
      </section>

      <section class="prod-benefits" aria-label="Production benefits">
        <div class="container prod-benefits__grid">
          <div>
            <strong>BUILT ON EVIDENCE</strong>
            <p>Every ad traces back to a customer theme.</p>
          </div>
          <div>
            <strong>VIDEO AND STATIC</strong>
            <p>Formats your competitors under-use.</p>
          </div>
          <div>
            <strong>ALWAYS A NEXT ROUND</strong>
            <p>New angles briefed before the old ones tire.</p>
          </div>
        </div>
      </section>

<section class="pricing" id="pricing">
        <div class="container">
          <p class="how__kicker"><span class="how__kicker-num">05</span> · PROPRIETARY SOLUTIONS &amp; PRICING</p>
          <h2 class="how__title">
            <span class="how__title-line">START WITH THE EVIDENCE.</span>
            <span class="how__title-line how__title-line--accent">SCALE WITH THE ADS.</span>
          </h2>
          <p class="how__lead">Both solutions end in a brief. We turn that brief into ads.</p>

          <div class="pricing__grid">
            <article class="sol sol--dark">
              <span class="sol__tag sol__tag--purple">FIND OPPORTUNITIES</span>
              <h3 class="sol__title">THE <em>GAP</em> MAP</h3>
              <p class="sol__for">FOR: “WE DON'T KNOW WHAT OUR<br />CUSTOMERS WANT.”</p>
              <p class="sol__text">
                Customers and competitors on one<br />
                map. Every theme scored, with<br />
                hooks and angles ready to brief.
              </p>
              <div class="sol__price"><strong>$3,500</strong><span>one-off</span></div>
              <a class="btn btn--purple btn--sm" href="<?= gs_e(gs_page('gapmap')) ?>"
                >Explore The Gap Map <span class="gs-chev" data-icon="icon-chevron-right" data-icon-size="12" aria-hidden="true"></span></a
              >
            </article>

            <article class="sol sol--light">
              <span class="sol__tag sol__tag--lime">TRACK COMPETITORS</span>
              <h3 class="sol__title">AD<em>TRACE</em></h3>
              <p class="sol__for">FOR: “WE'RE RUNNING OUT OF<br />ANGLES TO TEST.”</p>
              <p class="sol__text">
                Every competitor ad, kept even after<br />
                it's deleted on Meta. See what runs<br />
                longest, what's new and which angles<br />
                nobody touches.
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
                Fresh creative angles. Standout<br />
                visuals. Video and static ads ready to<br />
                launch.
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

      <section class="audiences" id="audiences" aria-label="Who it's for">
        <div class="container">
          <div class="familiar">
            <p class="familiar__kicker">SOUND FAMILIAR?</p>
            <h2 class="familiar__title">
              BUILT FOR BRANDS &amp; AGENCIES THAT WANT EVIDENCE.
              <span>STAND OUT.</span>
            </h2>
            <p class="familiar__lead">
              Today GoStellarAI reveals what customers want and competitors overlook. We uncover
              competitors' creative patterns and opportunities to stand out—turning these insights
              into stronger, more relevant creative angles.
            </p>

            <div class="familiar__grid">
              <div class="familiar__col">
                <div class="familiar__head familiar__head--dark">Before GoStellarAI</div>
                <ul>
                  <li>
                    <span class="familiar__icon familiar__icon--x" aria-hidden="true"></span>
                    <span>“We don't know what creative to make.”</span>
                  </li>
                  <li>
                    <span class="familiar__icon familiar__icon--x" aria-hidden="true"></span>
                    <span>“We're running out of angles to test.”</span>
                  </li>
                  <li>
                    <span class="familiar__icon familiar__icon--x" aria-hidden="true"></span>
                    <span>“Our creative team keeps making the same ads.”</span>
                  </li>
                  <li>
                    <span class="familiar__icon familiar__icon--x" aria-hidden="true"></span>
                    <span>“Our ads get fatigued after 2 weeks.”</span>
                  </li>
                </ul>
              </div>
              <div class="familiar__col">
                <div class="familiar__head familiar__head--purple">With GoStellarAI</div>
                <ul>
                  <li>
                    <span class="familiar__icon familiar__icon--check" aria-hidden="true"></span>
                    <span
                      ><strong>Real customer insights:</strong> what your customers want, fear and
                      value, backed by real reviews and conversations.</span
                    >
                  </li>
                  <li>
                    <span class="familiar__icon familiar__icon--check" aria-hidden="true"></span>
                    <span
                      ><strong>Prioritized creative angles:</strong> new directions ranked by
                      customer demand and competitor gaps.</span
                    >
                  </li>
                  <li>
                    <span class="familiar__icon familiar__icon--check" aria-hidden="true"></span>
                    <span
                      ><strong>Hook bank:</strong> ready-to-test hooks written in your customers' own
                      words.</span
                    >
                  </li>
                  <li>
                    <span class="familiar__icon familiar__icon--check" aria-hidden="true"></span>
                    <span
                      ><strong>Competitor creative intelligence:</strong> see which ads competitors
                      keep running for months, and why they last.</span
                    >
                  </li>
                </ul>
              </div>
            </div>

            <p class="familiar__foot">
              Creative decisions based on gut feeling. Ads built on assumptions, not on what
              customers actually want.
            </p>
            <p class="familiar__pill"><span aria-hidden="true">🔥</span> We brief from evidence, then make the ads.</p>
          </div>

          <div class="built-for">
            <p class="how__kicker"><span class="how__kicker-num">06 ·</span> BUILT FOR</p>
            <h2 class="how__title">
              <span class="how__title-line"
                >TEAMS THAT SPEND ON <span class="how__title-line--accent">ADS</span></span
              >
              <span class="how__title-line how__title-line--accent">AND CAN'T AFFORD TO GUESS.</span>
            </h2>

            <div class="aud-grid">
              <article class="aud-card">
                <header><span>IGAMING · HEAD OF ACQUISITION</span><i aria-hidden="true">”</i></header>
                <p>
                  Proven competitor creative, plus the themes players ask for that nobody runs, with
                  compliance flagged.
                </p>
                <div class="aud-card__foot">Start with → <strong>The Gap Map + AdTrace</strong></div>
              </article>
              <article class="aud-card">
                <header><span>DTC · FOUNDER / CEO</span><i aria-hidden="true">”</i></header>
                <p>
                  Stop starting from zero every time an ad dies. See which competitor ads ran
                  longest and which angles they never touched.
                </p>
                <div class="aud-card__foot">Start with → <strong>AdTrace</strong></div>
              </article>
              <article class="aud-card">
                <header><span>DTC · HEAD OF GROWTH</span><i aria-hidden="true">”</i></header>
                <p>
                  Your creative team is good; the briefs are the bottleneck. Proven hooks and white
                  space make every test a hypothesis.
                </p>
                <div class="aud-card__foot">Start with → <strong>AdTrace</strong></div>
              </article>
              <article class="aud-card">
                <header><span>MID-MARKET · CMO</span><i aria-hidden="true">”</i></header>
                <p>
                  See the whole board before you commit budget: customer demand, competitor strategy
                  and the open lane.
                </p>
                <div class="aud-card__foot">Start with → <strong>The Gap Map + AdTrace</strong></div>
              </article>
              <article class="aud-card">
                <header><span>PERFORMANCE MARKETING MANAGER</span><i aria-hidden="true">”</i></header>
                <p>
                  An always-on competitor radar: what's live, what's new, what's proven. It never
                  forgets a deleted ad.
                </p>
                <div class="aud-card__foot">Start with → <strong>AdTrace Lite</strong></div>
              </article>
              <article class="aud-card">
                <header><span>AGENCY · STRATEGY DIRECTOR</span><i aria-hidden="true">”</i></header>
                <p>
                  A competitor-ad library and a gap map for every client, under your logo. Look
                  smarter, keep the account.
                </p>
                <div class="aud-card__foot">Start with → <strong>White-label</strong></div>
              </article>
            </div>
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
