<script setup lang="ts">
import { onMounted, ref } from 'vue'
import { api } from '@/services/api'
import { useAssetStore } from '@/stores/assets'
import StatusBadge from '@/components/StatusBadge.vue'
import type { Asset, User } from '@/types'

const props = defineProps<{ id: string }>()
const store = useAssetStore()

const asset = ref<Asset | null>(null)
const employees = ref<User[]>([])
const selectedUser = ref<number | ''>('')
const loading = ref(true)
const error = ref('')

async function load() {
  loading.value = true
  const { data } = await api.get<Asset>(`/assets/${props.id}`)
  asset.value = data
  loading.value = false
}

async function loadEmployees() {
  const { data } = await api.get('/users', { params: { per_page: 200 } })
  employees.value = data.data
}

onMounted(() => {
  load()
  loadEmployees()
})

async function assign() {
  if (!asset.value || !selectedUser.value) return
  error.value = ''
  try {
    await store.assign(asset.value.id, Number(selectedUser.value))
    selectedUser.value = ''
    await load()
  } catch (e: any) {
    error.value = e.response?.data?.message ?? 'Could not assign this asset.'
  }
}

async function unassign() {
  if (!asset.value) return
  await store.unassign(asset.value.id)
  await load()
}
</script>

<template>
  <div v-if="asset">
    <RouterLink to="/assets">&larr; Back to assets</RouterLink>
    <div class="header">
      <h1>{{ asset.name }}</h1>
      <StatusBadge :value="asset.status" />
    </div>
    <p class="meta">{{ asset.asset_tag }} · {{ asset.type }} · {{ asset.manufacturer }} {{ asset.model }}</p>

    <div class="layout">
      <div class="card">
        <h3>Details</h3>
        <p><strong>Serial number:</strong> {{ asset.serial_number ?? '—' }}</p>
        <p><strong>Purchase date:</strong> {{ asset.purchase_date ?? '—' }}</p>
        <p><strong>Warranty expires:</strong> {{ asset.warranty_expires_at ?? '—' }}</p>
        <p><strong>Department:</strong> {{ asset.department?.name ?? '—' }}</p>
        <p><strong>Notes:</strong> {{ asset.notes ?? '—' }}</p>
      </div>

      <div class="card">
        <h3>Assignment</h3>
        <div v-if="asset.status === 'assigned'">
          <p>Currently assigned to <strong>{{ asset.current_assignment?.user?.name }}</strong></p>
          <button class="btn btn-outline" @click="unassign">Mark returned</button>
        </div>
        <div v-else class="assign-form">
          <select v-model="selectedUser">
            <option value="">Select a person…</option>
            <option v-for="u in employees" :key="u.id" :value="u.id">{{ u.name }}</option>
          </select>
          <button class="btn btn-primary" :disabled="!selectedUser" @click="assign">Assign</button>
        </div>
        <p v-if="error" class="error">{{ error }}</p>
      </div>
    </div>
  </div>
  <p v-else-if="!loading">Asset not found.</p>
</template>

<style scoped>
.header { display: flex; justify-content: space-between; align-items: center; margin: 12px 0 4px; }
.meta { color: var(--color-muted); font-size: 0.85rem; margin-bottom: 20px; }
.layout { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
.assign-form { display: flex; gap: 8px; }
.error { color: #dc2626; font-size: 0.85rem; }
</style>
