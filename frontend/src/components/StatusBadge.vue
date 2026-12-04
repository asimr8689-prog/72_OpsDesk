<script setup lang="ts">
defineProps<{ value: string }>()

const colors: Record<string, string> = {
  open: '#2563eb', in_progress: '#d97706', on_hold: '#6b7280', resolved: '#16a34a', closed: '#4b5563',
  low: '#6b7280', medium: '#2563eb', high: '#d97706', urgent: '#dc2626',
  available: '#16a34a', assigned: '#2563eb', maintenance: '#d97706', retired: '#6b7280',
}
</script>

<template>
  <span class="badge" :style="{ backgroundColor: (colors[value] ?? '#6b7280') + '1a', color: colors[value] ?? '#6b7280' }">
    {{ value.replace('_', ' ') }}
  </span>
</template>

<style scoped>
.badge { padding: 3px 10px; border-radius: 12px; font-size: 0.75rem; font-weight: 600; text-transform: capitalize; }
</style>
