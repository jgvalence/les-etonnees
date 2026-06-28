/**
 * Calendar module — lazy-loaded only on the calendar page.
 * Uses FullCalendar (install: npm install @fullcalendar/core @fullcalendar/daygrid @fullcalendar/list)
 * Docs: https://fullcalendar.io/
 */

export async function init(el) {
  const [{ Calendar }, { default: dayGridPlugin }, { default: listPlugin }] = await Promise.all([
    import('@fullcalendar/core'),
    import('@fullcalendar/daygrid'),
    import('@fullcalendar/list'),
  ])

  const eventsUrl    = el.dataset.eventsUrl
  const workshopsUrl = el.dataset.workshopsUrl

  // Fetch events and workshops from the REST API
  const [eventsRes, workshopsRes] = await Promise.all([
    fetch(eventsUrl).then(r => r.json()),
    fetch(workshopsUrl).then(r => r.json()),
  ])

  const toFcEvent = (post) => ({
    id:    post.id,
    title: post.title?.rendered || '',
    url:   post.link,
    start: post.meta?._etonnes_event_start || post.meta?._etonnes_workshop_schedule,
  })

  const cal = new Calendar(el, {
    plugins:      [dayGridPlugin, listPlugin],
    locale:       'fr',
    initialView:  'dayGridMonth',
    headerToolbar: {
      left:   'prev,next today',
      center: 'title',
      right:  'dayGridMonth,listWeek',
    },
    buttonText: {
      today:    'Aujourd\'hui',
      month:    'Mois',
      list:     'Liste',
    },
    events: [
      ...eventsRes.map(toFcEvent),
      ...workshopsRes.map(toFcEvent),
    ],
    // Open event in same tab
    eventClick(info) {
      info.jsEvent.preventDefault()
      if (info.event.url) window.location.href = info.event.url
    },
  })

  cal.render()
}
