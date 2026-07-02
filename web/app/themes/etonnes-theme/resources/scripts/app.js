import Alpine from 'alpinejs';

Alpine.data('nav', () => ({
  open: false,

  toggle() {
    this.open = !this.open;
    document.body.style.overflow = this.open ? 'hidden' : '';
  },

  close() {
    this.open = false;
    document.body.style.overflow = '';
  },
}));

Alpine.data('gallery', (count = 1) => ({
  current: 0,
  total: count,

  prev() {
    this.current = (this.current - 1 + this.total) % this.total;
  },

  next() {
    this.current = (this.current + 1) % this.total;
  },

  goTo(index) {
    this.current = index;
  },

  trackStyle() {
    return { transform: `translateX(-${this.current * 100}%)` };
  },
}));

Alpine.data('partners', (total, perPage = 4) => ({
  offset: 0,

  get canPrev() { return this.offset > 0; },
  get canNext() { return this.offset < total - perPage; },

  prev() { if (this.canPrev) this.offset--; },
  next() { if (this.canNext) this.offset++; },

  trackStyle() {
    return { transform: `translateX(-${this.offset * (100 / perPage)}%)` };
  },
}));

// FullCalendar lazy-loaded only on the calendar page
if (document.getElementById('etonnes-calendar')) {
  Promise.all([
    import('@fullcalendar/core'),
    import('@fullcalendar/daygrid'),
    import('@fullcalendar/core/locales/fr'),
  ]).then(([{ Calendar }, { default: dayGridPlugin }, { default: frLocale }]) => {
    const el = document.getElementById('etonnes-calendar');
    const cal = new Calendar(el, {
      plugins: [dayGridPlugin],
      initialView: 'dayGridMonth',
      locale: frLocale,
      events: JSON.parse(el.dataset.events || '[]'),
      eventClick({ event, jsEvent }) {
        if (event.url) {
          jsEvent.preventDefault();
          window.location.href = event.url;
        }
      },
    });
    cal.render();
  });
}

Alpine.start();
