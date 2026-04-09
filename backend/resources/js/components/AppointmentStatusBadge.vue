<script setup lang="ts">
import { computed } from 'vue';

const props = withDefaults(defineProps<{
  status: 'scheduled' | 'checked-in' | 'in-progress' | 'completed' | 'cancelled' | 'no-show';
  appointmentTime: string;
  compact?: boolean;
}>(), { compact: false });

const emit = defineEmits(['click']);

const displayLabel = computed(() => {
  const labels: Record<string, string> = {
    'scheduled': 'Scheduled', 'checked-in': 'Checked In', 'in-progress': 'In Progress',
    'completed': 'Completed', 'cancelled': 'Cancelled', 'no-show': 'No Show'
  };
  let text = labels[props.status];

  // Lógica "Soon" (Instrucción técnica)
  if (props.status === 'scheduled') {
    const diff = (new Date(props.appointmentTime).getTime() - Date.now()) / 60000;
    if (diff > 0 && diff <= 15) text += ' - Soon';
  }
  return text;
});
</script>

<template>
  <div 
    role="status" 
    :class="['status-badge', `status--${status}`, { 'is-compact': compact }]"
    @click="emit('click', status)"
  >
    <span v-if="compact" class="dot" :title="displayLabel"></span>
    <span v-else class="text">{{ displayLabel }}</span>
  </div>
</template>

<style scoped>
.status-badge {
  display: inline-flex;
  align-items: center;
  padding: 4px 12px;
  border-radius: 20px;
  font-size: 0.75rem;
  font-weight: 700;
  text-transform: uppercase;
  letter-spacing: 0.5px;
  cursor: pointer;
  transition: all 0.2s ease;
}

/* Colores por Estatus - Requisito del Proyecto */
.status--scheduled { background-color: #3b82f6; color: white; }   /* Azul */
.status--checked-in { background-color: #f59e0b; color: white; }  /* Naranja */
.status--in-progress { background-color: #8b5cf6; color: white; } /* Púrpura */
.status--completed { background-color: #10b981; color: white; }   /* Verde */
.status--cancelled { background-color: #ef4444; color: white; }   /* Rojo */
.status--no-show { background-color: #6b7280; color: white; }     /* Gris */

.status-badge:hover { opacity: 0.9; transform: scale(1.05); }

/* Modo Compacto */
.is-compact { padding: 8px; border-radius: 50%; }
.dot { width: 8px; height: 8px; border-radius: 50%; background-color: white; }
</style>