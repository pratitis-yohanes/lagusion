<template>
  <div class="edit-page section">
    <div class="container">
      <h1 class="section-title">{{ isNew ? '➕ Tambah Lagu' : '✏️ Edit Lagu' }}</h1>
      <form @submit.prevent="handleSubmit" class="edit-form glass-card">
        <div class="form-row">
          <div class="form-group"><label class="form-label">Nomor Lagu</label><input v-model.number="form.number" type="number" class="input" required /></div>
          <div class="form-group"><label class="form-label">Judul</label><input v-model="form.title" class="input" required /></div>
        </div>
        <div class="form-row">
          <div class="form-group"><label class="form-label">Kategori</label>
            <select v-model="form.category_id" class="input" required>
              <option v-for="cat in categories" :key="cat.id" :value="cat.id">{{ cat.name }}</option>
            </select>
          </div>
          <div class="form-group"><label class="form-label">Jumlah Bait</label><input v-model.number="form.verse_count" type="number" class="input" min="1" required /></div>
        </div>
        <div class="form-row">
          <div class="form-group"><label class="form-label">Pencipta (opsional)</label><input v-model="form.author" class="input" /></div>
          <div class="form-group"><label class="form-label">Referensi Ayat (opsional)</label><input v-model="form.bible_reference" class="input" /></div>
          <div class="form-group"><label class="form-label">Kunci (opsional)</label><input v-model="form.key_signature" class="input" placeholder="e.g. C, G, Am" /></div>
        </div>
        <div class="form-group">
          <label class="form-label">Lirik</label>
          <textarea v-model="form.lyrics" class="input" rows="15" placeholder="Bait 1:&#10;Lirik bait pertama...&#10;&#10;Koor:&#10;Lirik koor..." required></textarea>
        </div>
        <p v-if="error" class="error-msg">{{ error }}</p>
        <p v-if="success" class="success-msg">{{ success }}</p>
        <div class="form-actions">
          <router-link to="/admin" class="btn btn-outline">← Kembali</router-link>
          <button type="submit" class="btn btn-primary" :disabled="saving">{{ saving ? 'Menyimpan...' : 'Simpan' }}</button>
        </div>
      </form>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { api } from '../../composables/useApi'

const route = useRoute()
const router = useRouter()
const isNew = computed(() => route.params.id === 'new')
const categories = ref([])
const form = ref({ number: '', title: '', lyrics: '', author: '', bible_reference: '', key_signature: '', verse_count: 1, category_id: '' })
const error = ref(''); const success = ref(''); const saving = ref(false)

async function handleSubmit() {
  saving.value = true; error.value = ''; success.value = ''
  try {
    if (isNew.value) { await api.createSong(form.value); success.value = 'Lagu berhasil ditambahkan!' }
    else { await api.updateSong(route.params.id, form.value); success.value = 'Lagu berhasil diperbarui!' }
    setTimeout(() => router.push('/admin'), 1500)
  } catch(e) { error.value = e.message || 'Gagal menyimpan' }
  finally { saving.value = false }
}

onMounted(async () => {
  const catData = await api.getCategories()
  categories.value = catData.data
  if (!isNew.value) {
    try {
      const songs = await api.getSongs({ per_page: 100 })
      const song = songs.data.find(s => s.id == route.params.id)
      if (song) {
        const detail = await api.getSong(song.number)
        Object.assign(form.value, detail.data)
      }
    } catch(e) { console.error(e) }
  }
})
</script>

<style scoped>
.edit-form { padding: var(--space-xl); }
.form-row { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: var(--space-md); }
.error-msg { color: var(--color-danger); font-size: 0.85rem; margin-bottom: var(--space-md); }
.success-msg { color: var(--color-success); font-size: 0.85rem; margin-bottom: var(--space-md); }
.form-actions { display: flex; justify-content: space-between; margin-top: var(--space-lg); }
</style>
