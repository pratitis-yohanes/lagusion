<template>
  <div class="home">
    <!-- Hero Section -->
    <section class="hero">
      <div class="container">
        <div class="hero-content animate-fade-in">
          <span class="badge badge-gold">Edisi Lengkap — 525 Lagu</span>
          <h1 class="hero-title">Lagu Sion<br><span class="hero-highlight">Digital</span></h1>
          <p class="hero-desc">Koleksi himne resmi Gereja Masehi Advent Hari Ketujuh — cari, baca, dan nyanyikan kapan saja, di mana saja.</p>
          <div class="hero-actions">
            <router-link to="/songs" class="btn btn-gold btn-lg">📖 Jelajahi Lagu</router-link>
            <router-link to="/search" class="btn btn-outline btn-lg">🔍 Cari Lagu</router-link>
          </div>
        </div>
        <div class="hero-stats animate-fade-in delay-200" v-if="stats">
          <div class="stat-card glass-card">
            <span class="stat-number">{{ stats.total_songs || 0 }}</span>
            <span class="stat-label">Lagu</span>
          </div>
          <div class="stat-card glass-card">
            <span class="stat-number">{{ stats.total_categories || 0 }}</span>
            <span class="stat-label">Kategori</span>
          </div>
          <div class="stat-card glass-card">
            <span class="stat-number">{{ stats.total_users || 0 }}</span>
            <span class="stat-label">Pengguna</span>
          </div>
        </div>
      </div>
    </section>

    <!-- Quick Search -->
    <section class="section">
      <div class="container">
        <div class="search-box glass-card animate-slide-up">
          <h2>🔍 Cari Lagu</h2>
          <div class="search-input-wrap">
            <input v-model="searchQuery" @keyup.enter="doSearch" class="input search-input" placeholder="Ketik judul atau lirik lagu..." />
            <button @click="doSearch" class="btn btn-primary">Cari</button>
          </div>
        </div>
      </div>
    </section>

    <!-- Categories -->
    <section class="section" v-if="categories.length">
      <div class="container">
        <h2 class="section-title">📂 Kategori Lagu</h2>
        <div class="grid grid-3">
          <router-link v-for="cat in categories" :key="cat.id" :to="`/categories/${cat.slug}`" class="cat-card glass-card animate-fade-in">
            <span class="cat-icon">{{ cat.icon }}</span>
            <h3 class="cat-name">{{ cat.name }}</h3>
            <span class="cat-count">{{ cat.songs_count }} lagu</span>
          </router-link>
        </div>
      </div>
    </section>

    <!-- Random Song -->
    <section class="section" v-if="randomSong">
      <div class="container">
        <h2 class="section-title">✨ Inspirasi Hari Ini</h2>
        <div class="featured-card glass-card animate-slide-up">
          <div class="featured-header">
            <span class="badge">LS {{ randomSong.number }}</span>
            <span class="featured-cat">{{ randomSong.category?.name }}</span>
          </div>
          <h3 class="featured-title">{{ randomSong.title }}</h3>
          <p class="featured-lyrics">{{ randomSong.lyrics?.substring(0, 200) }}...</p>
          <router-link :to="`/songs/${randomSong.number}`" class="btn btn-primary">Baca Lirik Lengkap →</router-link>
        </div>
      </div>
    </section>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import { api } from '../composables/useApi'

const router = useRouter()
const stats = ref(null)
const categories = ref([])
const randomSong = ref(null)
const searchQuery = ref('')

function doSearch() {
  if (searchQuery.value.trim()) {
    router.push({ name: 'search', query: { q: searchQuery.value.trim() } })
  }
}

onMounted(async () => {
  try {
    const [statsData, catData, rndData] = await Promise.all([
      api.getStats(), api.getCategories(), api.getRandomSong()
    ])
    stats.value = statsData.data
    categories.value = catData.data
    randomSong.value = rndData.data
  } catch(e) { console.error(e) }
})
</script>

<style scoped>
.hero {
  padding: var(--space-3xl) 0;
  text-align: center;
  background: radial-gradient(ellipse at 50% 0%, rgba(30,64,175,0.2) 0%, transparent 60%);
}
.hero-title { font-size: 3.5rem; margin: var(--space-md) 0; line-height: 1.1; }
.hero-highlight {
  background: linear-gradient(135deg, var(--color-gold), var(--color-gold-light));
  -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;
}
.hero-desc { font-size: 1.1rem; color: var(--color-text-secondary); max-width: 600px; margin: 0 auto var(--space-xl); }
.hero-actions { display: flex; gap: var(--space-md); justify-content: center; flex-wrap: wrap; }
.hero-stats { display: flex; gap: var(--space-lg); justify-content: center; margin-top: var(--space-2xl); }
.stat-card { padding: var(--space-lg) var(--space-xl); text-align: center; }
.stat-number { display: block; font-size: 2rem; font-weight: 700; color: var(--color-gold); font-family: var(--font-display); }
.stat-label { font-size: 0.8rem; color: var(--color-text-secondary); }

.search-box { padding: var(--space-xl); text-align: center; }
.search-box h2 { margin-bottom: var(--space-lg); font-size: 1.25rem; }
.search-input-wrap { display: flex; gap: var(--space-sm); max-width: 600px; margin: 0 auto; }
.search-input { flex: 1; font-size: 1rem; }

.cat-card { padding: var(--space-lg); text-align: center; text-decoration: none; color: inherit; cursor: pointer; }
.cat-icon { font-size: 2rem; display: block; margin-bottom: var(--space-sm); }
.cat-name { font-size: 0.95rem; font-family: var(--font-body); font-weight: 600; margin-bottom: var(--space-xs); }
.cat-count { font-size: 0.8rem; color: var(--color-text-muted); }

.featured-card { padding: var(--space-xl); }
.featured-header { display: flex; align-items: center; gap: var(--space-sm); margin-bottom: var(--space-md); }
.featured-cat { font-size: 0.85rem; color: var(--color-text-muted); }
.featured-title { font-size: 1.5rem; margin-bottom: var(--space-md); }
.featured-lyrics { color: var(--color-text-secondary); font-size: 0.95rem; line-height: 1.8; margin-bottom: var(--space-lg); white-space: pre-line; }

@media (max-width: 768px) {
  .hero-title { font-size: 2.25rem; }
  .hero-stats { flex-direction: column; align-items: center; }
}
</style>
