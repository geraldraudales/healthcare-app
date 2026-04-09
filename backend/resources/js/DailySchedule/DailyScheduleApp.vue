<script setup lang="ts">
import { ref, onMounted } from 'vue';
import AppointmentStatusBadge from '../components/AppointmentStatusBadge.vue';

const props = defineProps(['userId', 'date', 'apiUrl']);
const appointments = ref([]);
const isLoading = ref(true);
const error = ref('');

const loadData = async () => {
  try {
    isLoading.value = true;
    error.value = '';
    const response = await fetch(props.apiUrl);

    if (!response.ok) throw new Error(`HTTP ${response.status}`);

    const data = await response.json();
    console.log("Datos recibidos de Laravel:", data);

    appointments.value = Array.isArray(data) ? data : [];

  } catch (err) {
    console.error("Error cargando citas:", err);
    error.value = 'No se pudieron cargar las citas.';
  } finally {
    isLoading.value = false;
  }
};

onMounted(loadData);

const formatTime = (iso: string) => {
  if (!iso) return "--:--";
  return new Date(iso).toLocaleTimeString('en-US', { hour: '2-digit', minute: '2-digit' });
};
</script>

<template>
  <div class="app-container">
    <div class="schedule-card">
      <header class="schedule-header">
        <h3 class="title">Daily Schedule</h3>
        <p class="date-badge">
          {{ new Date(date + 'T00:00:00').toLocaleDateString('en-US', { month: 'long', day: 'numeric', year: 'numeric' }) }}
        </p>
      </header>

      <div class="schedule-body">

        <div v-if="isLoading" class="loading">Loading clinical data...</div>

        <div v-else-if="error" class="error-msg">{{ error }}</div>

        <div v-else-if="appointments.length === 0" class="empty-msg">
          No hay citas para hoy.
        </div>


        <div v-for="appt in appointments" :key="appt.id" class="appointment-item">
          <div class="time-section">
            <span class="time-text">{{ formatTime(appt.time) }}</span>
          </div>

          <div class="info-section">
            <h4 class="patient-name">{{ appt.patient }}</h4>
            <span class="service-type">{{ appt.type }}</span>
          </div>

          <div class="status-section">

            <AppointmentStatusBadge
              :status="appt.status"
              :appointment-time="String(appt.time ?? '')"
            />
          </div>
        </div>

      </div>
    </div>
  </div>
</template>

<style scoped>
.app-container {
  display: flex;
  justify-content: center;
  padding: 2rem 1rem;
  background-color: #f1f5f9;
  min-height: 100vh;
}
.schedule-card {
  width: 100%;
  max-width: 600px;
  background: white;
  border-radius: 20px;
  box-shadow: 0 10px 25px rgba(0,0,0,0.1);
  overflow: hidden;
}
.schedule-header {
  background: #1e293b;
  color: white;
  padding: 1.5rem;
  border-bottom: 4px solid #3b82f6;
}
.appointment-item {
  display: grid;
  grid-template-columns: 80px 1fr auto;
  align-items: center;
  padding: 1rem 1.5rem;
  border-bottom: 1px solid #e2e8f0;
}
.patient-name { margin: 0; font-weight: 600; color: #0f172a; }
.service-type { font-size: 0.8rem; color: #64748b; }
.time-text { font-weight: bold; color: #3b82f6; }
.loading, .empty-msg { padding: 2rem; text-align: center; color: #64748b; }
.error-msg { padding: 2rem; text-align: center; color: #ef4444; }
</style>
