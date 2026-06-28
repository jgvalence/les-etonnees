/**
 * Main entry point — loaded on every page.
 * Heavy features (calendar, carousel) are lazy-loaded per page.
 */

import './modules/burger-menu'
import './modules/flash-banner'
import './modules/gallery-carousel'

// Calendar only loads on the calendar page
const calendarEl = document.getElementById('etonnes-calendar')
if (calendarEl) {
  import('./modules/calendar').then(({ init }) => init(calendarEl))
}
