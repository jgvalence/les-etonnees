const carousel = document.querySelector('.gallery-carousel')
if (!carousel) return  // nothing to do on pages without a gallery

const track  = carousel.querySelector('.gallery-carousel__track')
const slides = carousel.querySelectorAll('.gallery-carousel__slide')
const dots   = carousel.querySelectorAll('.gallery-carousel__dot')
const prev   = carousel.querySelector('.gallery-carousel__prev')
const next   = carousel.querySelector('.gallery-carousel__next')

let current = 0
let timer   = null

const goTo = (index) => {
  slides[current].setAttribute('aria-hidden', 'true')
  dots[current].setAttribute('aria-selected', 'false')
  dots[current].tabIndex = -1

  current = (index + slides.length) % slides.length

  track.style.transform = `translateX(-${current * 100}%)`
  slides[current].removeAttribute('aria-hidden')
  dots[current].setAttribute('aria-selected', 'true')
  dots[current].tabIndex = 0
}

const startAuto = () => {
  timer = setInterval(() => goTo(current + 1), 5000)
}

const stopAuto = () => clearInterval(timer)

prev?.addEventListener('click', () => { stopAuto(); goTo(current - 1); startAuto() })
next?.addEventListener('click', () => { stopAuto(); goTo(current + 1); startAuto() })

dots.forEach((dot, i) => {
  dot.addEventListener('click', () => { stopAuto(); goTo(i); startAuto() })
})

// Pause on hover/focus — respects reduced motion
const motionOk = !window.matchMedia('(prefers-reduced-motion: reduce)').matches
if (motionOk) {
  carousel.addEventListener('mouseenter', stopAuto)
  carousel.addEventListener('mouseleave', startAuto)
  carousel.addEventListener('focusin', stopAuto)
  carousel.addEventListener('focusout', startAuto)
  startAuto()
}

// Swipe support
let startX = 0
carousel.addEventListener('touchstart', (e) => { startX = e.touches[0].clientX }, { passive: true })
carousel.addEventListener('touchend', (e) => {
  const diff = startX - e.changedTouches[0].clientX
  if (Math.abs(diff) > 50) goTo(current + (diff > 0 ? 1 : -1))
}, { passive: true })
