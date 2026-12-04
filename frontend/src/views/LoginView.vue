<script setup lang="ts">
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import { useAuthStore } from '@/stores/auth'

const email = ref('admin@opsdesk.test')
const password = ref('')
const error = ref('')
const loading = ref(false)

const auth = useAuthStore()
const router = useRouter()

async function handleSubmit() {
  error.value = ''
  loading.value = true
  try {
    await auth.login(email.value, password.value)
    router.push({ name: 'dashboard' })
  } catch (e: any) {
    error.value = e.response?.data?.message ?? 'Invalid email or password.'
  } finally {
    loading.value = false
  }
}
</script>

<template>
  <div class="login-screen">
    <form class="card login-card" @submit.prevent="handleSubmit">
      <h1>OpsDesk</h1>
      <p class="subtitle">IT Service Desk &amp; Asset Management</p>
      <label>Email<input v-model="email" type="email" required autofocus /></label>
      <label>Password<input v-model="password" type="password" required /></label>
      <p v-if="error" class="error">{{ error }}</p>
      <button class="btn btn-primary" type="submit" :disabled="loading">
        {{ loading ? 'Signing in…' : 'Sign in' }}
      </button>
    </form>
  </div>
</template>

<style scoped>
.login-screen { min-height: 100vh; display: flex; align-items: center; justify-content: center; }
.login-card { width: 340px; display: flex; flex-direction: column; gap: 12px; }
h1 { margin: 0; color: var(--color-primary); }
.subtitle { margin: 0 0 8px; color: var(--color-muted); font-size: 0.85rem; }
label { display: flex; flex-direction: column; gap: 4px; font-size: 0.85rem; font-weight: 600; }
.error { color: #dc2626; font-size: 0.85rem; margin: 0; }
</style>
