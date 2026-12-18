(function () {
  var chips = Array.prototype.slice.call(document.querySelectorAll('.g-chip'))
  if (!chips.length) return

  var tops = Array.prototype.slice.call(document.querySelectorAll('.g-topcard'))
  var blocks = Array.prototype.slice.call(document.querySelectorAll('[data-kind]')).filter(function (el) {
    return !el.classList.contains('g-topcard')
  })
  var empty = document.getElementById('gallery-empty')

  function apply(filter) {
    var shown = 0
    tops.forEach(function (card) {
      var ok = filter === 'all' || card.getAttribute('data-kind') === filter
      card.hidden = !ok
      if (ok) shown += 1
    })
    blocks.forEach(function (block) {
      var kind = block.getAttribute('data-kind')
      block.hidden = !(filter === 'all' || kind === filter)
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
