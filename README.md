# GoStellar AI — `/v2` (PHP + CSS/JS)

Лендінг під шлях на домені:

`https://gostellarai.com/v2/`

## Структура

```text
/
├── index.php                 # Home
├── gapmap.php
├── adtrace.php
├── creative-gallery.php
├── lucky-days.php
├── includes/
│   ├── config.php            # nav, URLs, helpers
│   ├── tokens.php            # color/layout token map (sync with css/tokens.css)
│   ├── buttons.php           # gs_btn() / gs_btn_pair()
│   ├── animations.php        # data-anim helpers
│   ├── head.php
│   ├── header.php            # shared header
│   ├── footer.php            # shared footer
│   └── scripts.php
├── css/                      # tokens + page styles
├── js/
│   ├── site.js               # mobile menu + hydrate
│   ├── components.js
│   └── gallery.js
└── assets/
```

Старі `*.html` редіректять на відповідні `*.php` (і через `.htaccess`).

## Локальний перегляд

Потрібен PHP 8+:

```bash
php -S 127.0.0.1:8765 -t .
```

Відкрий: [http://127.0.0.1:8765/](http://127.0.0.1:8765/)

## Перевикористовувані компоненти

```php
<?php
$page_key = 'gapmap';
$page_title = 'GapMap — GoStellar AI';
$page_styles = ['product.css', 'gapmap.css'];
require __DIR__ . '/includes/head.php';
?>
<body class="pd page-gapmap">
<?php require __DIR__ . '/includes/header.php'; ?>
<main>
  <?= gs_btn('Order GapMap', 'index.php#book-demo', ['variant' => 'indigo', 'chev' => true]) ?>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
<?php require __DIR__ . '/includes/scripts.php'; ?>
</body>
</html>
```

Кольори й типографіка — у `css/tokens.css` (дзеркало в `includes/tokens.php`).

Якщо сайт лежить не в корені (наприклад `/v2`), вистав у `includes/config.php`:

```php
define('GS_BASE', '/v2');
```

## Статичний білд (GitHub Pages)

`gostellarai.com` на GitHub Pages — PHP там не виконується. Для деплою:

```bash
php tools/build-static.php
```

Отримаєш `dist/` зі статичними `.html` + `css` / `js` / `assets`.

- Preview: https://chackorbit.github.io/gostellar-ai-v2/
- Production path: https://www.gostellarai.com/v2/

Локально з PHP зручніше (`*.php` + `includes/`). Перед пушем на Pages завжди ганяй `build-static.php` і оновлюй кореневі `.html`.
