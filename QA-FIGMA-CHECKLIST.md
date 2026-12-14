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
| Privacy / Terms content | FAIL | stubs («will be published here») |
| Pixel match Figma | OPEN | side-by-side з Figma frames ще потрібен |

**Критичні відкриті пункти**

1. `[!]` Privacy / Terms — placeholder, не фінальний контент
2. `[ ]` Ручний pixel-diff кожної секції з Figma Desktop / Tablet 820 / Mobile 390
3. `[!]` GapMap hero floats bleed за край (свідомо; скролу немає через `overflow-x: clip`)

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

- [ ] **Purple** (`btn--purple`) — fill, hover, radius ~12px
- [ ] **Lime** (`btn--lime`) — fill, dark text, hover
- [ ] **Outline** (`btn--outline`) — білий stroke, hover fill
- [ ] **Indigo** (`btn--indigo`) — product pages
- [ ] Розміри **md** / **sm** (висота, padding)
- [ ] Chevron variant (`pd-btn-chev` / `gs-chev`) там, де в Figma є `›`
- [ ] На mobile full-width CTA там, де в макеті 390

### 1.2 Colors / Typography (Figma: Colors / type)

- [ ] Токени збігаються з Figma swatches
- [ ] Display / H1 / H2 / body / mono / eyebrow як у макеті
- [ ] Letter-spacing і uppercase kickers

### 1.3 Icons / Logo

- [ ] Logo: `GoStellar` + lime `AI`
- [ ] Icons hydrate (`data-icon`, `js/components.js`)
- [ ] Matrix icons (opportunity / crowded / niche / ignore) на Home How

### 1.4 Animations (Figma: Animations)

- [ ] Переходи кнопок / hover без «шумної» анімації
- [ ] Mobile menu open/close
- [ ] Будь-які motion-спеки з Figma Animations — присутні або явно N/A

---

## 2. Header (усі сторінки)

Файли: `includes/header.php`, `css/header.css`

### Desktop 1440

- [ ] Висота бару ~80px, фон `#17161e`, purple hairline під баром
- [ ] Logo left · nav center · «Book a Demo» outline right
- [ ] Nav: Home · AdTrace · Gap Map · Creative Gallery · Case Study · Pricing
- [ ] Active link = lime + `aria-current`
- [ ] Pricing active при `#pricing` на Home

### Tablet 820 / Mobile 390

- [ ] Desktop nav ховається, є burger
- [ ] Mobile panel: усі лінки + lime «Book a Demo»
- [ ] Burger відкриває/закриває, `aria-expanded` коректний
- [ ] Sticky header на вузьких екранах (якщо так у Figma Header 390)

---

## 3. Footer (усі сторінки)

Файли: `includes/footer.php`, `css/footer.css`

- [ ] Logo + tagline «Evidence first, then the ads.»
- [ ] Columns: Solutions / Company / Contact
- [ ] Лінки ведуть на правильні сторінки / якорі
- [ ] Bar: © year · tags · [PRIVACY] · [TERMS]
- [ ] Великий wordmark PNG (`footer-wordmark.png`) — масштаб, bleed, без обрізання
- [ ] 820: 2-col / brand full-width
- [ ] 390: 1-col stack

---

## 4. Home — `index` / `/v2/`

Figma: **Home** (Desktop / 820 / 390)

| # | Секція | Клас / id | 1440 | 820 | 390 | Нотатки |
| --- | --- | --- | --- | --- | --- | --- |
| 4.1 | Hero | `.hero` | [ ] | [ ] | [ ] | eyebrow, title, accent, subtitle lime phrase, 2 CTA, phones stack, caption |
| 4.2 | Stats bar | `.stats` | [ ] | [ ] | [ ] | +30% / 50% / 2.5x + Lucky Days link |
| 4.3 | How it works | `#how-it-works` | [ ] | [ ] | [ ] | 3 cards (light / lime matrix / dark), pills, bridge banner |
| 4.4 | Product bridge | `.bridge` | [ ] | [ ] | [ ] | Gap Map + AdTrace cards |
| 4.5 | Deliverables | `#deliverables` | [ ] | [ ] | [ ] | table / architecture block |
| 4.6 | Case spot | `.case-spot` | [ ] | [ ] | [ ] | phone visual, quote, stats, CTA |
| 4.7 | Gap Map teaser | `#gapmap` | [ ] | [ ] | [ ] | themes, omap, CTA |
| 4.8 | AdTrace teaser | `#adtrace` | [ ] | [ ] | [ ] | reels, hooks table |
| 4.9 | AI Productions | `#ai-production` | [ ] | [ ] | [ ] | video + banners samples |
| 4.10 | Prod benefits | `.prod-benefits` | [ ] | [ ] | [ ] | 3 benefit rows |
| 4.11 | Pricing | `#pricing` | [ ] | [ ] | [ ] | Gap Map / AdTrace / Ad production cards + discuss CTA |
| 4.12 | Audiences | `#audiences` | [ ] | [ ] | [ ] | 6 role cards |
| 4.13 | Book demo | `#book-demo` | [ ] | [ ] | [ ] | copy + collage visual + CTA |

**Home cross-checks**

- [ ] Hero phones = Figma assets (cat / slots / tiger), порядок шарів
- [ ] Demo collage без зайвих orb’ів (якщо їх немає в макеті)
- [ ] Якорі `#how-it-works`, `#pricing`, `#book-demo` скролять правильно

---

## 5. AdTrace — `adtrace`

Figma: **AdTrace** (Desktop / 820 / 390)

| # | Секція | id / клас | 1440 | 820 | 390 | Нотатки |
| --- | --- | --- | --- | --- | --- | --- |
| 5.1 | Hero + workspace UI | `.at-hero` | [ ] | [ ] | [ ] | AD/TRACE title, CTAs, mock UI |
| 5.2 | How the AI works | `#how-it-works` | [ ] | [ ] | [ ] | 5 steps |
| 5.3 | What you get | `#what-you-get` | [ ] | [ ] | [ ] | 10 chapters list |
| 5.4 | The market | `#the-market` | [ ] | [ ] | [ ] | share / formats / tone |
| 5.5 | What has lasted | `#what-has-lasted` | [ ] | [ ] | [ ] | longest-running creatives |
| 5.6 | Opening hooks | `#opening-hooks` | [ ] | [ ] | [ ] | hooks table |
| 5.7 | Creative anatomy | `#creative-anatomy` | [ ] | [ ] | [ ] | Hook/Copy/Funnel/Offer + swipe board |
| 5.8 | Briefs | `#briefs` | [ ] | [ ] | [ ] | 5 briefs |
| 5.9 | Video structure | `.at-video` | [ ] | [ ] | [ ] | timeline 0–25s |
| 5.10 | Ads created | `#ads-created` | [ ] | [ ] | [ ] | gallery strip |
| 5.11 | Pricing CTA | `#pricing` / `.at-price` | [ ] | [ ] | [ ] | $900 card, lime CTA |

---

## 6. Gap Map — `gapmap`

Figma: **GapMap** (Desktop / 820 / 390)

| # | Секція | id / клас | 1440 | 820 | 390 | Нотатки |
| --- | --- | --- | --- | --- | --- | --- |
| 6.1 | Hero | `.gm-hero` | [ ] | [ ] | [ ] | collage, title, CTAs |
| 6.2 | Stats | `.pd-stats` | [ ] | [ ] | [ ] | sample run numbers |
| 6.3 | How it works | `#how-it-works` | [ ] | [ ] | [ ] | steps / process |
| 6.4 | Customers ask | `#customers` | [ ] | [ ] | [ ] | themes / quotes |
| 6.5 | Findings | `#findings` | [ ] | [ ] | [ ] | findings grid |
| 6.6 | Mid CTA | `#order` | [ ] | [ ] | [ ] | Order GapMap |
| 6.7 | Where the gap is | `#where-the-gap-is` | [ ] | [ ] | [ ] | map / opportunities |
| 6.8 | Final CTA | `.pd-final` | [ ] | [ ] | [ ] | closing CTAs / price |

---

## 7. Creative Gallery — `creative-gallery`

Figma: **Creative Gallery** (Desktop / 820 / 390)

| # | Секція | id / клас | 1440 | 820 | 390 | Нотатки |
| --- | --- | --- | --- | --- | --- | --- |
| 7.1 | Hero + fan | `.g-hero` | [ ] | [ ] | [ ] | copy, CTAs, fan image |
| 7.2 | Facts | `.g-facts` | [ ] | [ ] | [ ] | 1 / 1 / 100s + case link |
| 7.3 | Gallery grid | `#gallery` | [ ] | [ ] | [ ] | filters + masonry |
| 7.4 | Final CTA | `#book-demo` / `.g-cta` | [ ] | [ ] | [ ] | stack phones + buttons |

**Gallery behavior**

- [ ] Фільтри тем працюють (All / Fast / Licensed / No drama / Canadian / Slots…)
- [ ] Counters на чіпах коректні
- [ ] Empty state, якщо фільтр без карток
- [ ] 820: 2 колонки · 390: 1 колонка

---

## 8. Lucky Days (Case Study) — `lucky-days`

Figma: **Lucky Days** (Desktop / 820 / 390)

| # | Секція | id / клас | 1440 | 820 | 390 | Нотатки |
| --- | --- | --- | --- | --- | --- | --- |
| 8.1 | Cinematic hero | `.ld-hero` | [ ] | [ ] | [ ] | chips/dice/wheel deco, title, features |
| 8.2 | Intro | `.cs-intro` | [ ] | [ ] | [ ] | meta, headline, lead |
| 8.3 | Creatives reel | `.cs-reel` | [ ] | [ ] | [ ] | horizontal reel |
| 8.4 | Project meta | `.cs-meta-bar` | [ ] | [ ] | [ ] | client / vertical / window… |
| 8.5 | 01 Problem | `#challenge` | [ ] | [ ] | [ ] | copy + paid bars |
| 8.6 | 02 GapMap findings | `#gapmap-findings` | [ ] | [ ] | [ ] | 3 theme cards |
| 8.7 | 03 AdTrace learnings | `#adtrace-learnings` | [ ] | [ ] | [ ] | compare columns |
| 8.8 | 04 Creatives | `#creatives` | [ ] | [ ] | [ ] | strip + gallery CTA |
| 8.9 | 05 Results | `#results` | [ ] | [ ] | [ ] | +30% / 50% / 2.5x |
| 8.10 | CTA | `#book-demo` | [ ] | [ ] | [ ] | Book demo / Order GapMap |

---

## 9. Адаптивний дизайн (матриця)

Для **кожної** сторінки вище перевір окремо:

### 9.1 Desktop 1440

- [ ] Перший viewport = композиція з Figma (не «зламаний» dashboard)
- [ ] Відступи секцій / міжблочні gaps
- [ ] Зображення не розмиті, правильний crop
- [ ] Header не overlap’ить hero content

### 9.2 Tablet 820

- [ ] Сітки 2→1 або як у Figma Tablet frame
- [ ] Burger з’являється там, де в макеті
- [ ] Таблиці: scroll або stack без обрізання тексту
- [ ] CTA не стискаються «в кашу»

### 9.3 Mobile 390

- [ ] Header 390 (burger + logo) як у Figma
- [ ] Hero typography scale
- [ ] Full-width primary buttons
- [ ] Галереї / reels скроляться горизонтально, якщо так у макеті
- [ ] Footer wordmark не ламає layout
- [ ] Немає overflow / clipped text

### 9.4 Breakpoint sanity

- [ ] Перехід ~1099px: nav → burger
- [ ] Перехід ~991px: основні multi-col → stack
- [ ] Перехід ~767px: typography / stats / filters mobile rules
- [ ] Перехід ~479px: дрібні кнопки/чіпи

---

## 10. Контент, лінки, a11y

- [ ] Увесь copy збігається з Figma (заголовки, CTA labels)
- [ ] Внутрішні лінки `.html` на Pages / `.php` локально — працюють
- [ ] Mailto demo / order subjects коректні
- [ ] Focus states на кнопках і nav
- [ ] Alt-тексти на ключових зображеннях (де є в макеті/контенті)
- [ ] Active nav на правильній сторінці

---

## 11. Deploy / sync checklist

- [ ] Зміни в PHP includes відображені в статичному білді
- [ ] `https://www.gostellarai.com/v2/` віддає свіжі CSS (`?v=` актуальний)
- [ ] Preview Pages теж оновлений (якщо користуєтесь)
- [ ] Після фіксів: `php tools/build-static.php` → push `gostellarai` `/v2` + `gostellar-ai-v2`

---

## 12. Sign-off

| Роль | Ім’я | Дата | Вердикт |
| --- | --- | --- | --- |
| Design QA | | | Pass / Fail |
| Dev QA | | | Pass / Fail |
| Client | | | Pass / Fail |

**Критичні відкриті баги (якщо є):**

1. …
2. …
3. …

**Умова «100% готово»:** усі пункти секцій 0–11 = `[x]`, критичних `[!]` немає, client sign-off = Pass.
