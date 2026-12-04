<script setup lang="ts">
import { onMounted, ref } from 'vue'
import { api } from '@/services/api'

const categories = ref<any[]>([])
const name = ref('')
const description = ref('')
const error = ref('')

async function load() {
  const { data } = await api.get('/ticket-categories')
  categories.value = data
}

onMounted(load)

async function create() {
  error.value = ''
  try {
    await api.post('/ticket-categories', { name: name.value, description: description.value })
    name.value = ''
    description.value = ''
    load()
  } catch (e: any) {
    error.value = e.response?.data?.message ?? 'Could not create the category.'
  }
}

async function remove(id: number) {
  await api.delete(`/ticket-categories/${id}`)
  load()
}
</script>

<template>
  <div>
    <h1>Ticket categories</h1>
    <form class="card form" @submit.prevent="create">
      <input v-model="name" placeholder="Category name" required />
      <input v-model="description" placeholder="Description (optional)" />
      <button class="btn btn-primary" type="submit">Add category</button>
      <p v-if="error" class="error">{{ error }}</p>
    </form>

    <div class="card">
      <table>
        <thead><tr><th>Name</th><th>Description</th><th>Tickets</th><th></th></tr></thead>
        <tbody>
          <tr v-for="c in categories" :key="c.id">
            <td>{{ c.name }}</td>
            <td>{{ c.description ?? '—' }}</td>
            <td>{{ c.tickets_count }}</td>
            <td><button class="btn btn-outline" @click="remove(c.id)">Delete</button></td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</template>

<style scoped>
.form { display: flex; gap: 10px; margin-bottom: 16px; align-items: center; }
.error { color: #dc2626; font-size: 0.85rem; margin: 0; }
</style>
