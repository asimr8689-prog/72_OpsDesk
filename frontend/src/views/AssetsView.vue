<script setup lang="ts">
import { onMounted, ref, watch } from 'vue'
import { useAssetStore } from '@/stores/assets'
import StatusBadge from '@/components/StatusBadge.vue'
import Pagination from '@/components/Pagination.vue'

const store = useAssetStore()
const search = ref('')
const status = ref('')
const type = ref('')
const page = ref(1)
const showForm = ref(false)
const form = ref({ asset_tag: '', name: '', type: 'hardware', category: '', manufacturer: '' })
const error = ref('')

async function load() {
  await store.fetchAssets({
    search: search.value || undefined,
    status: status.value || undefined,
    type: type.value || undefined,
    page: page.value,
  })
}

onMounted(load)
watch([status, type, page], load)
let t: ReturnType<typeof setTimeout>
watch(search, () => { clearTimeout(t); t = setTimeout(() => { page.value = 1; load() }, 300) })

async function createAsset() {
  error.value = ''
  try {
    await store.createAsset(form.value)
    showForm.value = false
    form.value = { asset_tag: '', name: '', type: 'hardware', category: '', manufacturer: '' }
    load()
  } catch (e: any) {
    error.value = e.response?.data?.message ?? 'Could not register the asset.'
  }
}
</script>

<template>
  <div>
    <div class="header">
      <h1>Asset inventory</h1>
      <button class="btn btn-primary" @click="showForm = !showForm">{{ showForm ? 'Cancel' : 'Register asset' }}</button>
    </div>

    <form v-if="showForm" class="card form" @submit.prevent="createAsset">
      <input v-model="form.asset_tag" placeholder="Asset tag (e.g. AST-00042)" required />
      <input v-model="form.name" placeholder="Name" required />
      <select v-model="form.type">
        <option value="hardware">Hardware</option>
        <option value="software">Software</option>
      </select>
      <input v-model="form.category" placeholder="Category (e.g. laptop, license)" />
      <input v-model="form.manufacturer" placeholder="Manufacturer" />
      <p v-if="error" class="error">{{ error }}</p>
      <button class="btn btn-primary" type="submit">Save asset</button>
    </form>

    <div class="card filters">
      <input v-model="search" placeholder="Search by name, tag or serial number…" />
      <select v-model="type">
        <option value="">All types</option>
        <option value="hardware">Hardware</option>
        <option value="software">Software</option>
      </select>
      <select v-model="status">
        <option value="">All statuses</option>
        <option value="available">Available</option>
        <option value="assigned">Assigned</option>
        <option value="maintenance">Maintenance</option>
        <option value="retired">Retired</option>
      </select>
    </div>

    <div class="card">
      <table>
        <thead>
          <tr><th>Tag</th><th>Name</th><th>Type</th><th>Assigned to</th><th>Status</th></tr>
        </thead>
        <tbody>
          <tr v-for="a in store.assets" :key="a.id">
            <td><RouterLink :to="`/assets/${a.id}`">{{ a.asset_tag }}</RouterLink></td>
            <td>{{ a.name }}</td>
            <td>{{ a.type }}</td>
            <td>{{ a.current_assignment?.user?.name ?? '—' }}</td>
            <td><StatusBadge :value="a.status" /></td>
          </tr>
          <tr v-if="!store.loading && store.assets.length === 0">
            <td colspan="5" class="empty">No assets found.</td>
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
.form { display: grid; grid-template-columns: repeat(2, 1fr); gap: 10px; margin-bottom: 16px; }
.error { grid-column: 1 / -1; color: #dc2626; font-size: 0.85rem; margin: 0; }
.empty { text-align: center; color: var(--color-muted); padding: 24px; }
</style>
