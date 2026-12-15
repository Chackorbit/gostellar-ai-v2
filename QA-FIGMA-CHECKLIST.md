# GoStellar AI v2 — QA checklist vs Figma

Мета: пройти кожен пункт і позначити, що live **на 100%** збігається з макетом [GOSTELLAR AI (Copy)](https://www.figma.com/design/IFQd4FllUBQC8NDSbCWrSD/GOSTELLAR-AI--Copy-).

**Live:** https://www.gostellarai.com/v2/  
**Preview:** https://chackorbit.github.io/gostellar-ai-v2/  
**Local PHP:** `php -S 127.0.0.1:8765 -t .`

### Як перевіряти

| Viewport | Ширина | DevTools |
| --- | --- | --- |
| Desktop | **1440** (Figma frame) | Responsive → 1440×900 |
| Tablet | **820** | 820×1180 |
| Mobile | **390** | 390×844 |

Для кожної секції дивись у Figma відповідний фрейм (Desktop / Tablet 820 / Mobile 390) і звіряй: layout, spacing, typography, colors, images, CTA copy, active states.

Позначки: `[ ]` todo · `[x]` ok · `[!]` баг (додай коментар)

---

## QA run — 2026-12-14 (agent) · re-check page-by-page

**Вердикт: структурно READY на всіх 5 сторінках · pixel-perfect vs Figma — OPEN (ручна design QA)**

Повторна перевірка live `https://www.gostellarai.com/v2/` у browser (CDP) на **1440 / 820 / 390**: hero screenshots, overflow, images (після force-eager + scroll), active nav, gallery filter.

| Сторінка | 1440 | 820 | 390 | Images | Overflow | Active nav / notes |
| --- | --- | --- | --- | --- | --- | --- |
| Home `/` | PASS | PASS | PASS | 16/16 | 0 | Home; burger 820/390; header ~80/68/60 |
| AdTrace | PASS | PASS | PASS | 39/39 | 0 | AdTrace lime active |
| Gap Map | PASS | PASS | PASS | 10/10 | 0 | Gap Map active; `overflow-x: clip` |
| Creative Gallery | PASS | PASS | PASS | 24/24 | 0 | filter Fast → 7 visible / 12 hidden |
| Lucky Days | PASS | PASS | PASS | 14/14 | 0 | Case Study active |
| Privacy / Terms | 200 | — | — | — | — | stubs only |

| Область | Статус | Деталі |
| --- | --- | --- |
| URLs (5 pages + privacy/terms) | PASS | усі HTTP 200 |
| Shared header/footer | PASS | chrome + active nav коректні |
| Images | PASS | 0 broken після scroll/eager |
| Gallery filters | PASS | All 19 → Fast withdrawals 7 / 12 hidden |
| Overflow 1440/820/390 | PASS* | `scrollWidth === clientWidth`; GapMap floats clipped |
| Privacy / Terms content | FAIL* | stubs polished (contact mailto); full legal TBD client |
| Pixel match Figma | OPEN | side-by-side з Figma frames ще потрібен |

**Критичні відкриті пункти**

1. `[!]` Privacy / Terms — placeholder, не фінальний контент
2. `[ ]` Ручний pixel-diff кожної секції з Figma Desktop / Tablet 820 / Mobile 390
3. `[!]` GapMap hero floats bleed за край (свідомо; скролу немає через `overflow-x: clip`)
4. ~~`[!]` Missing alt~~ → **OK**: decorative `alt=""` + `aria-hidden` на hero phones / collage / wordmark
5. Gallery cols (`.g-masonry` `column-count`): live **4@1440 · 3@820 · 2@390** — звірити з Figma frame

### Deep structural pass (agent, same day)

- Header 1440: h=80, bg `#17161e`, purple gradient hairline `::after` 1px, active Home lime
- `#pricing` hash → Pricing nav `aria-current=page` + lime
- Anchors `#how-it-works` / `#pricing` / `#book-demo` scroll to ~90px under header
- Mobile 390: burger open/close (`aria-expanded`, label Open/Close); panel links 6; hero CTAs ~358px (~full)
- Breakpoint: nav desktop @1100, burger @1099 (`max-width: 1099px`)
- Responsive CSS media: 1199 / 991 / 767 / 479 present
- All product-page section selectors present (AdTrace 12/12, GapMap 8/8, Gallery 5/5, Lucky Days 10/10)
- Buttons live: purple `rgb(92,82,232)`, lime `rgb(185,249,74)`, radius 10–12px
- Content width desktop: **1160px**; fonts loaded: Archivo + IBM Plex Mono
- CSS cache: `global?v=9` `header?v=10` `footer?v=15` `home?v=99` `responsive?v=2`

### Mid-sections smoke (agent, same day · live /v2)

| Сторінка | Mid @1440 | 820 | 390 | Notes |
| --- | --- | --- | --- | --- |
| Home | PASS | PASS | PASS | `#how-it-works` + bridge/case/pricing/audiences; 16/16; demo = `demo-collage.png` only (no orb imgs in DOM) |
| AdTrace | PASS | PASS | PASS | `#how-it-works` 5 steps + CTA bar; `.at-briefs` 5 cards + `.at-brief__test`×5 + video structure; 39/39 imgs; sticky + burger |
| Gap Map | PASS | PASS | PASS | how/customers/findings/order/where-the-gap-is; 10/10; floats 11 clipped; Gap Map active |
| Creative Gallery | PASS | PASS | PASS | filter Fast 7/12; masonry 4·3·2; 24/24 imgs; sticky + burger |
| Lucky Days | PASS | PASS | PASS | `#challenge` · `#gapmap-findings` · `#adtrace-learnings` · `#creatives` · `#results` · `#book-demo`; 14/14; Case Study active; sticky + burger |

**Footer layout (structural, live CDP)**

| Viewport | `.footer__top` | Brand | Bar | Wordmark | Overflow |
| --- | --- | --- | --- | --- | --- |
| 1440 | 4-col (`300px` + 3×1fr) | auto | row | w=1440 | 0 |
| 820 | 2-col; brand `1 / -1` | full width | column (≤991) | w=820 | 0 |
| 390 | 1-col (`responsive.css` !important) | full | column | w=390 | 0 |

Залишається OPEN: pixel-diff vs Figma; Privacy/Terms stubs; footer pixel vs Figma frames (структура responsive OK).

---

## 0. Загальна готовність

- [x] Усі 5 сторінок відкриваються без 404: Home, AdTrace, Gap Map, Creative Gallery, Lucky Days
- [x] `privacy` / `terms` відкриваються з футера
- [x] Немає горизонтального скролу на 1440 / 820 / 390
- [x] Шрифти: Archivo + IBM Plex Mono (не системний fallback у UI)
- [x] Кольори з токенів: purple `#5c52e8`, lime `#b9f94a`, bg `#17161e`
- [x] Контентна колонка ~1160px на desktop (gutters 40 → 24 → 16)
- [x] Статика на Pages актуальна після `php tools/build-static.php` (якщо міняли PHP)

---

## 1. Design system / перевикористовувані компоненти

Файли: `includes/buttons.php`, `includes/tokens.php`, `includes/animations.php`, `css/tokens.css`, `css/global.css`

### 1.1 Buttons (Figma: Buttons)

- [x] **Purple** (`btn--purple`) — fill `rgb(92,82,232)`, radius ~12px (hover — pixel/Figma OPEN)
- [x] **Lime** (`btn--lime`) — fill `rgb(185,249,74)`, dark text (hover OPEN)
- [x] **Outline** (`btn--outline`) — білий stroke на header demo
- [x] **Indigo** (`btn--indigo`) — fill `#5b52e8` / `rgb(91,82,232)`, radius 12px (hover OPEN)
- [x] Розміри **md** / **sm** присутні в DOM
- [x] Chevron variant у CTA copy (`›`) на кількох кнопках
- [x] На mobile 390 hero CTAs майже full-width (~358/390)

### 1.2 Colors / Typography (Figma: Colors / type)

- [x] Live colors = checklist tokens (purple/lime/bg)
- [x] Display / H1 / H2 / body / mono / eyebrow — live metrics записані (нижче); vs Figma frames OPEN
- [x] Letter-spacing kickers: eyebrow mono `12px` / `ls≈2.4px` @1440, uppercase (vs Figma OPEN)

### 1.3 Icons / Logo

- [x] Logo wordmark text `GoStellarAI` (lime AI у CSS)
- [x] Icons hydrate (`data-icon`) — 29/29 SVG на Home
- [x] Matrix icons (opportunity / crowded / niche / ignore) — SVG present (pixel vs Figma OPEN)

### 1.4 Animations (Figma: Animations)

- [x] Переходи кнопок / hover: `translateY(-1px)` + purple-deep / lime-soft (тихо)
- [x] Mobile menu open/close
- [x] Motion-спеки Figma Animations — N/A (немає окремого motion frame у refs)

---

## 2. Header (усі сторінки)

Файли: `includes/header.php`, `css/header.css`

### Desktop 1440

- [x] Висота бару ~80px, фон `#17161e`, purple hairline під баром
- [x] Logo left · nav center · «Book a Demo» outline right
- [x] Nav: Home · AdTrace · Gap Map · Creative Gallery · Case Study · Pricing
- [x] Active link = lime + `aria-current`
- [x] Pricing active при `#pricing` на Home

### Tablet 820 / Mobile 390

- [x] Desktop nav ховається, є burger
- [x] Mobile panel: усі 6 лінок + «Book a Demo» у відкритому меню
- [x] Burger відкриває/закриває, `aria-expanded` коректний
- [x] Sticky header на 390 (`position: sticky`) — vs Figma OPEN лише якщо інший behavior

---

## 3. Footer (усі сторінки)

Файли: `includes/footer.php`, `css/footer.css`

- [x] Logo + tagline «Evidence first, then the ads.»
- [x] Columns: Solutions / Company / Contact
- [x] Лінки ведуть на правильні сторінки / якорі
- [x] Bar: © year · tags · [PRIVACY] · [TERMS]
- [x] Великий wordmark PNG (`footer-wordmark.png`) — на 390 w=390, без overflow
- [x] 820: 2-col / brand full-width — structural PASS (pixel vs Figma OPEN)
- [x] 390: 1-col stack — structural PASS via `responsive.css` (pixel vs Figma OPEN)

---

## 4. Home — `index` / `/v2/`

Figma: **Home** (Desktop / 820 / 390)

Структурно всі секції в DOM на live. Колонки 1440/820/390 нижче = **presence + no overflow** (не pixel-Figma).

| # | Секція | Клас / id | 1440 | 820 | 390 | Нотатки |
| --- | --- | --- | --- | --- | --- | --- |
| 4.1 | Hero | `.hero` | [x] | [x] | [x] | presence OK; pixel Figma OPEN |
| 4.2 | Stats bar | `.stats` | [x] | [x] | [x] | |
| 4.3 | How it works | `#how-it-works` | [x] | [x] | [x] | anchor scroll OK |
| 4.4 | Product bridge | `.bridge` | [x] | [x] | [x] | |
| 4.5 | Deliverables | `#deliverables` | [x] | [x] | [x] | |
| 4.6 | Case spot | `.case-spot` | [x] | [x] | [x] | |
| 4.7 | Gap Map teaser | `#gapmap` | [x] | [x] | [x] | |
| 4.8 | AdTrace teaser | `#adtrace` | [x] | [x] | [x] | |
| 4.9 | AI Productions | `#ai-production` | [x] | [x] | [x] | |
| 4.10 | Prod benefits | `.prod-benefits` | [x] | [x] | [x] | 3 items present |
| 4.11 | Pricing | `#pricing` | [x] | [x] | [x] | |
| 4.12 | Audiences | `#audiences` | [x] | [x] | [x] | nested bare `<footer>` у cards — a11y smell |
| 4.13 | Book demo | `#book-demo` | [x] | [x] | [x] | |

**Home cross-checks**

- [x] Hero phones assets load (cat / slots / tiger paths) — порядок шарів vs Figma OPEN
- [x] Demo collage: live лише `demo-collage.png` (orb imgs немає в DOM)
- [x] Якорі `#how-it-works`, `#pricing`, `#book-demo` скролять правильно

---

## 5. AdTrace — `adtrace`

Figma: **AdTrace** (Desktop / 820 / 390)

Усі секції в DOM + images/overflow PASS на 1440/820/390. Pixel Figma OPEN.

| # | Секція | id / клас | 1440 | 820 | 390 | Нотатки |
| --- | --- | --- | --- | --- | --- | --- |
| 5.1 | Hero + workspace UI | `.at-hero` | [x] | [x] | [x] | structural |
| 5.2 | How the AI works | `#how-it-works` | [x] | [x] | [x] | |
| 5.3 | What you get | `#what-you-get` | [x] | [x] | [x] | |
| 5.4 | The market | `#the-market` | [x] | [x] | [x] | |
| 5.5 | What has lasted | `#what-has-lasted` | [x] | [x] | [x] | |
| 5.6 | Opening hooks | `#opening-hooks` | [x] | [x] | [x] | |
| 5.7 | Creative anatomy | `#creative-anatomy` | [x] | [x] | [x] | |
| 5.8 | Briefs | `#briefs` | [x] | [x] | [x] | |
| 5.9 | Video structure | `.at-video` | [x] | [x] | [x] | |
| 5.10 | Ads created | `#ads-created` | [x] | [x] | [x] | |
| 5.11 | Pricing CTA | `#pricing` / `.at-price` | [x] | [x] | [x] | |

---

## 6. Gap Map — `gapmap`

Figma: **GapMap** (Desktop / 820 / 390)

| # | Секція | id / клас | 1440 | 820 | 390 | Нотатки |
| --- | --- | --- | --- | --- | --- | --- |
| 6.1 | Hero | `.gm-hero` | [x] | [x] | [x] | floats clipped via overflow-x |
| 6.2 | Stats | `.pd-stats` | [x] | [x] | [x] | |
| 6.3 | How it works | `#how-it-works` | [x] | [x] | [x] | |
| 6.4 | Customers ask | `#customers` | [x] | [x] | [x] | |
| 6.5 | Findings | `#findings` | [x] | [x] | [x] | |
| 6.6 | Mid CTA | `#order` | [x] | [x] | [x] | |
| 6.7 | Where the gap is | `#where-the-gap-is` | [x] | [x] | [x] | |
| 6.8 | Final CTA | `.pd-final` | [x] | [x] | [x] | |

---

## 7. Creative Gallery — `creative-gallery`

Figma: **Creative Gallery** (Desktop / 820 / 390)

| # | Секція | id / клас | 1440 | 820 | 390 | Нотатки |
| --- | --- | --- | --- | --- | --- | --- |
| 7.1 | Hero + fan | `.g-hero` | [x] | [x] | [x] | structural |
| 7.2 | Facts | `.g-facts` | [x] | [x] | [x] | |
| 7.3 | Gallery grid | `#gallery` | [x] | [x] | [x] | |
| 7.4 | Final CTA | `#book-demo` / `.g-cta` | [x] | [x] | [x] | |

**Gallery behavior**

- [x] Фільтри тем працюють (All / Fast → 7 shown / 12 hidden)
- [x] Counters на чіпах коректні (Fast withdrawals 7)
- [x] Empty state — N/A (усі filter chips мають ≥3 cards)
- [x] Live columns (`.g-masonry`): **4** (1440) · **3** (820) · **2** (390) — якщо Figma хоче інакше, OPEN

---

## 8. Lucky Days (Case Study) — `lucky-days`

Figma: **Lucky Days** (Desktop / 820 / 390)

| # | Секція | id / клас | 1440 | 820 | 390 | Нотатки |
| --- | --- | --- | --- | --- | --- | --- |
| 8.1 | Cinematic hero | `.ld-hero` | [x] | [x] | [x] | structural |
| 8.2 | Intro | `.cs-intro` | [x] | [x] | [x] | |
| 8.3 | Creatives reel | `.cs-reel` | [x] | [x] | [x] | |
| 8.4 | Project meta | `.cs-meta-bar` | [x] | [x] | [x] | |
| 8.5 | 01 Problem | `#challenge` | [x] | [x] | [x] | |
| 8.6 | 02 GapMap findings | `#gapmap-findings` | [x] | [x] | [x] | |
| 8.7 | 03 AdTrace learnings | `#adtrace-learnings` | [x] | [x] | [x] | |
| 8.8 | 04 Creatives | `#creatives` | [x] | [x] | [x] | |
| 8.9 | 05 Results | `#results` | [x] | [x] | [x] | |
| 8.10 | CTA | `#book-demo` | [x] | [x] | [x] | |

---

## 9. Адаптивний дизайн (матриця)

Для **кожної** сторінки вище перевір окремо:

### 9.1 Desktop 1440

- [x] Перший viewport читається як одна композиція (не dashboard) — visual smoke
- [x] Відступи секцій — structural OK; pixel gaps vs Figma OPEN
- [x] Зображення: 0 upscaled soft imgs на Home @390 (naturalWidth check)
- [x] Header не overlap’ить hero content (smoke)

### 9.2 Tablet 820

- [x] Сітки → 1-col @≤991 (`how__cards` / `pricing__grid` / `bridge__cards` / `aud-grid`) — vs Figma Tablet OPEN
- [x] Burger з’являється
- [x] Таблиці: Home `.arch-table` stack (head hidden @≤820); AdTrace hooks 2-col @≤991; scroll wraps present
- [x] CTA не «в кашу» (smoke)

### 9.3 Mobile 390

- [x] Header 390 (burger + logo) працює
- [x] Hero typography live: h1 ~32px/800; subtitle ~15.7px — vs Figma OPEN
- [x] Full-width primary buttons (hero ~358px)
- [x] Lucky Days `.cs-reel__track` горизонтальний scroll @390 (scrollW>clientW)
- [x] Footer wordmark не ламає layout (390, no overflow)
- [x] Немає overflow / clipped text (scrollWidth)

### 9.4 Breakpoint sanity

- [x] Перехід ~1099px: nav → burger (1100 desktop, 1099 burger)
- [x] Media rules ~991 / ~767 / ~479 присутні в `responsive.css`
- [x] Stack smoke @991/820/767/390: grids 1-col; burger ≤1099; header 80→68→60; 0 overflow (vs Figma frames OPEN)

---

## 10. Контент, лінки, a11y

- [ ] Увесь copy збігається з Figma (заголовки, CTA labels)
- [x] Внутрішні лінки `.html` на Pages — HTTP 200
- [x] Mailto demo subject `Book a Demo Call` коректний
- [x] Focus states: browser outline на `.btn--purple` (`outline` visible)
- [x] Alt-тексти: decorative `alt=""` коректні (не missing attribute)
- [x] Active nav на правильній сторінці
- [x] Nested card `<footer>` → `aud-card__foot` / `at-brief__test` (a11y) — **deployed** live `/v2/`

---

## 11. Deploy / sync checklist

- [x] Live `/v2/` віддає CSS з `?v=` (global 9, header 10, footer 15, **home 100**, adtrace 45, responsive **3**)
- [x] Preview `gostellar-ai-v2` pushed (`1cc7174`)
- [x] Production `gostellarai` `/v2` pushed (`09df952`) — verified `responsive.css?v=3` + `.at-hero__desc .btn` full-width

### Visual smoke vs Figma refs (1440)

- [x] Home hero ≈ `home-01-hero.png` (phones fan cat-front, dual CTAs, stats bar) — live nav = product IA (Figma export sometimes shows old anchors)
- [x] Home How-it-works ≈ `home-how-works-user.png` (3 cards light/lime/dark + matrix labels)
- [x] Home bridge + product cards ≈ `home-03-bridge.png` (radar CTA + GapMap/AdTrace cards + lime CTAs)
- [x] Home case-spot ≈ `home-04-case-spot.png` (phone + impressions card + stats + quote + CTA)
- [x] GapMap hero ≈ `gapmap-01.png` (title gradient, phone floats, purple stats bar)
- [x] AdTrace hero ≈ `adtrace-01.png` (ADTRACE title, workspace mock, audit + run-time cards)
- [x] Gallery hero ≈ `gallery-01.png` (insight headline, dual CTAs, phone fan, purple facts bar)
- [x] Lucky Days hero ≈ `luckydays-01.png` (cinematic chips/roulette, 3 features, case intro)

### Design QA re-check (agent, 2026-12-14 · live /v2 @1440)

Composition / hierarchy / assets / CTAs vs refs: **PASS** на всіх 5 heroes + Home mid (how / bridge / cards).  
Метрики: Home h1 `64px/900/lh70`, header `80`, CTAs `56×12r` purple/lime.  
**Ще OPEN для human Design QA:** sub-pixel spacing, Figma frame-by-frame sign-off.

### Fonts fix (agent · 2026-12-15 · preview + /v2)

- Archivo: тільки **woff2** subsets (TTF catch-all прибрано — ламав метрики)
- Display: `font-variation-settings: "wdth" …, "wght" 900` + `font-synthesis: none`
- Home H1 @1440: **64/900 / wdth 62 / ls -0.07em / lh 70** — перший рядок **886px** (= Figma)
- How H2: **62/900 / wdth 75**; kickers IBM Plex Mono **500**
- Loaded: `Archivo-Variable-latin.woff2` + Plex Mono 400–700
- CSS cache: `global?v=12` `header?v=12` `home?v=102` (+ product/gallery/case bumps)

### Responsive visual smoke (agent · 820 / 390)

| Viewport | Header | Home h1 | Notes |
| --- | --- | --- | --- |
| 820 | 68 · burger · logo 140 | ~41.6px/900/wdth75 | CTAs stack; Archivo+Plex loaded; 0 overflow |
| 390 | 60 · sticky · burger | ~32px/900/wdth75 | subtitle ~15.7; how 27.3/900; caption mono 10.4/600 |

**Intentional ≤991 (AdTrace):** `.at-report` float hidden; `.at-hooks` → 2 cols (median/beat hidden). Vs Figma Tablet OPEN.  
**Fix (deployed):** `.at-hero__desc .btn` full-width @≤767 (`responsive.css?v=3`) — live verified **358px** @390.

### Type scale + stack metrics (agent · live Home · post font fix)

| VW | Header | H1 | H2 (how) | Subtitle | Grids |
| --- | --- | --- | --- | --- | --- |
| 1440 | 80 · nav · SVG logo 160 | 64px/900/wdth62/lh70 · line1 886px | 62px/900/wdth75 | 19px Archivo | how 3-col · pricing 3 · bridge 2 · aud 3 |
| 820 | 68 · burger · logo 140 | 41.6px/900/wdth75 | 52px/900/wdth75 | 16.3px | 1-col |
| 390 | 60 · burger · logo 140 | 32px/900/wdth75 | 27.3px/900/wdth75 | 15.7px | 1-col; 0 overflow |

Eyebrow/mono @1440: IBM Plex Mono 12px/500 · ls 2.4px · uppercase. Soft-img check @390: **0**.

---

## 12. Sign-off

| Роль | Ім’я | Дата | Вердикт |
| --- | --- | --- | --- |
| Design QA | | | Pass / Fail — потрібен human pixel sign-off |
| Dev QA | Agent | 2026-12-15 | Structural Pass · Fonts/header Pass · Visual composition Pass · Pixel OPEN |
| Client | | | Pass / Fail |

**Критичні відкриті пункти:**

1. Privacy / Terms — stubs (`will be published here`); на `gostellarai.com/privacy` теж 404 — потрібен контент від клієнта
2. Pixel-perfect vs Figma frames @1440/820/390 — human Design QA
3. GapMap hero float bleed (свідомо clipped через `overflow-x: clip`; скролу немає)

**Умова «100% готово»:** усі пункти секцій 0–11 = `[x]`, критичних `[!]` немає, client sign-off = Pass.
