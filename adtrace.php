<?php
$page_key = 'adtrace';
$page_title = 'AdTrace — GoStellar AI';
$page_description = 'AdTrace reads your competitors’ Meta ads every month: what they run, what keeps running, and what to make next.';
$page_styles = ['product.css', 'adtrace.css'];
require __DIR__ . '/includes/head.php';
?>
  <body class="pd page-adtrace">
<?php require __DIR__ . '/includes/header.php'; ?>

<main>
      <!-- Hero -->
      <section class="pd-hero at-hero">
        <div class="container at-hero__top">
          <p class="pd-eyebrow at-hero__eyebrow">Proprietary AI · Competitor ads on Meta</p>
          <h1 class="pd-display at-hero__title" aria-label="AdTrace">
            <span class="ad">AD</span><span class="trace">TRACE</span>
          </h1>
          <p class="at-hero__sub">
            What your competitors run, what keeps running, and what to make next.
          </p>
          <div class="at-hero__desc">
            <p>
              AI reads every creative in competitors’ Meta ads: what it shows, says and offers, how
              long it has run and where it sends people. We calculate what lasts, then brief what
              you should make next. Every month.
            </p>
            <a class="btn btn--indigo btn--md pd-btn-chev" href="<?= gs_e(gs_page('index', 'book-demo')) ?>">Start AdTrace</a>
          </div>
        </div>

        <div class="container">
          <div class="at-mock" aria-label="AdTrace workspace preview">
            <div class="at-report">
              <span class="at-report__tag">Research report</span>
              <h3>Audit overview</h3>
              <div class="at-report__stat">
                <strong>10</strong>
                <span>Swipe board ads</span>
                <i class="at-report__bars" aria-hidden="true"></i>
              </div>
              <div class="at-report__stat at-report__stat--lime">
                <strong>5</strong>
                <span>Creative briefs</span>
                <i class="at-report__bars" aria-hidden="true"></i>
              </div>
              <span class="at-report__link">View research report ↗</span>
            </div>

            <div class="at-window">
              <div class="at-window__bar">
                <span class="at-window__dots" aria-hidden="true"><i></i><i></i><i></i></span>
                <b>ADTRACE</b>
                <span>Creative workspace</span>
              </div>
              <div class="at-window__body">
                <aside class="at-side" aria-hidden="true">
                  <div class="at-side__brand"><i>AI</i>GOSTELLAR</div>
                  <div class="at-side__group">Research</div>
                  <div class="at-side__item">Overview</div>
                  <div class="at-side__item">Competitor ads</div>
                  <div class="at-side__item">Run time</div>
                  <div class="at-side__item">Swipe board<em>10</em></div>
                  <div class="at-side__group">Production</div>
                  <div class="at-side__item">Creative briefs<em>5</em></div>
                  <div class="at-side__item is-active">Creative library</div>
                </aside>
                <div class="at-lib">
                  <div class="at-lib__head">
                    <div>
                      <h3>Creative library</h3>
                      <p>Ads created from the briefs.</p>
                    </div>
                    <span class="at-lib__share">Share report ↗</span>
                  </div>
                  <div class="at-lib__filters" aria-hidden="true">
                    <span>Lucky Days ⌄</span>
                    <span>All formats ⌄</span>
                    <small>8 shown</small>
                  </div>
                  <div class="at-lib__grid">
                    <div class="at-creative">
                      <img src="assets/images/figma/04_img_1ee0_27ba_6a93eaee4c35b8c9f690244681e1fa03.png" alt="Lucky Days creative: Play. Score. Cash Out." />
                      <span>Candy or thunder?</span>
                    </div>
                    <div class="at-creative">
                      <img src="assets/images/figma/24_img_5450_ffac_0a2ab627b356d4a09ab77363f17b8df4.png" alt="Lucky Days creative: slot reels" />
                      <span>Roulette</span>
                    </div>
                    <div class="at-creative">
                      <img src="assets/images/figma/22_img_b8d8_fd43_a550d74927719ed29b9356af4b30f1fc.png" alt="Lucky Days creative: playing cards" />
                      <span>Shuffle up and deal</span>
                    </div>
                    <div class="at-creative">
                      <img src="assets/images/figma/20_img_a7ed_a836_f740b64cdc3e0bc775c3f45b118a5926.png" alt="Lucky Days creative: you can almost hear this" />
                      <span>That slot feeling</span>
                    </div>
                    <div class="at-creative">
                      <img src="assets/images/figma/21_img_26e5_f4f0_bc62886295088b82eea4a5e222658b61.png" alt="Lucky Days creative: live now" />
                      <span>Live now</span>
                    </div>
                    <div class="at-creative">
                      <img src="assets/images/figma/23_img_6684_0bda_4bead2eda0e345d828f652d93e6ab052.png" alt="Lucky Days creative: whenever you’re ready" />
                      <span>Whenever you’re ready</span>
                    </div>
                    <div class="at-creative">
                      <img src="assets/images/figma/11_img_5bb5_bba8_987491acd924d9137ca696d9df65bd80.png" alt="Lucky Days creative: shattered glass slots" />
                      <span>Break the glass</span>
                    </div>
                    <div class="at-creative">
                      <img src="assets/images/figma/17_img_8f85_6060_873c47d4cc66c9c7e590d645178a6d04.png" alt="Lucky Days creative: app showcase" />
                      <span>All games, one app</span>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <div class="at-keeps">
              <span class="at-keeps__tag">Competitor ads</span>
              <h3>What keeps running.</h3>
              <p>Days live for the five longest-running ads</p>
              <div class="at-keeps__chart" aria-hidden="true">
                <div class="at-keeps__bars">
                  <i style="--h:100%"><span>538</span></i>
                  <i style="--h:25%"><span>133</span></i>
                  <i style="--h:22%"><span>119</span></i>
                  <i style="--h:17%"><span>91</span></i>
                  <i style="--h:12%"><span>64</span></i>
                </div>
                <div class="at-keeps__thumbs">
                  <img src="assets/images/adtrace/keeps-thumb-1.png" alt="" />
                  <img src="assets/images/adtrace/keeps-thumb-2.png" alt="" />
                  <img src="assets/images/adtrace/keeps-thumb-3.png" alt="" />
                  <img src="assets/images/adtrace/keeps-thumb-4.png" alt="" />
                  <img src="assets/images/adtrace/keeps-thumb-5.png" alt="" />
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>

      
      <!-- 01 How the AI works -->
      <section class="pd-section" id="how-it-works">
        <div class="container">
          <div class="pd-section__head">
            <span class="pd-eyebrow">01 · How the AI works</span>
            <h2 class="pd-h2">FROM AD LIBRARY<br /><em>TO BRIEF IN FIVE STEPS.</em></h2>
            <p class="pd-lede">
              AI scrapes and reads every competitor ad.
              <span class="pd-mark">We store, analyse and turn insights into actionable recommendations.</span>
              From competitive intelligence to creative advantage.
            </p>
          </div>
          <div class="at-steps">
            <article class="at-step">
              <span class="at-step__num">01</span>
              <h3 class="at-step__label">AI scrapes</h3>
              <p>every ad in the public Meta Ad Library, three captures per window</p>
            </article>
            <article class="at-step">
              <span class="at-step__num">02</span>
              <h3 class="at-step__label">AI reads</h3>
              <p>each creative: words on screen, speech, first seconds, offer, CTA</p>
            </article>
            <article class="at-step">
              <span class="at-step__num">03</span>
              <h3 class="at-step__label">We store</h3>
              <p>every creative, so nothing disappears when Meta removes it</p>
            </article>
            <article class="at-step">
              <span class="at-step__num">04</span>
              <h3 class="at-step__label">We analyse</h3>
              <p>run time, hooks, offers and funnels, brand against brand</p>
            </article>
            <article class="at-step">
              <span class="at-step__num">05</span>
              <h3 class="at-step__label">We recommend</h3>
              <p>what competitors overlook, where to differentiate and what to test next</p>
            </article>
          </div>
          <div class="pd-strip">
            <h3>Get this read of your competitors every month.</h3>
            <div class="pd-strip__actions">
              <a class="btn btn--indigo btn--md pd-btn-chev" href="<?= gs_e(gs_page('index', 'book-demo')) ?>">Start AdTrace</a>
              <a class="btn btn--outline btn--md" href="<?= gs_e(gs_page('index', 'book-demo')) ?>">Book a demo</a>
            </div>
          </div>
        </div>
      </section>

      <!-- 02 What you get -->
      <section class="pd-section pd-section--paper" id="what-you-get">
        <div class="container">
          <div class="pd-section__head">
            <span class="pd-eyebrow">02 · What you get</span>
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
                <li>The shortlist: each brand’s longest-running creative</li>
                <li>Run time per creative, by brand</li>
              </ul>
              <p class="at-chapter__note">
                Run time is our measure. Ad libraries show no spend or results. So we use run time: an ad that keeps running is one its advertiser keeps paying for. A sign of confidence, measured fairly against each brand’s own habits.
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
                <li>Competitor scripts</li>
                <li>Headline and primary-text families</li>
              </ul>
            </article>
            <article class="at-chapter">
              <header><span>06</span><h3>Where they send people</h3></header>
              <ul>
                <li>The CTA and its position</li>
                <li>The words they use</li>
                <li>App store or website</li>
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

      <!-- 03 The market -->
      <section class="pd-section" id="the-market">
        <div class="container">
          <div class="pd-section__head">
            <span class="pd-eyebrow">03 · The market</span>
            <h2 class="pd-h2">Who <em>runs what.</em></h2>
          </div>
          <div class="at-market">
            <article class="at-market__card">
              <h3>Share of casino ads</h3>
              <div class="at-bars">
                <div class="at-bar"><span>Operator C</span><i style="--w: 100%"></i><b>218 · 48%</b></div>
                <div class="at-bar"><span>Operator A</span><i style="--w: 48%"></i><b>105 · 23%</b></div>
                <div class="at-bar"><span>Operator B</span><i style="--w: 34%"></i><b>74 · 16%</b></div>
                <div class="at-bar"><span>Operator D</span><i style="--w: 14%"></i><b>30 · 7%</b></div>
                <div class="at-bar"><span>Operator E</span><i style="--w: 10%"></i><b>23 · 5%</b></div>
              </div>
              <p class="at-market__foot">One operator runs nearly half of all ads.</p>
            </article>
            <article class="at-market__card">
              <h3>Ad formats</h3>
              <div class="at-bars at-bars--dark">
                <div class="at-bar"><span>Dynamic</span><i style="--w: 100%"></i><b>77%</b></div>
                <div class="at-bar"><span>Single video</span><i style="--w: 26%"></i><b>20%</b></div>
                <div class="at-bar"><span>Single image</span><i style="--w: 6%"></i><b>3%</b></div>
              </div>
              <p class="at-market__foot">Dynamic ads let Meta mix images, videos and texts.</p>
            </article>
          </div>
          <h3 class="at-tone__title">Tone: where the room is</h3>
          <div class="at-tone">
            <article class="at-tone__card">
              <strong>60.5%</strong><span>Trust</span><em>Crowded</em>
            </article>
            <article class="at-tone__card">
              <strong>34.8%</strong><span>Fun</span><em>Crowded</em>
            </article>
            <article class="at-tone__card at-tone__card--lime">
              <strong>4.0%</strong><span>Premium</span><em>Thin · one brand</em>
            </article>
            <article class="at-tone__card at-tone__card--lime">
              <strong>0.4%</strong><span>Community</span><em>Almost empty</em>
            </article>
          </div>
          <p class="at-tone__note">
            Trust and Fun are crowded.
            <span class="pd-mark pd-mark--dark">Premium is thin and Community is almost empty.</span>
          </p>
          <div class="pd-strip">
            <h3>See who runs ads in your market.</h3>
            <div class="pd-strip__actions">
              <a class="btn btn--indigo btn--md pd-btn-chev" href="<?= gs_e(gs_page('index', 'book-demo')) ?>">Start AdTrace</a>
              <a class="btn btn--outline btn--md" href="<?= gs_e(gs_page('index', 'book-demo')) ?>">Book a demo</a>
            </div>
          </div>
        </div>
      </section>

      <!-- 04 What has lasted -->
      <section class="pd-section pd-section--paper" id="what-has-lasted">
        <div class="container">
          <div class="pd-section__head">
            <span class="pd-eyebrow">04 · What has lasted</span>
            <h2 class="pd-h2">What <em>keeps running.</em></h2>
            <p class="pd-lede">
              Each operator’s longest-running creative. Below is a sample of our competitive creative
              intelligence for the iGaming vertical, highlighting ad longevity, creative trends and
              opportunities for differentiation. Competitors anonymised.
            </p>
          </div>
          <div class="at-lasted">
            <figure class="at-lasted__card">
              <img src="assets/images/adtrace/lasted-1.png" alt="Operator A · 538 days · game on screen" />
            </figure>
            <figure class="at-lasted__card">
              <img src="assets/images/adtrace/lasted-2.png" alt="Operator B · longest-running creative" />
            </figure>
            <figure class="at-lasted__card">
              <img src="assets/images/adtrace/lasted-3.png" alt="Operator C · 119 days · Betty" />
            </figure>
            <figure class="at-lasted__card">
              <img src="assets/images/adtrace/lasted-4.png" alt="Operator D · longest-running creative" />
            </figure>
            <figure class="at-lasted__card">
              <img src="assets/images/adtrace/lasted-5.png" alt="Operator E · longest-running creative" />
            </figure>
          </div>
        </div>
      </section>

      <!-- Opening hooks -->
      <section class="pd-section pd-section--paper" id="opening-hooks">
        <div class="container">
          <div class="pd-section__head">
            <h2 class="pd-h2 pd-h2--sentence">Which opening hooks outlast their own brand</h2>
            <p class="pd-lede">
              The fair test: each creative against its own brand’s usual run, so one brand’s long
              runs don’t flatter every ad.
            </p>
          </div>
          <div class="at-hooks">
            <div class="at-hooks__head">
              <span>Opening hook</span>
              <span>Creatives</span>
              <span>Median days%</span>
              <span>Beats its brand</span>
            </div>
            <div class="at-hooks__row">
              <strong>Game on screen</strong><span>43</span><span>21</span>
              <div class="at-hooks__beat"><i class="is-weak" style="--w:30%"></i><b>30%</b></div>
            </div>
            <div class="at-hooks__row">
              <strong>Everyday creator video</strong><span>36</span><span>42</span>
              <div class="at-hooks__beat"><i class="is-good" style="--w:49%"></i><b>49%</b></div>
            </div>
            <div class="at-hooks__row">
              <strong>Humour or skit</strong><span>23</span><span>42</span>
              <div class="at-hooks__beat"><i class="is-mid" style="--w:39%"></i><b>39%</b></div>
            </div>
            <div class="at-hooks__row">
              <strong>Offer first</strong><span>23</span><span>41</span>
              <div class="at-hooks__beat"><i class="is-good" style="--w:48%"></i><b>48%</b></div>
            </div>
            <div class="at-hooks__row">
              <strong>Testimonial</strong><span>16</span><span>58.5</span>
              <div class="at-hooks__beat"><i class="is-good" style="--w:56%"></i><b>56%</b></div>
            </div>
            <div class="at-hooks__row">
              <strong>Problem, then the fix</strong><span>6</span><span>80</span>
              <div class="at-hooks__beat"><i class="is-good" style="--w:67%"></i><b>67%</b></div>
            </div>
          </div>
          <p class="at-hooks__foot">
            The most-used hook, game on screen, is the weakest once each brand is measured against itself.
          </p>
          <div class="pd-strip">
            <h3>Find out what keeps running for your competitors.</h3>
            <div class="pd-strip__actions">
              <a class="btn btn--indigo btn--md pd-btn-chev" href="<?= gs_e(gs_page('index', 'book-demo')) ?>">Start AdTrace</a>
              <a class="btn btn--outline btn--md" href="<?= gs_e(gs_page('index', 'book-demo')) ?>">Book a demo</a>
            </div>
          </div>
        </div>
      </section>

      <!-- 05 Creative anatomy -->
      <section class="pd-section" id="creative-anatomy">
        <div class="container">
          <div class="pd-section__head">
            <span class="pd-eyebrow">05 · Creative anatomy · What they say · Where they send you</span>
            <h2 class="pd-h2">What the winning<br /><em>ads are made of</em></h2>
            <span class="at-pill">Then we create the ads.</span>
          </div>
          <div class="at-anatomy">
            <article class="at-anatomy__card">
              <span class="at-anatomy__tag">Hook</span>
              <h3>Open on a person, not on the game.</h3>
              <p>Creatives that start on a face or everyday moment hold attention longer than game-first opens.</p>
            </article>
            <article class="at-anatomy__card">
              <span class="at-anatomy__tag">Hook</span>
              <h3>Everyday creator video holds up.</h3>
              <p>Lo-fi, person-to-camera clips keep running when polished casino montages fade.</p>
            </article>
            <article class="at-anatomy__card">
              <span class="at-anatomy__tag">Copy</span>
              <h3>One line, said many times.</h3>
              <p>Winning ads repeat a single promise on screen and in speech instead of stacking offers.</p>
            </article>
            <article class="at-anatomy__card">
              <span class="at-anatomy__tag">Copy</span>
              <h3>Spoken openers sound like a friend.</h3>
              <p>Conversational voiceovers beat slogan-speak for both trust and run time.</p>
            </article>
            <article class="at-anatomy__card">
              <span class="at-anatomy__tag">Funnel</span>
              <h3>App store or web sign-up.</h3>
              <p>CTA destination splits the market — pick one path and keep the language consistent.</p>
            </article>
            <article class="at-anatomy__card">
              <span class="at-anatomy__tag">Offer</span>
              <h3>An offer helps a creative last.</h3>
              <p>Ads that name a concrete offer tend to outlast pure brand or gameplay spots.</p>
            </article>
          </div>

          <div class="at-swipe">
            <h3 class="at-swipe__title">Swipe board: the 10 longest runners</h3>
            <p class="at-swipe__sub">In the client report every tile opens the stored creative and its copy.</p>
            <div class="at-swipe__grid">
              <figure class="at-swipe__tile"><img src="assets/images/adtrace/swipe-01.png" alt="Longest-running creative · 538d" /></figure>
              <figure class="at-swipe__tile"><img src="assets/images/adtrace/swipe-02.png" alt="Longest-running creative · 538d" /></figure>
              <figure class="at-swipe__tile"><img src="assets/images/adtrace/swipe-03.png" alt="Longest-running creative · 495d" /></figure>
              <figure class="at-swipe__tile"><img src="assets/images/adtrace/swipe-04.png" alt="Longest-running creative · 366d" /></figure>
              <figure class="at-swipe__tile"><img src="assets/images/adtrace/swipe-05.png" alt="Longest-running creative · 366d" /></figure>
              <figure class="at-swipe__tile"><img src="assets/images/adtrace/swipe-06.png" alt="Longest-running creative · 366d" /></figure>
              <figure class="at-swipe__tile"><img src="assets/images/adtrace/swipe-07.png" alt="Longest-running creative · 203d" /></figure>
              <figure class="at-swipe__tile"><img src="assets/images/adtrace/swipe-08.png" alt="Longest-running creative · 133d" /></figure>
              <figure class="at-swipe__tile"><img src="assets/images/adtrace/swipe-09.png" alt="Longest-running creative · 119d" /></figure>
              <figure class="at-swipe__tile"><img src="assets/images/adtrace/swipe-10.png" alt="Longest-running creative · 119d" /></figure>
            </div>
          </div>
          <div class="pd-strip">
            <h3>See what your competitors’ winners are made of.</h3>
            <div class="pd-strip__actions">
              <a class="btn btn--indigo btn--md pd-btn-chev" href="<?= gs_e(gs_page('index', 'book-demo')) ?>">Start AdTrace</a>
              <a class="btn btn--outline btn--md" href="<?= gs_e(gs_page('index', 'book-demo')) ?>">Book a demo</a>
            </div>
          </div>
        </div>
      </section>

      <!-- 06 Five briefs -->
      <section class="pd-section pd-section--paper" id="briefs">
        <div class="container">
          <div class="pd-section__head">
            <div class="at-head-row">
              <span class="pd-eyebrow">06 · What to make next</span>
              <span class="at-chip-run">Sample run · Lucky Days · iGaming</span>
            </div>
            <h2 class="pd-h2">Five briefs your team<br /><em>can use tomorrow.</em></h2>
            <p class="pd-lede">Each brief names its evidence, how strong it is, a caveat and a test.</p>
            <span class="at-pill">Then we create the ads.</span>
          </div>
          <div class="at-briefs">
            <article class="at-brief">
              <header><span>Brief 01</span><em class="is-strong">Strong</em></header>
              <h3>Say it once</h3>
              <p>Your verified payout promise in one line, on screen and spoken. No bonus stacks.</p>
              <div class="at-brief__test"><span>Test</span> Run against your current trust static for 7 days.</div>
            </article>
            <article class="at-brief">
              <header><span>Brief 02</span><em class="is-lead">A lead</em></header>
              <h3>A creator names a frustration, then shows the fix</h3>
              <p>Person to camera, 9:16, 20–35 s. One everyday complaint, then your product as proof.</p>
              <div class="at-brief__test"><span>Test</span> Compare creator UGC vs polished studio cut.</div>
            </article>
            <article class="at-brief">
              <header><span>Brief 03</span><em class="is-strong">Strong</em></header>
              <h3>Game statics for rotation</h3>
              <p>A set of 4–6 statics, 9:16 and 1:1, each built on one lasting competitor pattern.</p>
              <div class="at-brief__test"><span>Test</span> Rotate weekly; kill anything under brand median by day 14.</div>
            </article>
            <article class="at-brief">
              <header><span>Brief 04</span><em class="is-strong">Strong</em></header>
              <h3>Pick the funnel, then one CTA</h3>
              <p>“Download” for the app; “Sign up” or “Play now” for web. One path per ad family.</p>
              <div class="at-brief__test"><span>Test</span> Split app vs web CTA on the same creative shell.</div>
            </article>
            <article class="at-brief">
              <header><span>Brief 05</span><em class="is-lead">A lead</em></header>
              <h3>Welcome lapsed players back</h3>
              <p>“It’s been a while,” in your voice — welcome-back tone that few competitors use.</p>
              <div class="at-brief__test"><span>Test</span> Retarget 30–90 day lapsed with this line only.</div>
            </article>
          </div>
        </div>
      </section>

      <!-- Winning video structure -->
      <section class="at-video" aria-label="Winning video structure">
        <div class="container">
          <p class="at-video__eyebrow">Winning video structure · Creator-style · 9:16 · 20–25 s</p>
          <div class="at-video__cols">
            <div>
              <strong>0–3 s</strong>
              <p>An adult actor asks one everyday question to camera. Subtitles on.</p>
            </div>
            <div>
              <strong>3–10 s</strong>
              <p>One thing that is true of the brand, shown on screen.</p>
            </div>
            <div>
              <strong>10–20 s</strong>
              <p>A few seconds of the product as proof.</p>
            </div>
            <div>
              <strong>20–25 s</strong>
              <p>One call to action, spoken and on screen.</p>
            </div>
            <div>
              <strong>End card</strong>
              <p>Safer-gambling message and age line.</p>
            </div>
          </div>
        </div>
      </section>

      <!-- Ads we created -->
      <section class="pd-section at-library" id="ads-created">
        <div class="container">
          <div class="at-gallery-head">
            <div class="at-head-row">
              <span class="pd-eyebrow">05 · What to run</span>
              <span class="at-chip-run">Sample run · Lucky Days · iGaming</span>
            </div>
            <div class="at-library__title-row">
              <h2 class="pd-h2">The ads we created<br /><em>from this map.</em></h2>
              <p class="at-gallery-note">
                Each ad is tagged to its brief.
                <strong>Hundreds of variations</strong> across formats and placements.
              </p>
            </div>
          </div>
          <div class="at-gallery at-gallery--created">
            <figure class="at-tile at-tile--created">
              <img src="assets/images/adtrace/created-01.png" alt="Lucky Days video: Slots — Brief 03 Game rotation" />
            </figure>
            <figure class="at-tile at-tile--created">
              <img src="assets/images/adtrace/created-02.png" alt="Lucky Days video: Roulette — Brief 03 Game rotation" />
            </figure>
            <figure class="at-tile at-tile--created">
              <img src="assets/images/adtrace/created-03.png" alt="Lucky Days video: Blackjack — Brief 03 Game rotation" />
            </figure>
            <figure class="at-tile at-tile--created">
              <img src="assets/images/adtrace/created-04.png" alt="Lucky Days video: Snails — Brief 02 Frustration to fix" />
            </figure>
            <figure class="at-tile at-tile--created">
              <img src="assets/images/adtrace/created-05.png" alt="Lucky Days video: Waiting — Brief 02 Frustration to fix" />
            </figure>
            <figure class="at-tile at-tile--created">
              <img src="assets/images/adtrace/created-06.png" alt="Lucky Days static: Candy or Thunder? — Brief 03 Game rotation" />
            </figure>
            <figure class="at-tile at-tile--created">
              <img src="assets/images/adtrace/created-07.png" alt="Lucky Days static: Shuffle up and deal — Brief 03 Game rotation" />
            </figure>
            <figure class="at-tile at-tile--created">
              <img src="assets/images/adtrace/created-08.png" alt="Lucky Days static: Play your ace — Brief 01 Say it once" />
            </figure>
            <figure class="at-tile at-tile--created">
              <img src="assets/images/adtrace/created-09.png" alt="Lucky Days static: That slot feeling — Brief 01 Say it once" />
            </figure>
            <figure class="at-tile at-tile--created">
              <img src="assets/images/adtrace/created-10.png" alt="Lucky Days static: You can almost hear it — Brief 01 Say it once" />
            </figure>
          </div>
          <div class="at-gallery-head__actions at-library__actions">
            <a class="btn btn--indigo btn--md pd-btn-chev" href="<?= gs_e(gs_page('index', 'book-demo')) ?>">Order creatives like these</a>
            <a class="btn btn--outline btn--md" href="<?= gs_e(gs_page('creative-gallery')) ?>">See the full gallery</a>
          </div>
        </div>
      </section>

      <!-- Pricing CTA -->
      <section class="at-price" id="pricing">
        <div class="container at-price__grid">
          <div class="at-price__copy">
            <p class="at-price__eyebrow">From insight to ads · AI production</p>
            <h2>Know what they run.<br /><em>Make what lasts.</em></h2>
            <p>
              Every month: a fresh read of competitor ads, what changed since last time, and briefs
              your team can use. Pair it with production and we create the video, static and social
              ads from the briefs.
            </p>
            <div class="at-price__actions">
              <a class="btn btn--indigo btn--md pd-btn-chev" href="<?= gs_e(gs_page('index', 'book-demo')) ?>">Order creatives</a>
              <a class="btn btn--outline btn--md" href="<?= gs_e(gs_page('index', 'book-demo')) ?>">Book a Demo</a>
            </div>
          </div>
          <aside class="at-price__card">
            <div class="at-price__top">
              <strong>$900</strong>
              <span class="at-price__badge">AdTrace</span>
            </div>
            <p class="at-price__meta">Per month · 12-month contract · USD</p>
            <ul class="at-price__list">
              <li>Monthly read of competitor ads on Meta</li>
              <li>What started, what stopped, what lasted</li>
              <li>Five briefs with evidence and tests</li>
              <li>Every creative stored for reuse</li>
            </ul>
            <a class="btn btn--lime btn--md pd-btn-chev at-price__cta" href="<?= gs_e(gs_page('index', 'book-demo')) ?>">Start AdTrace</a>
          </aside>
        </div>
      </section>

    </main>

<?php require __DIR__ . '/includes/footer.php'; ?>
<?php require __DIR__ . '/includes/scripts.php'; ?>
  </body>
</html>
