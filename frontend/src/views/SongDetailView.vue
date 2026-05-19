<template>
  <div class="detail-page section">
    <div class="container" v-if="song">
      <!-- Header -->
      <div class="detail-header animate-fade-in">
        <div class="detail-meta">
          <span class="badge badge-gold">LS {{ song.number }}</span>
          <router-link :to="`/categories/${song.category?.slug}`" class="badge">{{ song.category?.name }}</router-link>
          <span v-if="song.key_signature" class="badge">🎵 {{ song.key_signature }}</span>
        </div>
        <h1 class="detail-title">{{ song.title }}</h1>
        <div class="detail-info">
          <span v-if="song.author">✍️ {{ song.author }}</span>
          <span v-if="song.bible_reference">📖 {{ song.bible_reference }}</span>
          <span>📝 {{ song.verse_count }} bait</span>
        </div>
      </div>

      <!-- Action Bar -->
      <div class="action-bar glass-card">
        <router-link :to="`/present/${song.number}`" class="btn btn-primary btn-sm">📽️ Mode Presentasi</router-link>
        <button v-if="auth.isAuthenticated" @click="toggleBookmark" class="btn btn-outline btn-sm">
          {{ isBookmarked ? '🔖 Tersimpan' : '📌 Simpan' }}
        </button>
        <button v-if="song.audio_url" @click="toggleAudio" class="btn btn-outline btn-sm">
          {{ isPlaying ? '⏸ Pause' : '▶️ Putar Audio' }}
        </button>
      </div>

      <!-- Audio Player -->
      <audio ref="audioEl" v-if="song.audio_url" :src="song.audio_url" @ended="isPlaying = false"></audio>

      <!-- Lyrics -->
      <div class="lyrics-card glass-card animate-slide-up">
        <pre class="lyrics-text">{{ song.lyrics }}</pre>
      </div>

      <!-- Navigation -->
      <div class="song-nav">
        <router-link v-if="song.navigation?.previous" :to="`/songs/${song.navigation.previous.number}`" class="nav-btn glass-card">
          <span class="nav-dir">← Sebelumnya</span>
          <span class="nav-title">LS {{ song.navigation.previous.number }} — {{ song.navigation.previous.title }}</span>
        </router-link>
        <div v-else></div>
        <router-link v-if="song.navigation?.next" :to="`/songs/${song.navigation.next.number}`" class="nav-btn glass-card nav-next">
          <span class="nav-dir">Selanjutnya →</span>
          <span class="nav-title">LS {{ song.navigation.next.number }} — {{ song.navigation.next.title }}</span>
        </router-link>
      </div>
    </div>
    <div v-else class="loading-center"><div class="spinner"></div></div>
  </div>
</template>

<script setup>
import { ref, onMounted, watch } from 'vue'
import { useRoute } from 'vue-router'
import { api } from '../composables/useApi'
import { useAuthStore } from '../stores/authStore'
import { useBookmarkStore } from '../stores/bookmarkStore'

const props = defineProps({ number: [String, Number] })
const route = useRoute()
const auth = useAuthStore()
const bookmarkStore = useBookmarkStore()

const song = ref(null)
const audioEl = ref(null)
const isPlaying = ref(false)
const isBookmarked = ref(false)

async function fetchSong(num) {
  song.value = null
  try {
    const data = await api.getSong(num)
    song.value = data.data
    isBookmarked.value = bookmarkStore.isBookmarked(song.value.id)
  } catch(e) { console.error(e) }
}

function toggleAudio() {
  if (!audioEl.value) return
  if (isPlaying.value) { audioEl.value.pause() } else { audioEl.value.play() }
  isPlaying.value = !isPlaying.value
}

async function toggleBookmark() {
  if (isBookmarked.value) {
    const id = bookmarkStore.getBookmarkId(song.value.id)
    if (id) await bookmarkStore.removeBookmark(id)
  } else {
    await bookmarkStore.addBookmark(song.value.id)
  }
  isBookmarked.value = !isBookmarked.value
}

onMounted(() => {
  fetchSong(props.number || route.params.number)
  if (auth.isAuthenticated) bookmarkStore.fetchBookmarks()
})

watch(() => route.params.number, (n) => { if (n) fetchSong(n) })
</script>

<style scoped>
.detail-header { margin-bottom: var(--space-xl); }
.detail-meta { display: flex; gap: var(--space-sm); flex-wrap: wrap; margin-bottom: var(--space-md); }
.detail-title { font-size: 2.25rem; margin-bottom: var(--space-sm); }
.detail-info { display: flex; gap: var(--space-lg); font-size: 0.9rem; color: var(--color-text-secondary); flex-wrap: wrap; }
.action-bar { display: flex; gap: var(--space-sm); padding: var(--space-md); margin-bottom: var(--space-xl); flex-wrap: wrap; }
.lyrics-card { padding: var(--space-xl) var(--space-2xl); margin-bottom: var(--space-xl); }
.lyrics-text {
  font-family: var(--font-body); font-size: 1.1rem; line-height: 2;
  white-space: pre-wrap; word-wrap: break-word; color: var(--color-text-primary);
}
.song-nav { display: grid; grid-template-columns: 1fr 1fr; gap: var(--space-md); }
.nav-btn { display: block; padding: var(--space-lg); text-decoration: none; color: inherit; }
.nav-next { text-align: right; }
.nav-dir { font-size: 0.8rem; color: var(--color-accent-light); display: block; margin-bottom: var(--space-xs); }
.nav-title { font-size: 0.9rem; color: var(--color-text-secondary); }

@media (max-width: 768px) {
  .detail-title { font-size: 1.5rem; }
  .lyrics-card { padding: var(--space-lg); }
  .lyrics-text { font-size: 1rem; }
  .song-nav { grid-template-columns: 1fr; }
}
</style>
