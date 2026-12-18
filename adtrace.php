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
              AI reads every creative in competitors’ Meta ads: what it<br />
              shows, says and offers, how long it has run and where it sends<br />
              people. We calculate what lasts, then brief what you should<br />
              make next. Every month.
            </p>
            <a class="btn btn--indigo btn--md pd-btn-chev" href="<?= gs_e(gs_page('index', 'book-demo')) ?>">Start AdTrace</a>
          </div>
        </div>

        <div class="at-mock">
          <img
            src="assets/images/adtrace/hero-mock.png"
            alt="AdTrace workspace: audit overview, Lucky Days creative library, and competitor ads that keep running."
            width="1066"
            height="499"
          />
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
              <span class="pd-mark">We store, analyse and turn insights into actionable recommendations.</span><br />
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
                <div class="at-bar"><span>Operator D</span><i style="--w: 16.5%"></i><b>36 · 7%</b></div>
                <div class="at-bar"><span>Operator E</span><i style="--w: 10%"></i><b>23 · 5%</b></div>
              </div>
              <p class="at-market__foot">One operator runs nearly half of all ads.</p>
            </article>
            <article class="at-market__card">
              <h3>Ad formats</h3>
              <div class="at-bars at-bars--dark">
                <div class="at-bar"><span>Dynamic</span><i style="--w: 100%"></i><b>77%</b></div>
                <div class="at-bar"><span>Single video</span><i style="--w: 60.5%"></i><b>20%</b></div>
                <div class="at-bar"><span>Single image</span><i style="--w: 49%"></i><b>3%</b></div>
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
              <p>105 of 131 videos open on a person; 53 talk to camera, 52 in a short scene.</p>
            </article>
            <article class="at-anatomy__card">
              <span class="at-anatomy__tag">Hook</span>
              <h3>Everyday creator video holds up.</h3>
              <p>36 creatives across three brands; 49% outlast their brand’s median.</p>
            </article>
            <article class="at-anatomy__card">
              <span class="at-anatomy__tag">Copy</span>
              <h3>One line, said many times.</h3>
              <p>Operator C runs 218 ads on 12 headlines; one of them sits on 101. The volume is in the pictures, not the words.</p>
            </article>
            <article class="at-anatomy__card">
              <span class="at-anatomy__tag">Copy</span>
              <h3>Spoken openers sound like a friend.</h3>
              <p>108 of 131 videos carry speech. The longest runners open with a reaction or a question, not an offer.</p>
            </article>
            <article class="at-anatomy__card">
              <span class="at-anatomy__tag">Funnel</span>
              <h3>App store or web sign-up.</h3>
              <p>A call to action shows on 142 of 205 creatives. Creatives with one outlast their brand 46% vs 38%.</p>
            </article>
            <article class="at-anatomy__card">
              <span class="at-anatomy__tag">Offer</span>
              <h3>An offer helps a creative last.</h3>
              <p>With an offer shown, 49% beat their brand’s median; without, 37%.</p>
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
          <figure class="at-briefs-plate">
            <img
              src="assets/images/adtrace/briefs-grid.png?v=2"
              alt="Five briefs: Say it once; A creator names a frustration; Game statics for rotation; Pick the funnel, then one CTA; Welcome lapsed players back."
              width="1159"
              height="547"
            />
          </figure>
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
                Each ad is tagged with the angle or GO ZONE theme it answers.
                <strong>Hundreds of variations</strong> came out of these concepts: video, static and social.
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
              Every month: a fresh read of competitor ads, what changed since<br />
              last time, and briefs your team can use. Pair it with production and<br />
              we create the video, static and social ads from the briefs.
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
