<script setup lang="ts">
import { computed } from 'vue'
import { useRoute } from 'vue-router'
import NavBar from '@/components/NavBar.vue'

const route = useRoute()
const showNav = computed(() => route.name !== 'login')
</script>

<template>
  <div class="layout">
    <NavBar v-if="showNav" />
    <main :class="{ 'with-nav': showNav }">
      <RouterView />
    </main>
  </div>
</template>

<style scoped>
.layout { min-height: 100vh; }
main { padding: 24px; max-width: 1100px; margin: 0 auto; }
main.with-nav { padding-top: 32px; }
</style>
