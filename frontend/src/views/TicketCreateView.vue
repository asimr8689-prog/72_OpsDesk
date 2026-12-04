<script setup lang="ts">
import { onMounted, ref } from 'vue'
import { useRouter } from 'vue-router'
import { useTicketStore } from '@/stores/tickets'

const store = useTicketStore()
const router = useRouter()

const subject = ref('')
const description = ref('')
const categoryId = ref<number | ''>('')
const priority = ref('medium')
const error = ref('')
const submitting = ref(false)

onMounted(() => store.fetchCategories())

async function handleSubmit() {
  error.value = ''
  submitting.value = true
  try {
    const ticket = await store.createTicket({
      subject: subject.value,
      description: description.value,
      category_id: categoryId.value || undefined,
      priority: priority.value as any,
    })
    router.push(`/tickets/${ticket.id}`)
  } catch (e: any) {
    error.value = e.response?.data?.message ?? 'Could not create the ticket.'
  } finally {
    submitting.value = false
  }
}
</script>

<template>
  <div>
    <h1>New support ticket</h1>
    <form class="card form" @submit.prevent="handleSubmit">
      <label>Subject<input v-model="subject" required maxlength="255" /></label>
      <label>Description<textarea v-model="description" rows="6" required /></label>
      <label>Category
        <select v-model="categoryId">
          <option value="">Uncategorized</option>
          <option v-for="c in store.categories" :key="c.id" :value="c.id">{{ c.name }}</option>
        </select>
      </label>
      <label>Priority
        <select v-model="priority">
          <option value="low">Low</option>
          <option value="medium">Medium</option>
          <option value="high">High</option>
          <option value="urgent">Urgent</option>
        </select>
      </label>
      <p v-if="error" class="error">{{ error }}</p>
      <button class="btn btn-primary" type="submit" :disabled="submitting">
        {{ submitting ? 'Submitting…' : 'Submit ticket' }}
      </button>
    </form>
  </div>
</template>

<style scoped>
.form { display: flex; flex-direction: column; gap: 14px; max-width: 560px; }
label { display: flex; flex-direction: column; gap: 6px; font-size: 0.85rem; font-weight: 600; }
.error { color: #dc2626; font-size: 0.85rem; margin: 0; }
</style>
