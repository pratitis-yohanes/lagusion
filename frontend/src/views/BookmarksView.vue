<template>
  <div class="bookmarks-page section">
    <div class="container">
      <h1 class="section-title">🔖 Lagu Tersimpan</h1>
      <div v-if="loading" class="loading-center"><div class="spinner"></div></div>
      <div v-else-if="bookmarks.length" class="song-list">
        <div v-for="bm in bookmarks" :key="bm.id" class="bm-item glass-card">
          <router-link :to="`/songs/${bm.song?.number}`" class="bm-link">
            <span class="song-number">{{ bm.song?.number }}</span>
            <div class="song-info">
              <h3 class="song-title">{{ bm.song?.title }}</h3>
              <span class="badge">{{ bm.song?.category }}</span>
            </div>
          </router-link>
          <button @click="removeBookmark(bm.id)" class="btn btn-outline btn-sm btn-icon" title="Hapus">🗑️</button>
        </div>
      </div>
      <p v-else class="empty-state">Belum ada lagu yang disimpan. Kunjungi halaman lagu dan klik "Simpan" untuk menambahkan.</p>
    </div>
  </div>
</template>

<script setup>
import { onMounted } from 'vue'
import { storeToRefs } from 'pinia'
import { useBookmarkStore } from '../stores/bookmarkStore'

const store = useBookmarkStore()
const { bookmarks, loading } = storeToRefs(store)

async function removeBookmark(id) { await store.removeBookmark(id) }
onMounted(() => store.fetchBookmarks())
</script>

<style scoped>
.song-list { display: flex; flex-direction: column; gap: var(--space-sm); }
.bm-item { display: flex; align-items: center; padding: var(--space-md) var(--space-lg); gap: var(--space-md); }
.bm-link { display: flex; align-items: center; gap: var(--space-md); flex: 1; text-decoration: none; color: inherit; }
.song-number { font-family: var(--font-display); font-size: 1.3rem; font-weight: 700; color: var(--color-gold); min-width: 50px; text-align: center; }
.song-info { flex: 1; }
.song-title { font-size: 1rem; font-weight: 500; margin-bottom: 4px; }
.empty-state { text-align: center; color: var(--color-text-muted); padding: var(--space-3xl); }
</style>
