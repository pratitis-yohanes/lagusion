<template>
  <div class="songs-page section">
    <div class="container">
      <h1 class="section-title">📖 Daftar Lagu Sion</h1>

      <!-- Filters -->
      <div class="filters glass-card">
        <select v-model="categoryFilter" class="input filter-select" @change="fetchSongs">
          <option value="">Semua Kategori</option>
          <option v-for="cat in categories" :key="cat.id" :value="cat.id">{{ cat.icon }} {{ cat.name }}</option>
        </select>
        <select v-model="perPage" class="input filter-select" @change="fetchSongs">
          <option value="20">20 per halaman</option>
          <option value="50">50 per halaman</option>
          <option value="100">100 per halaman</option>
        </select>
      </div>

      <!-- Song List -->
      <div v-if="loading" class="loading-center"><div class="spinner"></div></div>
      <div v-else class="song-list">
        <router-link v-for="song in songs" :key="song.id" :to="`/songs/${song.number}`" class="song-item glass-card">
          <span class="song-number">{{ song.number }}</span>
          <div class="song-info">
            <h3 class="song-title">{{ song.title }}</h3>
            <span class="song-cat badge">{{ song.category?.name }}</span>
          </div>
          <span class="song-arrow">→</span>
        </router-link>
        <p v-if="!songs.length" class="empty-state">Belum ada lagu dalam kategori ini.</p>
      </div>

      <!-- Pagination -->
      <div v-if="meta.last_page > 1" class="pagination">
        <button @click="goPage(meta.current_page - 1)" :disabled="meta.current_page <= 1" class="btn btn-outline btn-sm">← Prev</button>
        <span class="page-info">{{ meta.current_page }} / {{ meta.last_page }}</span>
        <button @click="goPage(meta.current_page + 1)" :disabled="meta.current_page >= meta.last_page" class="btn btn-outline btn-sm">Next →</button>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { api } from '../composables/useApi'

const songs = ref([])
const categories = ref([])
const loading = ref(true)
const categoryFilter = ref('')
const perPage = ref('20')
const meta = ref({ current_page: 1, last_page: 1 })

async function fetchSongs(page = 1) {
  loading.value = true
  try {
    const params = { page, per_page: perPage.value }
    if (categoryFilter.value) params.category_id = categoryFilter.value
    const data = await api.getSongs(params)
    songs.value = data.data
    meta.value = data.meta || { current_page: 1, last_page: 1 }
  } catch(e) { console.error(e) }
  finally { loading.value = false }
}

function goPage(p) { fetchSongs(p) }

onMounted(async () => {
  const [_, catData] = await Promise.all([fetchSongs(), api.getCategories()])
  categories.value = catData.data
})
</script>

<style scoped>
.filters { display: flex; gap: var(--space-md); padding: var(--space-md); margin-bottom: var(--space-xl); flex-wrap: wrap; }
.filter-select { max-width: 250px; }
.song-list { display: flex; flex-direction: column; gap: var(--space-sm); }
.song-item {
  display: flex; align-items: center; gap: var(--space-md); padding: var(--space-md) var(--space-lg);
  text-decoration: none; color: inherit; cursor: pointer;
}
.song-number {
  font-family: var(--font-display); font-size: 1.3rem; font-weight: 700;
  color: var(--color-gold); min-width: 50px; text-align: center;
}
.song-info { flex: 1; }
.song-title { font-family: var(--font-body); font-size: 1rem; font-weight: 500; margin-bottom: 4px; }
.song-arrow { color: var(--color-text-muted); font-size: 1.2rem; }
.pagination { display: flex; justify-content: center; align-items: center; gap: var(--space-lg); margin-top: var(--space-xl); }
.page-info { color: var(--color-text-secondary); font-size: 0.9rem; }
.empty-state { text-align: center; color: var(--color-text-muted); padding: var(--space-3xl); }
</style>
