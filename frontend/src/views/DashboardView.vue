<script setup lang="ts">
import { onMounted, ref } from 'vue'
import { api } from '@/services/api'
import { useAuthStore } from '@/stores/auth'
import StatusBadge from '@/components/StatusBadge.vue'

const auth = useAuthStore()
const data = ref<any>(null)
const loading = ref(true)

onMounted(async () => {
  const { data: res } = await api.get('/dashboard')
  data.value = res
  loading.value = false
})
</script>

<template>
  <div>
    <h1>Welcome, {{ auth.user?.name }}</h1>
    <p class="subtitle">Here's what's happening with your service desk today.</p>

    <div v-if="!loading && data" class="grid">
      <div class="card stat">
        <span class="label">Total tickets</span>
        <span class="value">{{ data.tickets.total }}</span>
      </div>
      <div class="card stat" v-if="data.tickets.unassigned !== null">
        <span class="label">Unassigned</span>
        <span class="value">{{ data.tickets.unassigned }}</span>
      </div>
      <div class="card stat">
        <span class="label">Overdue</span>
        <span class="value">{{ data.tickets.overdue }}</span>
      </div>
      <div class="card stat" v-if="data.assets">
        <span class="label">Total assets</span>
        <span class="value">{{ data.assets.total }}</span>
      </div>
    </div>

    <div class="card" v-if="!loading && data">
      <h2>Recent tickets</h2>
      <table>
        <thead>
          <tr><th>Ticket</th><th>Subject</th><th>Status</th><th>Priority</th></tr>
        </thead>
        <tbody>
          <tr v-for="t in data.recent_tickets" :key="t.id">
            <td><RouterLink :to="`/tickets/${t.id}`">{{ t.ticket_number }}</RouterLink></td>
            <td>{{ t.subject }}</td>
            <td><StatusBadge :value="t.status" /></td>
            <td><StatusBadge :value="t.priority" /></td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</template>

<style scoped>
.subtitle { color: var(--color-muted); margin-top: -8px; }
.grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(160px, 1fr)); gap: 16px; margin: 24px 0; }
.stat { display: flex; flex-direction: column; gap: 4px; }
.stat .label { color: var(--color-muted); font-size: 0.8rem; }
.stat .value { font-size: 1.8rem; font-weight: 700; }
</style>
