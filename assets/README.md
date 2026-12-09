# Assets from Figma

## Hero phones (Home)

| File | Source in Figma dump | Role |
|------|----------------------|------|
| `images/hero/phone-front-cat.png` | cat in sunglasses / bathrobe | Center phone |
| `images/hero/phone-back-slots.png` | Lucky Days slots / golden sphere | Left back phone |
| `images/hero/phone-back-tiger.png` | woman in green with white tiger | Right back phone |

## Full Figma image dump

All images pulled from the open Figma prototype CDN live in:

`assets/images/figma/`

Use these for Creative gallery, Lucky Days, GapMap, AdTrace sections.

## Icons

SVG sources live in `icons/` (traced from the Figma screenshots). UI icons use
`currentColor`; brand icons keep their brand colors. They are embedded into
`js/components.js` by `node tools/build-icons.mjs` — re-run it after editing an icon.
Use them via `<span data-icon="name"></span>` (auto-hydrated) or `GS.icon('name')`.

| File | Used for |
|------|----------|
| `icon-sparkle.svg` | "AI Reads" label |
| `icon-chart.svg` | "AI Analyses" label (bars are cut out, so they show the card color) |
| `icon-check-lime.svg` | Lime check inside check pills |
| `brand-youtube.svg`, `brand-google.svg`, `brand-reddit.svg`, `brand-social.svg`, `brand-amazon.svg` | Source pills (How it works) |
| `matrix-opportunity.svg`, `matrix-crowded.svg`, `matrix-niche.svg`, `matrix-ignore.svg` | Opportunity matrix cells |
| `icon-lightning.svg`, `icon-shield-check.svg`, `icon-star.svg` | Lucky Days features / themes |
| `icon-chevron-right.svg`, `icon-arrow-right.svg`, `icon-check.svg` | Links, CTAs, check lists |

## Fonts (from Figma file — local)

Files live in `assets/fonts/` and are declared in `css/fonts.css` (imported by `global.css`).
No Google Fonts CDN.

- **Archivo** `[wdth,wght]` — UI / headlines (`Archivo-Variable-*.woff2` + source `Archivo[wdth,wght].ttf`)
- **IBM Plex Mono** 400 / 500 / 600 / 700 — eyebrows / captions / pills
