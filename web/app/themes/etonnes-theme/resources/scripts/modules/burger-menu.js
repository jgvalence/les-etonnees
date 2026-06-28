const burger = document.querySelector('.site-header__burger')
const nav    = document.querySelector('#primary-navigation')

if (burger && nav) {
  burger.addEventListener('click', () => {
    const expanded = burger.getAttribute('aria-expanded') === 'true'
    burger.setAttribute('aria-expanded', String(!expanded))
    burger.setAttribute('aria-label', expanded ? 'Ouvrir le menu' : 'Fermer le menu')
    nav.classList.toggle('is-open', !expanded)
  })

  // Close on Escape
  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && nav.classList.contains('is-open')) {
      burger.setAttribute('aria-expanded', 'false')
      nav.classList.remove('is-open')
      burger.focus()
    }
  })
}
