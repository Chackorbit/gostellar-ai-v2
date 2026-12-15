(function () {
  /* Mobile menu — header/footer render from PHP includes (or static HTML build) */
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

  /* Pricing hash → active Pricing nav on home */
  function syncPricingActive() {
    if (!header) return
    var file = (window.location.pathname.split('/').pop() || 'index.php').toLowerCase()
    var isHome =
      file === '' ||
      file === 'index' ||
      file === 'index.php' ||
      file === 'index.html'
    if (!isHome) return
    var pricing = window.location.hash === '#pricing'
    header.querySelectorAll('.header__link, .header__mobile-link').forEach(function (link) {
      var href = link.getAttribute('href') || ''
      var isPricing = href.indexOf('#pricing') !== -1
      var label = (link.textContent || '').trim()
      if (isPricing) {
        link.classList.toggle('is-active', pricing)
        if (pricing) link.setAttribute('aria-current', 'page')
        else link.removeAttribute('aria-current')
      } else if (label === 'Home') {
        link.classList.toggle('is-active', !pricing)
        if (!pricing) link.setAttribute('aria-current', 'page')
        else {
          link.classList.remove('is-active')
          link.removeAttribute('aria-current')
        }
      }
    })
  }

  syncPricingActive()
  window.addEventListener('hashchange', syncPricingActive)
})()
