<?php
$page_key = 'gallery';
$page_title = 'Creative gallery — GoStellar AI';
$page_description = 'One client, one quarter: video, static and social ads, each tagged with the customer theme it answers. See the GoStellar AI Lucky Days sample run.';
$page_styles = ['gallery.css'];
$page_scripts = ['gallery.js'];
require __DIR__ . '/includes/head.php';

$order_mail = 'mailto:info@gostellarai.com?subject=Order%20creatives';
$demo_mail = 'mailto:info@gostellarai.com?subject=Book%20a%20Demo%20Call';

$reels = [
    'fast' => [
        ['cash-out', 'Cash Out', 'fast withdrawals'],
        ['going-nowhere', 'Going Nowhere', 'fast withdrawals'],
        ['snails', 'Snails', 'fast withdrawals'],
        ['cash-out-wall', 'Cash-Out Wall', 'fast withdrawals'],
        ['waiting', 'Waiting', 'fast withdrawals'],
    ],
    'escapes' => [
        ['llama', 'Llama', 'everyday escapes'],
        ['dalmatian', 'Dalmatian', 'everyday escapes'],
        ['holidays', 'Holidays', 'favourite games'],
        ['ranch', 'Ranch', 'favourite games'],
        ['panther', 'Panther', 'favourite games'],
        ['flamingo', 'Flamingo', 'favourite games'],
        ['kitchen', 'Kitchen', 'favourite games'],
        ['tiger', 'Tiger', 'favourite games'],
        ['cats', 'Cats', 'favourite games'],
        ['bear-tradition', 'Bear Tradition', 'favourite games'],
    ],
    'games' => [
        ['roulette', 'Roulette', 'favourite games'],
        ['slots', 'Slots', 'favourite games'],
        ['blackjack', 'Blackjack', 'favourite games'],
        ['cards', 'Cards', 'favourite games'],
        ['gameplay', 'Gameplay', 'favourite games'],
    ],
];

$statics = [
    ['candy', 'Candy or Thunder?', 'STATIC · 9:16 + 1:1 · FIND YOUR GAME', 'FAVOURITE GAME TITLES'],
    ['slot-feeling', 'That Slot Feeling', 'STATIC · 9:16 + 1:1 · LICENSED & SECURE', 'TRUST / NO SCAMS'],
    ['hear-reels', 'Hear Those Reels', 'STATIC · 9:16 + 1:1 · INSTANT WITHDRAWALS', 'FAST WITHDRAWALS'],
    ['hear-shuffle', 'Hear the Shuffle', 'STATIC · 9:16 + 1:1 · LICENSED & SECURE', 'TRUST / NO SCAMS'],
    ['you-know', 'You Know That Moment', 'STATIC · 9:16 + 1:1 · ROULETTE', 'FAVOURITE GAME TITLES'],
    ['instant', 'Instant Withdrawals', 'STATIC · 9:16 + 1:1 · INSTANT WITHDRAWALS', 'FAST WITHDRAWALS'],
    ['shuffle-up', 'Shuffle Up & Deal', 'STATIC · 9:16 + 1:1 · LIVE TABLES', 'FAVOURITE GAME TITLES'],
    ['play-ace', 'Play Your Ace', 'STATIC · 9:16 + 1:1 · INSTANT WITHDRAWALS', 'FAST WITHDRAWALS'],
];
?>
  <body class="page-gallery">
<?php require __DIR__ . '/includes/header.php'; ?>

<main>
      <section class="g-hero">
        <div class="container g-hero__top">
          <div class="g-hero__copy">
            <p class="g-hero__eyebrow"><span>AI PRODUCTION</span> · SAMPLE RUN · LUCKY DAYS · IGAMING</p>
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
              <a class="btn btn--purple btn--md" href="<?= gs_e($order_mail) ?>">Order creatives <span aria-hidden="true">›</span></a>
              <a class="btn btn--lime btn--md" href="<?= gs_e(gs_page('gapmap')) ?>">Start with GapMap</a>
            </div>
          </div>
        </div>

        <div class="g-fan">
          <img
            class="g-fan__shot"
            src="assets/images/gallery/fan-hand.png"
            alt="Lucky Days creatives on phones, with a hand holding the panther ad"
            width="1440"
            height="641"
            fetchpriority="high"
          />
        </div>
      </section>

      <section class="g-top" id="gallery">
        <div class="container">
          <h2 class="g-top__title">OUR <span>TOP-PERFORMING</span> CREATIVES</h2>
          <p class="g-top__lead">See how we turned customer insights into video and static ads for paid social.</p>

          <div class="g-filters" role="group" aria-label="Filter creatives by format">
            <button class="g-chip is-active" type="button" data-filter="all" aria-pressed="true">ALL 38</button>
            <button class="g-chip" type="button" data-filter="video" aria-pressed="false">VIDEO</button>
            <button class="g-chip" type="button" data-filter="static" aria-pressed="false">STATIC</button>
            <button class="g-chip" type="button" data-filter="ugc" aria-pressed="false">UGC</button>
            <button class="g-chip" type="button" data-filter="landing" aria-pressed="false">LANDING PAGES</button>
          </div>

          <div class="g-tops" id="gallery-grid">
            <figure class="g-topcard" data-kind="video">
              <img src="assets/images/gallery/series/top-roulette.png" alt="Lucky Days roulette creative" width="278" height="496" />
            </figure>
            <figure class="g-topcard" data-kind="video">
              <img src="assets/images/gallery/series/top-slots.png" alt="Lucky Days slots creative" width="278" height="496" />
            </figure>
            <figure class="g-topcard" data-kind="video">
              <img src="assets/images/gallery/series/top-panther.png" alt="Lucky Days panther creative" width="278" height="496" />
            </figure>
            <figure class="g-topcard" data-kind="ugc">
              <img src="assets/images/gallery/series/top-kitchen.png" alt="Lucky Days kitchen creative" width="278" height="496" />
            </figure>
          </div>
          <p class="g-empty" id="gallery-empty" hidden>No creatives in this format are shown in the sample run.</p>
          <div class="g-dots" aria-hidden="true"><span class="is-active"></span></div>
        </div>
      </section>

      <section class="g-insight">
        <div class="container">
          <p class="g-kicker">01 · FROM INSIGHT TO AD</p>
          <h2 class="g-display">
            <span>HOW ONE GAP BECAME</span>
            <span class="g-display__accent">EIGHT ADS.</span>
          </h2>

          <div class="g-steps">
            <article class="g-step">
              <p class="g-step__kicker">01 · CUSTOMERS ASK</p>
              <h3>“How do I get my money out?”</h3>
              <p class="g-step__meta">GapMap · voice of customer</p>
            </article>
            <article class="g-step">
              <p class="g-step__kicker">02 · COMPETITORS RUN</p>
              <h3>Promise it in passing, rarely lead with it</h3>
              <p class="g-step__meta">AdTrace · 29 of 382 creatives</p>
            </article>
            <article class="g-step">
              <p class="g-step__kicker">03 · ANGLE</p>
              <h3>Your money shouldn’t keep you waiting.</h3>
              <p class="g-step__meta">GapMap · angle A02</p>
            </article>
            <article class="g-step g-step--lime">
              <p class="g-step__kicker">04 · ADS WE CREATED</p>
              <h3>Landing pages</h3>
              <p class="g-step__meta">AI production</p>
            </article>
          </div>

          <div class="g-banner">
            <p>Turn your gap into ads like these.</p>
            <div class="g-banner__actions">
              <a class="btn btn--purple btn--md" href="<?= gs_e($order_mail) ?>">Order creatives <span aria-hidden="true">›</span></a>
              <a class="btn btn--outline btn--md" href="<?= gs_e(gs_page('gapmap')) ?>">Start with GapMap</a>
            </div>
          </div>
        </div>
      </section>

      <section class="g-series g-series--paper" data-kind="video">
        <div class="container">
          <div class="g-series__head">
            <div>
              <p class="g-kicker">02 · SERIES · FAST WITHDRAWALS</p>
              <h2 class="g-display">
                <span>YOUR MONEY,</span>
                <span class="g-display__accent">WITHOUT THE WAIT.</span>
              </h2>
            </div>
            <div class="g-series__insight">
              <p class="g-series__label">THE INSIGHT BEHIND IT</p>
              <p>Customers ask how to get their money out. Competitors mention payout speed, but rarely lead with it.</p>
              <p class="g-series__quote">“How do I get my money out?”</p>
            </div>
          </div>
          <div class="g-reels">
            <?php foreach ($reels['fast'] as $reel): ?>
              <figure class="g-reel">
                <img src="assets/images/gallery/series/<?= gs_e($reel[0]) ?>.png" alt="Lucky Days video ad: <?= gs_e($reel[1]) ?>" width="214" height="381" loading="lazy" />
              </figure>
            <?php endforeach; ?>
          </div>
          <div class="g-banner">
            <p>Order lifestyle videos built on your customers’ words.</p>
            <div class="g-banner__actions">
              <a class="btn btn--purple btn--md" href="<?= gs_e($order_mail) ?>">Order creatives <span aria-hidden="true">›</span></a>
              <a class="btn btn--outline btn--md" href="<?= gs_e(gs_page('gapmap')) ?>">Start with GapMap</a>
            </div>
          </div>
        </div>
      </section>

      <section class="g-series" data-kind="video">
        <div class="container">
          <div class="g-series__head">
            <div>
              <p class="g-kicker">03 · SERIES · EVERYDAY ESCAPES</p>
              <h2 class="g-display">
                <span>YOUR GAME’S</span>
                <span class="g-display__accent">ALREADY WAITING.</span>
              </h2>
            </div>
            <div class="g-series__insight">
              <p class="g-series__label">THE INSIGHT BEHIND IT</p>
              <p>Customers name the games they love. Competitors open on the game; few open on a person. These open on people, then the game.</p>
              <p class="g-series__quote">“The one I like is the crown exclusive…”</p>
            </div>
          </div>
          <div class="g-reels">
            <?php foreach ($reels['escapes'] as $reel): ?>
              <figure class="g-reel">
                <img src="assets/images/gallery/series/<?= gs_e($reel[0]) ?>.png" alt="Lucky Days video ad: <?= gs_e($reel[1]) ?>" width="214" height="<?= $reel[0] === 'flamingo' || $reel[0] === 'kitchen' || $reel[0] === 'tiger' || $reel[0] === 'cats' || $reel[0] === 'bear-tradition' ? '396' : '381' ?>" loading="lazy" />
              </figure>
            <?php endforeach; ?>
          </div>
          <div class="g-banner">
            <p>Order lifestyle videos built on your customers’ words.</p>
            <div class="g-banner__actions">
              <a class="btn btn--purple btn--md" href="<?= gs_e($order_mail) ?>">Order creatives <span aria-hidden="true">›</span></a>
              <a class="btn btn--outline btn--md" href="<?= gs_e(gs_page('gapmap')) ?>">Start with GapMap</a>
            </div>
          </div>
        </div>
      </section>

      <section class="g-series g-series--paper" data-kind="video">
        <div class="container">
          <div class="g-series__head">
            <div>
              <p class="g-kicker">04 · SERIES · THE GAMES</p>
              <h2 class="g-display">
                <span>FOR PLAYERS WHO</span>
                <span class="g-display__accent">KNOW THEIR GAMES.</span>
              </h2>
            </div>
            <div class="g-series__insight">
              <p class="g-series__label">THE INSIGHT BEHIND IT</p>
              <p>Favourite game titles sit in the GO ZONE: loud demand, almost no competitor creative leads with them.</p>
              <p class="g-series__quote">“Blazing 7s 🔥🔥🔥”</p>
            </div>
          </div>
          <div class="g-reels">
            <?php foreach ($reels['games'] as $reel): ?>
              <figure class="g-reel">
                <img src="assets/images/gallery/series/<?= gs_e($reel[0]) ?>.png" alt="Lucky Days video ad: <?= gs_e($reel[1]) ?>" width="214" height="381" loading="lazy" />
              </figure>
            <?php endforeach; ?>
          </div>
          <div class="g-banner">
            <p>Order game-led creatives for your titles.</p>
            <div class="g-banner__actions">
              <a class="btn btn--purple btn--md" href="<?= gs_e($order_mail) ?>">Order creatives <span aria-hidden="true">›</span></a>
              <a class="btn btn--outline btn--md" href="<?= gs_e(gs_page('gapmap')) ?>">Start with GapMap</a>
            </div>
          </div>
        </div>
      </section>

      <section class="g-static" data-kind="static">
        <div class="container">
          <div class="g-series__head">
            <div>
              <p class="g-kicker">05 · STATIC CONCEPTS · META</p>
              <h2 class="g-display">
                <span>STATIC AD CONCEPTS.</span>
                <span class="g-display__accent">BUILT FOR MULTIPLE</span>
                <span class="g-display__accent">FORMATS.</span>
              </h2>
            </div>
            <div class="g-series__insight">
              <p class="g-series__label">THE INSIGHT BEHIND IT</p>
              <p>Built for rotation: game on screen and one line of copy, refreshed every two to three weeks, as the AdTrace brief recommends.</p>
              <p class="g-series__quote">AdTrace · Brief 03</p>
            </div>
          </div>

          <div class="g-statics">
            <?php foreach ($statics as $card): ?>
              <article class="g-staticard">
                <div class="g-staticard__shots">
                  <img src="assets/images/gallery/static/<?= gs_e($card[0]) ?>-tall.png" alt="" width="130" height="231" loading="lazy" />
                  <img src="assets/images/gallery/static/<?= gs_e($card[0]) ?>-sq.png" alt="" width="131" height="130" loading="lazy" />
                </div>
                <h3><?= gs_e($card[1]) ?></h3>
                <p><?= gs_e($card[2]) ?></p>
                <span><?= gs_e($card[3]) ?></span>
              </article>
            <?php endforeach; ?>
          </div>

          <div class="g-banner">
            <p>Order statics in every format you run.</p>
            <div class="g-banner__actions">
              <a class="btn btn--purple btn--md" href="<?= gs_e($order_mail) ?>">Order creatives <span aria-hidden="true">›</span></a>
              <a class="btn btn--outline btn--md" href="<?= gs_e(gs_page('gapmap')) ?>">Start with GapMap</a>
            </div>
          </div>
        </div>
      </section>

      <section class="g-cta" id="book-demo">
        <div class="container g-cta__inner">
          <div class="g-cta__copy">
            <p class="g-cta__eyebrow">FROM INSIGHT TO ADS · AI PRODUCTION</p>
            <h2 class="g-cta__title">
              <span>FIND THE GAP.</span>
              <span>WE CREATE THE</span>
              <span>ADS.</span>
            </h2>
            <p class="g-cta__text">
              Start with GapMap or AdTrace. You pick the hooks; we create video, static and social ads from them, ready for your team to launch.
            </p>
            <div class="g-cta__buttons">
              <a class="btn btn--purple btn--md" href="<?= gs_e($order_mail) ?>">Order creatives <span aria-hidden="true">›</span></a>
              <a class="btn btn--outline btn--md" href="<?= gs_e($demo_mail) ?>">Book a Demo</a>
            </div>
          </div>

          <aside class="g-price">
            <p class="g-price__tab">Start with</p>
            <ul>
              <li>
                <strong>GapMap <span>$3,500</span></strong>
                <em>ONE-OFF · USD</em>
              </li>
              <li>
                <strong>AdTrace <span>$900/mo</span></strong>
                <em>12-MONTH CONTRACT · USD</em>
              </li>
              <li>
                <strong>Ad production <span>$5,000</span></strong>
                <em>MINIMUM PACK</em>
              </li>
            </ul>
            <a class="btn btn--lime btn--md" href="<?= gs_e(gs_page('gapmap')) ?>">Explore The Gap Map <span aria-hidden="true">›</span></a>
          </aside>
        </div>
      </section>
    </main>

<?php require __DIR__ . '/includes/footer.php'; ?>
<?php require __DIR__ . '/includes/scripts.php'; ?>
  </body>
</html>
