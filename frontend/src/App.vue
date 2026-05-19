<template>
  <div class="app" :class="{ 'is-presentation': isPresentMode }">
    <AppHeader v-if="!isPresentMode" />
    <main class="main-content">
      <router-view v-slot="{ Component }">
        <transition name="page" mode="out-in">
          <component :is="Component" />
        </transition>
      </router-view>
    </main>
    <AppFooter v-if="!isPresentMode" />
  </div>
</template>

<script setup>
import { computed } from 'vue'
import { useRoute } from 'vue-router'
import AppHeader from './components/layout/AppHeader.vue'
import AppFooter from './components/layout/AppFooter.vue'

const route = useRoute()
const isPresentMode = computed(() => route.name === 'present')
</script>

<style scoped>
.main-content {
  min-height: calc(100vh - var(--header-height) - 80px);
  padding-top: var(--header-height);
}
.is-presentation .main-content {
  padding-top: 0;
  min-height: 100vh;
}
</style>
