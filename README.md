# GoStellar AI — `/v2` (vanilla HTML/CSS/JS)

Простий статичний лендінг під додатковий шлях на домені:

`https://gostellarai.com/v2/`

## Структура

```text
/
├── index.html              # Home
├── gapmap.html
├── adtrace.html
├── creative-gallery.html
├── lucky-days.html
├── css/
│   ├── tokens.css
│   ├── global.css
│   ├── header.css
│   ├── footer.css
│   ├── home.css
│   └── page.css
├── js/
│   └── site.js             # header/footer + mobile menu
└── assets/
    ├── images/             # експорт з Figma
    └── icons/
```

## Локальний перегляд

З кореня проєкту:

```bash
python3 -m http.server 5173
```

Потім відкрий: [http://localhost:5173/](http://localhost:5173/)

Або просто відкрий `index.html` у браузері.

## Деплой на gostellarai.com/v2

Завантаж увесь вміст цієї папки в директорію `/v2` на хостингу:

- `/v2/index.html`
- `/v2/css/...`
- `/v2/js/...`
- `/v2/assets/...`

## Примітка

На `gostellarai.com/v2` зараз уже є інша Creative Services сторінка. Перед деплоєм узгодь, чи цей білд **замінює** її, чи потрібен інший шлях (наприклад `/v3`).
