<template>
  <div class="admin-page section">
    <div class="container">
      <h1 class="section-title">⚙️ Admin Dashboard</h1>

      <!-- Stats -->
      <div class="grid grid-3" style="margin-bottom:var(--space-2xl)" v-if="stats">
        <div class="glass-card stat-card"><span class="stat-number">{{ stats.total_songs }}</span><span class="stat-label">Total Lagu</span></div>
        <div class="glass-card stat-card"><span class="stat-number">{{ stats.total_categories }}</span><span class="stat-label">Kategori</span></div>
        <div class="glass-card stat-card"><span class="stat-number">{{ stats.total_users }}</span><span class="stat-label">Pengguna</span></div>
      </div>

      <!-- Song Management -->
      <div class="admin-section">
        <div class="admin-header">
          <h2>📝 Kelola Lagu</h2>
          <router-link to="/admin/songs/new/edit" class="btn btn-primary btn-sm">+ Tambah Lagu</router-link>
        </div>
        <div v-if="loading" class="loading-center"><div class="spinner"></div></div>
        <div v-else class="song-table">
          <div class="table-header">
            <span class="col-no">No</span><span class="col-title">Judul</span><span class="col-cat">Kategori</span><span class="col-actions">Aksi</span>
          </div>
          <div v-for="song in songs" :key="song.id" class="table-row glass-card">
            <span class="col-no">{{ song.number }}</span>
            <span class="col-title">{{ song.title }}</span>
            <span class="col-cat badge">{{ song.category?.name }}</span>
            <span class="col-actions">
              <router-link :to="`/admin/songs/${song.id}/edit`" class="btn btn-outline btn-sm">✏️</router-link>
              <button @click="deleteSong(song.id)" class="btn btn-outline btn-sm" style="color:var(--color-danger)">🗑️</button>
            </span>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { api } from '../../composables/useApi'

const stats = ref(null)
const songs = ref([])
const loading = ref(true)

async function fetchData() {
  loading.value = true
  try {
    const [s, songData] = await Promise.all([api.getStats(), api.getSongs({ per_page: 100 })])
    stats.value = s.data; songs.value = songData.data
  } catch(e) { console.error(e) }
  finally { loading.value = false }
}

async function deleteSong(id) {
  if (!confirm('Hapus lagu ini?')) return
  try { await api.deleteSong(id); songs.value = songs.value.filter(s => s.id !== id) }
  catch(e) { alert('Gagal menghapus: ' + (e.message || 'Error')) }
}

onMounted(fetchData)
</script>

<style scoped>
.stat-card { padding: var(--space-lg); text-align: center; }
.stat-number { display: block; font-size: 2rem; font-weight: 700; color: var(--color-gold); font-family: var(--font-display); }
.stat-label { font-size: 0.8rem; color: var(--color-text-secondary); }
.admin-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: var(--space-lg); }
.song-table { display: flex; flex-direction: column; gap: var(--space-xs); }
.table-header, .table-row { display: grid; grid-template-columns: 60px 1fr 150px 100px; align-items: center; padding: var(--space-sm) var(--space-md); gap: var(--space-sm); }
.table-header { font-size: 0.8rem; font-weight: 600; color: var(--color-text-muted); text-transform: uppercase; }
.col-actions { display: flex; gap: 4px; }
@media (max-width: 768px) { .table-header, .table-row { grid-template-columns: 50px 1fr auto; } .col-cat { display: none; } }
</style>
