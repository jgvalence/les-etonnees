const banner = document.querySelector('.flash-banner')
const closeBtn = banner?.querySelector('.flash-banner__close')

if (banner && closeBtn) {
  closeBtn.addEventListener('click', () => {
    banner.setAttribute('hidden', '')
    // Remember dismissal for the session
    try { sessionStorage.setItem('flash-dismissed', '1') } catch (_) {}
  })

  // Don't re-show if already dismissed this session
  try {
    if (sessionStorage.getItem('flash-dismissed')) {
      banner.setAttribute('hidden', '')
    }
  } catch (_) {}
}
