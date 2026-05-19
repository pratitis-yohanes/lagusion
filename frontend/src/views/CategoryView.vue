<template>
  <div class="category-page section">
    <div class="container" v-if="category">
      <div class="cat-header animate-fade-in">
        <span class="cat-icon-lg">{{ category.icon }}</span>
        <h1 class="section-title">{{ category.name }}</h1>
        <p class="cat-desc">{{ category.description }}</p>
      </div>
      <div class="song-list">
        <router-link v-for="song in category.songs" :key="song.id" :to="`/songs/${song.number}`" class="song-item glass-card">
          <span class="song-number">{{ song.number }}</span>
          <div class="song-info"><h3 class="song-title">{{ song.title }}</h3></div>
          <span class="song-arrow">→</span>
        </router-link>
      </div>
      <p v-if="!category.songs?.length" class="empty-state">Belum ada lagu dalam kategori ini.</p>
    </div>
    <div v-else class="loading-center"><div class="spinner"></div></div>
  </div>
</template>

<script setup>
import { ref, onMounted, watch } from 'vue'
import { useRoute } from 'vue-router'
import { api } from '../composables/useApi'

const props = defineProps({ slug: String })
const route = useRoute()
const category = ref(null)

async function fetchCategory(slug) {
  category.value = null
  try { const data = await api.getCategory(slug); category.value = data.data } catch(e) { console.error(e) }
}

onMounted(() => fetchCategory(props.slug || route.params.slug))
watch(() => route.params.slug, (s) => { if (s) fetchCategory(s) })
</script>

<style scoped>
.cat-header { text-align: center; margin-bottom: var(--space-2xl); }
.cat-icon-lg { font-size: 3rem; display: block; margin-bottom: var(--space-md); }
.cat-desc { color: var(--color-text-secondary); max-width: 600px; margin: 0 auto; }
.song-list { display: flex; flex-direction: column; gap: var(--space-sm); }
.song-item { display: flex; align-items: center; gap: var(--space-md); padding: var(--space-md) var(--space-lg); text-decoration: none; color: inherit; }
.song-number { font-family: var(--font-display); font-size: 1.3rem; font-weight: 700; color: var(--color-gold); min-width: 50px; text-align: center; }
.song-info { flex: 1; }
.song-title { font-family: var(--font-body); font-size: 1rem; font-weight: 500; }
.song-arrow { color: var(--color-text-muted); }
.empty-state { text-align: center; color: var(--color-text-muted); padding: var(--space-3xl); }
</style>
