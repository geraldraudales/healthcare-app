import { createApp } from 'vue';
import DailyScheduleApp from './DailyScheduleApp.vue';

export function mountDailySchedule() {
  const el = document.getElementById('daily-schedule-app'); 
  if (el) {
    const props = {
      userId: el.getAttribute('data-user-id'),
      date: el.getAttribute('data-date'),
      apiUrl: el.getAttribute('data-api-url')
    };
    createApp(DailyScheduleApp, props).mount(el);
  }
}