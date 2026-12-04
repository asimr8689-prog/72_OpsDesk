<script setup lang="ts">
defineProps<{ currentPage: number; lastPage: number }>()
const emit = defineEmits<{ change: [page: number] }>()
</script>

<template>
  <div class="pagination" v-if="lastPage > 1">
    <button class="btn btn-outline" :disabled="currentPage <= 1" @click="emit('change', currentPage - 1)">Previous</button>
    <span>Page {{ currentPage }} of {{ lastPage }}</span>
    <button class="btn btn-outline" :disabled="currentPage >= lastPage" @click="emit('change', currentPage + 1)">Next</button>
  </div>
</template>

<style scoped>
.pagination { display: flex; align-items: center; gap: 12px; justify-content: flex-end; margin-top: 16px; font-size: 0.85rem; }
</style>
