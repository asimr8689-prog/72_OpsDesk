<script setup lang="ts">
import { onMounted, ref, watch } from 'vue'
import { useTicketStore } from '@/stores/tickets'
import StatusBadge from '@/components/StatusBadge.vue'
import Pagination from '@/components/Pagination.vue'

const store = useTicketStore()
const status = ref('')
const priority = ref('')
const search = ref('')
const page = ref(1)

async function load() {
  await store.fetchTickets({
    status: status.value || undefined,
    priority: priority.value || undefined,
    search: search.value || undefined,
    page: page.value,
  })
}

onMounted(load)
watch([status, priority], () => { page.value = 1; load() })
watch(page, load)

let searchTimeout: ReturnType<typeof setTimeout>
watch(search, () => {
  clearTimeout(searchTimeout)
  searchTimeout = setTimeout(() => { page.value = 1; load() }, 300)
})
</script>

<template>
  <div>
    <div class="header">
      <h1>Tickets</h1>
      <RouterLink class="btn btn-primary" to="/tickets/new">New ticket</RouterLink>
    </div>

    <div class="card filters">
      <input v-model="search" placeholder="Search by subject or ticket number…" />
      <select v-model="status">
        <option value="">All statuses</option>
        <option value="open">Open</option>
        <option value="in_progress">In progress</option>
        <option value="on_hold">On hold</option>
        <option value="resolved">Resolved</option>
        <option value="closed">Closed</option>
      </select>
      <select v-model="priority">
        <option value="">All priorities</option>
        <option value="low">Low</option>
        <option value="medium">Medium</option>
        <option value="high">High</option>
        <option value="urgent">Urgent</option>
      </select>
    </div>

    <div class="card">
      <table>
        <thead>
          <tr><th>Ticket</th><th>Subject</th><th>Category</th><th>Assignee</th><th>Status</th><th>Priority</th></tr>
        </thead>
        <tbody>
          <tr v-for="t in store.tickets" :key="t.id">
            <td><RouterLink :to="`/tickets/${t.id}`">{{ t.ticket_number }}</RouterLink></td>
            <td>{{ t.subject }}</td>
            <td>{{ t.category?.name ?? '—' }}</td>
            <td>{{ t.assignee?.name ?? 'Unassigned' }}</td>
            <td><StatusBadge :value="t.status" /></td>
            <td><StatusBadge :value="t.priority" /></td>
          </tr>
          <tr v-if="!store.loading && store.tickets.length === 0">
            <td colspan="6" class="empty">No tickets found.</td>
          </tr>
        </tbody>
      </table>
      <Pagination
        :current-page="store.pagination.current_page ?? 1"
        :last-page="store.pagination.last_page ?? 1"
        @change="(p) => (page = p)"
      />
    </div>
  </div>
</template>

<style scoped>
.header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px; }
.filters { display: flex; gap: 12px; margin-bottom: 16px; }
.empty { text-align: center; color: var(--color-muted); padding: 24px; }
</style>
