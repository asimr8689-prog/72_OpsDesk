<script setup lang="ts">
import { useAuthStore } from '@/stores/auth'
import { useRouter } from 'vue-router'

const auth = useAuthStore()
const router = useRouter()

async function handleLogout() {
  await auth.logout()
  router.push({ name: 'login' })
}
</script>

<template>
  <header class="nav">
    <div class="nav-inner">
      <RouterLink to="/" class="brand">OpsDesk</RouterLink>
      <nav class="links">
        <RouterLink to="/">Dashboard</RouterLink>
        <RouterLink to="/tickets">Tickets</RouterLink>
        <RouterLink v-if="auth.canManageTickets" to="/assets">Assets</RouterLink>
        <RouterLink v-if="auth.isAdmin" to="/admin/users">Users</RouterLink>
        <RouterLink v-if="auth.isAdmin" to="/admin/departments">Departments</RouterLink>
        <RouterLink v-if="auth.isAdmin" to="/admin/categories">Categories</RouterLink>
      </nav>
      <div class="user">
        <span>{{ auth.user?.name }}</span>
        <span class="role">{{ auth.user?.role.replace('_', ' ') }}</span>
        <button class="btn btn-outline" @click="handleLogout">Log out</button>
      </div>
    </div>
  </header>
</template>

<style scoped>
.nav { background: #fff; border-bottom: 1px solid var(--color-border); position: sticky; top: 0; z-index: 10; }
.nav-inner { max-width: 1100px; margin: 0 auto; display: flex; align-items: center; gap: 24px; padding: 12px 24px; }
.brand { font-weight: 700; font-size: 1.1rem; color: var(--color-primary); }
.links { display: flex; gap: 16px; flex: 1; }
.links a { color: var(--color-muted); font-size: 0.9rem; font-weight: 500; }
.links a.router-link-exact-active { color: var(--color-primary); }
.user { display: flex; align-items: center; gap: 10px; font-size: 0.85rem; }
.role { background: #eef2ff; color: var(--color-primary); padding: 2px 8px; border-radius: 12px; text-transform: capitalize; font-size: 0.75rem; }
</style>
