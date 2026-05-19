<template>
  <div class="search-page section">
    <div class="container">
      <h1 class="section-title">🔍 Pencarian Lagu</h1>
      <div class="search-wrap glass-card">
        <input v-model="query" @keyup.enter="doSearch" class="input search-input" placeholder="Ketik judul atau lirik..." autofocus />
        <button @click="doSearch" class="btn btn-primary" :disabled="loading">{{ loading ? '...' : 'Cari' }}</button>
      </div>

      <div v-if="results.length" class="results">
        <p class="results-info">Ditemukan <strong>{{ total }}</strong> hasil untuk "<em>{{ lastQuery }}</em>"</p>
        <div class="song-list">
          <router-link v-for="song in results" :key="song.id" :to="`/songs/${song.number}`" class="song-item glass-card">
            <span class="song-number">{{ song.number }}</span>
            <div class="song-info">
              <h3 class="song-title">{{ song.title }}</h3>
              <span class="badge">{{ song.category?.name }}</span>
            </div>
            <span class="song-arrow">→</span>
          </router-link>
        </div>
      </div>
      <p v-else-if="searched && !loading" class="empty-state">Tidak ditemukan hasil untuk "<em>{{ lastQuery }}</em>"</p>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { useRoute } from 'vue-router'
import { api } from '../composables/useApi'

const route = useRoute()
const query = ref(route.query.q || '')
const results = ref([])
const total = ref(0)
const loading = ref(false)
const searched = ref(false)
const lastQuery = ref('')

async function doSearch() {
  if (!query.value.trim()) return
  loading.value = true; searched.value = true; lastQuery.value = query.value
  try {
    const data = await api.search(query.value.trim())
    results.value = data.data; total.value = data.meta?.total || 0
  } catch(e) { results.value = []; total.value = 0 }
  finally { loading.value = false }
}

onMounted(() => { if (query.value) doSearch() })
</script>

<style scoped>
.search-wrap { display: flex; gap: var(--space-sm); padding: var(--space-lg); margin-bottom: var(--space-xl); }
.search-input { flex: 1; font-size: 1.05rem; }
.results-info { color: var(--color-text-secondary); margin-bottom: var(--space-lg); }
.song-list { display: flex; flex-direction: column; gap: var(--space-sm); }
.song-item { display: flex; align-items: center; gap: var(--space-md); padding: var(--space-md) var(--space-lg); text-decoration: none; color: inherit; }
.song-number { font-family: var(--font-display); font-size: 1.3rem; font-weight: 700; color: var(--color-gold); min-width: 50px; text-align: center; }
.song-info { flex: 1; }
.song-title { font-family: var(--font-body); font-size: 1rem; font-weight: 500; margin-bottom: 4px; }
.song-arrow { color: var(--color-text-muted); }
.empty-state { text-align: center; color: var(--color-text-muted); padding: var(--space-3xl); }
</style>
