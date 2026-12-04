<script setup lang="ts">
import { onMounted, ref } from 'vue'
import { api } from '@/services/api'

const departments = ref<any[]>([])
const name = ref('')
const description = ref('')
const error = ref('')

async function load() {
  const { data } = await api.get('/departments')
  departments.value = data
}

onMounted(load)

async function create() {
  error.value = ''
  try {
    await api.post('/departments', { name: name.value, description: description.value })
    name.value = ''
    description.value = ''
    load()
  } catch (e: any) {
    error.value = e.response?.data?.message ?? 'Could not create the department.'
  }
}

async function remove(id: number) {
  await api.delete(`/departments/${id}`)
  load()
}
</script>

<template>
  <div>
    <h1>Departments</h1>
    <form class="card form" @submit.prevent="create">
      <input v-model="name" placeholder="Department name" required />
      <input v-model="description" placeholder="Description (optional)" />
      <button class="btn btn-primary" type="submit">Add department</button>
      <p v-if="error" class="error">{{ error }}</p>
    </form>

    <div class="card">
      <table>
        <thead><tr><th>Name</th><th>Description</th><th>Users</th><th>Assets</th><th>Tickets</th><th></th></tr></thead>
        <tbody>
          <tr v-for="d in departments" :key="d.id">
            <td>{{ d.name }}</td>
            <td>{{ d.description ?? '—' }}</td>
            <td>{{ d.users_count }}</td>
            <td>{{ d.assets_count }}</td>
            <td>{{ d.tickets_count }}</td>
            <td><button class="btn btn-outline" @click="remove(d.id)">Delete</button></td>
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
