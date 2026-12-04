<script setup lang="ts">
import { onMounted, ref } from 'vue'
import { api } from '@/services/api'
import { useAuthStore } from '@/stores/auth'
import { useTicketStore } from '@/stores/tickets'
import StatusBadge from '@/components/StatusBadge.vue'
import type { Ticket, User } from '@/types'

const props = defineProps<{ id: string }>()
const auth = useAuthStore()
const store = useTicketStore()

const ticket = ref<Ticket | null>(null)
const itStaffList = ref<User[]>([])
const newComment = ref('')
const isInternal = ref(false)
const loading = ref(true)
const savingField = ref('')

async function load() {
  loading.value = true
  const { data } = await api.get<Ticket>(`/tickets/${props.id}`)
  ticket.value = data
  loading.value = false
}

async function loadItStaff() {
  if (!auth.canManageTickets) return
  const { data } = await api.get('/users', { params: { role: 'it_staff', per_page: 100 } })
  itStaffList.value = data.data
}

onMounted(() => {
  load()
  loadItStaff()
  store.fetchCategories()
})

async function updateField(field: string, value: unknown) {
  if (!ticket.value) return
  savingField.value = field
  try {
    const updated = await store.updateTicket(ticket.value.id, { [field]: value } as Partial<Ticket>)
    ticket.value = { ...ticket.value, ...updated }
  } finally {
    savingField.value = ''
  }
}

async function submitComment() {
  if (!ticket.value || !newComment.value.trim()) return
  const comment = await store.addComment(ticket.value.id, newComment.value, isInternal.value)
  ticket.value.comments = [...(ticket.value.comments ?? []), comment]
  newComment.value = ''
  isInternal.value = false
}
</script>

<template>
  <div v-if="ticket">
    <RouterLink to="/tickets">&larr; Back to tickets</RouterLink>
    <div class="header">
      <div>
        <h1>{{ ticket.subject }}</h1>
        <p class="meta">{{ ticket.ticket_number }} · opened by {{ ticket.creator?.name }}</p>
      </div>
      <div class="badges">
        <StatusBadge :value="ticket.status" />
        <StatusBadge :value="ticket.priority" />
      </div>
    </div>

    <div class="layout">
      <div class="card main">
        <h3>Description</h3>
        <p class="description">{{ ticket.description }}</p>

        <h3>Comments</h3>
        <ul class="comments">
          <li v-for="c in ticket.comments" :key="c.id" :class="{ internal: c.is_internal }">
            <strong>{{ c.user?.name }}</strong>
            <span v-if="c.is_internal" class="tag">internal</span>
            <p>{{ c.body }}</p>
          </li>
          <li v-if="!ticket.comments?.length" class="empty">No comments yet.</li>
        </ul>

        <form class="comment-form" @submit.prevent="submitComment">
          <textarea v-model="newComment" rows="3" placeholder="Add a comment…" required />
          <label v-if="auth.canManageTickets" class="checkbox">
            <input type="checkbox" v-model="isInternal" /> Internal note (staff only)
          </label>
          <button class="btn btn-primary" type="submit">Post comment</button>
        </form>
      </div>

      <div class="card side" v-if="auth.canManageTickets">
        <h3>Manage</h3>
        <label>Status
          <select :value="ticket.status" :disabled="savingField === 'status'" @change="updateField('status', ($event.target as HTMLSelectElement).value)">
            <option value="open">Open</option>
            <option value="in_progress">In progress</option>
            <option value="on_hold">On hold</option>
            <option value="resolved">Resolved</option>
            <option value="closed">Closed</option>
          </select>
        </label>
        <label>Priority
          <select :value="ticket.priority" :disabled="savingField === 'priority'" @change="updateField('priority', ($event.target as HTMLSelectElement).value)">
            <option value="low">Low</option>
            <option value="medium">Medium</option>
            <option value="high">High</option>
            <option value="urgent">Urgent</option>
          </select>
        </label>
        <label>Category
          <select :value="ticket.category_id ?? ''" :disabled="savingField === 'category_id'" @change="updateField('category_id', ($event.target as HTMLSelectElement).value || null)">
            <option value="">Uncategorized</option>
            <option v-for="c in store.categories" :key="c.id" :value="c.id">{{ c.name }}</option>
          </select>
        </label>
        <label>Assigned to
          <select :value="ticket.assigned_to ?? ''" :disabled="savingField === 'assigned_to'" @change="updateField('assigned_to', ($event.target as HTMLSelectElement).value || null)">
            <option value="">Unassigned</option>
            <option v-for="u in itStaffList" :key="u.id" :value="u.id">{{ u.name }}</option>
          </select>
        </label>
      </div>
      <div class="card side" v-else>
        <h3>Details</h3>
        <p><strong>Category:</strong> {{ ticket.category?.name ?? '—' }}</p>
        <p><strong>Assignee:</strong> {{ ticket.assignee?.name ?? 'Unassigned' }}</p>
      </div>
    </div>
  </div>
  <p v-else-if="!loading">Ticket not found.</p>
</template>

<style scoped>
.header { display: flex; justify-content: space-between; align-items: flex-start; margin: 12px 0 24px; }
.meta { color: var(--color-muted); font-size: 0.85rem; }
.badges { display: flex; gap: 8px; }
.layout { display: grid; grid-template-columns: 2fr 1fr; gap: 16px; align-items: start; }
.description { white-space: pre-wrap; color: var(--color-text); }
.comments { list-style: none; padding: 0; margin: 0 0 16px; display: flex; flex-direction: column; gap: 10px; }
.comments li { border-bottom: 1px solid var(--color-border); padding-bottom: 10px; }
.comments li.internal { background: #fffbeb; padding: 8px; border-radius: 6px; }
.comments p { margin: 4px 0 0; }
.tag { font-size: 0.7rem; background: #fde68a; color: #92400e; padding: 1px 6px; border-radius: 8px; margin-left: 6px; }
.comment-form { display: flex; flex-direction: column; gap: 8px; }
.checkbox { display: flex; align-items: center; gap: 6px; font-size: 0.85rem; }
.side label { display: flex; flex-direction: column; gap: 4px; font-size: 0.8rem; font-weight: 600; margin-bottom: 12px; }
.empty { color: var(--color-muted); border: none; }
</style>
