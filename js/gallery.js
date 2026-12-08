(function () {
  var grid = document.getElementById('gallery-grid')
  if (!grid) return

  var cards = Array.prototype.slice.call(grid.querySelectorAll('.g-card'))
  var chips = Array.prototype.slice.call(document.querySelectorAll('.g-chip'))
  var empty = document.getElementById('gallery-empty')

  function themesOf(card) {
    return (card.getAttribute('data-themes') || '').split(/\s+/).filter(Boolean)
  }

  function matches(card, filter) {
    return filter === 'all' || themesOf(card).indexOf(filter) !== -1
  }

  // Fill the counters on the chips
  chips.forEach(function (chip) {
    var filter = chip.getAttribute('data-filter')
    var n = cards.filter(function (c) {
      return matches(c, filter)
    }).length
    var badge = chip.querySelector('.g-chip__n')
    if (badge) badge.textContent = String(n)
  })

  function apply(filter) {
    var shown = 0
    cards.forEach(function (card) {
      var ok = matches(card, filter)
      card.hidden = !ok
      if (ok) shown += 1
    })
    if (empty) empty.hidden = shown !== 0
  }

  chips.forEach(function (chip) {
    chip.addEventListener('click', function () {
      chips.forEach(function (c) {
        var active = c === chip
        c.classList.toggle('is-active', active)
        c.setAttribute('aria-pressed', active ? 'true' : 'false')
      })
      apply(chip.getAttribute('data-filter'))
    })
  })
})()
