<script setup lang="ts">
import { onMounted, ref } from 'vue'
import { api } from '@/services/api'
import type { Department, User } from '@/types'

const users = ref<User[]>([])
const departments = ref<Department[]>([])
const showForm = ref(false)
const error = ref('')
const form = ref({ name: '', email: '', password: '', role: 'employee', department_id: '' as number | '' })

async function load() {
  const [{ data: u }, { data: d }] = await Promise.all([
    api.get('/users', { params: { per_page: 100 } }),
    api.get('/departments'),
  ])
  users.value = u.data
  departments.value = d
}

onMounted(load)

async function createUser() {
  error.value = ''
  try {
    await api.post('/users', { ...form.value, department_id: form.value.department_id || null })
    showForm.value = false
    form.value = { name: '', email: '', password: '', role: 'employee', department_id: '' }
    load()
  } catch (e: any) {
    error.value = e.response?.data?.message ?? 'Could not create the user.'
  }
}

async function toggleActive(user: User) {
  await api.put(`/users/${user.id}`, { is_active: !user.is_active })
  load()
}
</script>

<template>
  <div>
    <div class="header">
      <h1>Users</h1>
      <button class="btn btn-primary" @click="showForm = !showForm">{{ showForm ? 'Cancel' : 'Add user' }}</button>
    </div>

    <form v-if="showForm" class="card form" @submit.prevent="createUser">
      <input v-model="form.name" placeholder="Full name" required />
      <input v-model="form.email" type="email" placeholder="Email" required />
      <input v-model="form.password" type="password" placeholder="Temporary password" required />
      <select v-model="form.role">
        <option value="employee">Employee</option>
        <option value="it_staff">IT Staff</option>
        <option value="admin">Admin</option>
      </select>
      <select v-model="form.department_id">
        <option value="">No department</option>
        <option v-for="d in departments" :key="d.id" :value="d.id">{{ d.name }}</option>
      </select>
      <p v-if="error" class="error">{{ error }}</p>
      <button class="btn btn-primary" type="submit">Create user</button>
    </form>

    <div class="card">
      <table>
        <thead><tr><th>Name</th><th>Email</th><th>Role</th><th>Department</th><th>Status</th><th></th></tr></thead>
        <tbody>
          <tr v-for="u in users" :key="u.id">
            <td>{{ u.name }}</td>
            <td>{{ u.email }}</td>
            <td style="text-transform: capitalize">{{ u.role.replace('_', ' ') }}</td>
            <td>{{ u.department?.name ?? '—' }}</td>
            <td>{{ u.is_active ? 'Active' : 'Deactivated' }}</td>
            <td><button class="btn btn-outline" @click="toggleActive(u)">{{ u.is_active ? 'Deactivate' : 'Activate' }}</button></td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</template>

<style scoped>
.header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px; }
.form { display: grid; grid-template-columns: repeat(2, 1fr); gap: 10px; margin-bottom: 16px; }
.error { grid-column: 1 / -1; color: #dc2626; font-size: 0.85rem; margin: 0; }
</style>
