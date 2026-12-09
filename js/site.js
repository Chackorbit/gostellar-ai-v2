(function () {
  var year = new Date().getFullYear()

  /* Header links match the Figma frame: How it works, Ad samples, Results, Pricing */
  var NAV = [
    { key: 'how', label: 'How it works', href: 'index.html#how-it-works' },
    { key: 'samples', label: 'Ad samples', href: 'creative-gallery.html' },
    { key: 'results', label: 'Results', href: 'lucky-days.html' },
    { key: 'pricing', label: 'Pricing', href: 'index.html#pricing' }
  ]

  function currentKey() {
    var file = (window.location.pathname.split('/').pop() || 'index.html').toLowerCase()
    if (file === 'creative-gallery.html') return 'samples'
    if (file === 'lucky-days.html') return 'results'
    if ((file === '' || file === 'index.html') && window.location.hash === '#pricing') return 'pricing'
    return ''
  }

  function navLinks(cls, active) {
    return NAV.map(function (item) {
      var isActive = item.key === active && active !== ''
      return (
        '<a class="' + cls + (isActive ? ' is-active' : '') + '" href="' + item.href + '"' +
        (isActive ? ' aria-current="page"' : '') + '>' + item.label + '</a>'
      )
    }).join('')
  }

  function headerHTML() {
    var active = currentKey()
    return (
      '<header class="header" id="site-header">' +
      '  <div class="container header__inner">' +
      '    <a class="logo" href="index.html" aria-label="GoStellar AI home">GoStellar<span class="logo__ai">AI</span></a>' +
      '    <nav class="header__nav" aria-label="Primary">' +
      navLinks('header__link', active) +
      '    </nav>' +
      '    <div class="header__actions">' +
      '      <a class="btn btn--outline btn--sm header__demo" href="index.html#book-demo">Book a Demo</a>' +
      '      <button class="header__burger" type="button" aria-label="Open menu" aria-expanded="false" data-menu-toggle>' +
      '        <span></span><span></span><span></span>' +
      '      </button>' +
      '    </div>' +
      '  </div>' +
      '  <div class="header__mobile">' +
      navLinks('header__mobile-link', active) +
      '    <a class="btn btn--lime btn--md" href="index.html#book-demo">Book a Demo</a>' +
      '  </div>' +
      '</header>'
    )
  }

  function footerHTML() {
    return (
      '<footer class="footer">' +
      '  <div class="container footer__top">' +
      '    <div class="footer__brand">' +
      '      <a class="logo" href="index.html" aria-label="GoStellar AI home">GoStellar<span class="logo__ai">AI</span></a>' +
      '      <p class="footer__tagline">Evidence first, then the ads.</p>' +
      '    </div>' +
      '    <div class="footer__cols">' +
      '      <div>' +
      '        <h3 class="footer__col-title">Solutions</h3>' +
      '        <ul class="footer__list">' +
      '          <li><a href="gapmap.html">Gap Map</a></li>' +
      '          <li><a href="adtrace.html">AdTrace</a></li>' +
      '          <li><a href="creative-gallery.html">Ad production</a></li>' +
      '        </ul>' +
      '      </div>' +
      '      <div>' +
      '        <h3 class="footer__col-title">Company</h3>' +
      '        <ul class="footer__list">' +
      '          <li><a href="index.html#how-it-works">How it works</a></li>' +
      '          <li><a href="lucky-days.html">Case study</a></li>' +
      '          <li><a href="index.html#pricing">Pricing</a></li>' +
      '        </ul>' +
      '      </div>' +
      '      <div>' +
      '        <h3 class="footer__col-title">Contact</h3>' +
      '        <ul class="footer__list">' +
      '          <li><a href="mailto:info@gostellarai.com">info@gostellarai.com</a></li>' +
      '        </ul>' +
      '      </div>' +
      '    </div>' +
      '  </div>' +
      '  <div class="container">' +
      '    <div class="footer__bar">' +
      '      <p class="footer__copy">© ' + year + ' GOSTELLARAI</p>' +
      '      <p class="footer__tags">AI ANALYTICS · AI PRODUCTION · PROPRIETARY AI TECH</p>' +
      '      <p class="footer__legal"><a href="privacy.html">PRIVACY</a> · <a href="terms.html">TERMS</a></p>' +
      '    </div>' +
      '  </div>' +
      '  <div class="footer__mark" aria-hidden="true">' +
      '    <span class="footer__word">GoStellar<em>AI</em></span>' +
      '    <span class="footer__pill footer__pill--lime">Hook Attention</span>' +
      '    <span class="footer__pill footer__pill--white">Engage Interest</span>' +
      '    <span class="footer__pill footer__pill--purple">Convert Sales</span>' +
      '  </div>' +
      '</footer>'
    )
  }

  var headerMount = document.getElementById('header-mount')
  var footerMount = document.getElementById('footer-mount')

  if (headerMount) headerMount.outerHTML = headerHTML()
  if (footerMount) footerMount.outerHTML = footerHTML()

  if (window.GS) window.GS.hydrate(document)

  var header = document.getElementById('site-header')
  var toggle = document.querySelector('[data-menu-toggle]')

  if (header && toggle) {
    toggle.addEventListener('click', function () {
      var open = header.classList.toggle('is-open')
      toggle.setAttribute('aria-expanded', open ? 'true' : 'false')
      toggle.setAttribute('aria-label', open ? 'Close menu' : 'Open menu')
    })

    header.querySelectorAll('.header__mobile a').forEach(function (link) {
      link.addEventListener('click', function () {
        header.classList.remove('is-open')
        toggle.setAttribute('aria-expanded', 'false')
        toggle.setAttribute('aria-label', 'Open menu')
      })
    })
  }
})()
