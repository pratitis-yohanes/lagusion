<template>
  <div class="auth-page section">
    <div class="container">
      <div class="auth-card glass-card animate-fade-in">
        <h1 class="auth-title">Daftar Akun</h1>
        <p class="auth-desc">Buat akun untuk menyimpan dan bookmark lagu favorit</p>
        <form @submit.prevent="handleRegister" class="auth-form">
          <div class="form-group">
            <label class="form-label">Nama</label>
            <input v-model="name" type="text" class="input" placeholder="Nama lengkap" required />
          </div>
          <div class="form-group">
            <label class="form-label">Email</label>
            <input v-model="email" type="email" class="input" placeholder="email@contoh.com" required />
          </div>
          <div class="form-group">
            <label class="form-label">Password</label>
            <input v-model="password" type="password" class="input" placeholder="Minimal 6 karakter" required />
          </div>
          <div class="form-group">
            <label class="form-label">Konfirmasi Password</label>
            <input v-model="passwordConfirm" type="password" class="input" placeholder="Ulangi password" required />
          </div>
          <p v-if="error" class="error-msg">{{ error }}</p>
          <button type="submit" class="btn btn-primary btn-lg" style="width:100%;justify-content:center" :disabled="loading">
            {{ loading ? 'Memproses...' : 'Daftar' }}
          </button>
        </form>
        <p class="auth-link">Sudah punya akun? <router-link to="/login">Masuk di sini</router-link></p>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import { useAuthStore } from '../stores/authStore'

const auth = useAuthStore()
const router = useRouter()
const name = ref(''); const email = ref(''); const password = ref(''); const passwordConfirm = ref('')
const error = ref(''); const loading = ref(false)

async function handleRegister() {
  loading.value = true; error.value = ''
  try {
    await auth.register(name.value, email.value, password.value, passwordConfirm.value)
    router.push('/')
  } catch(e) { error.value = e.message || 'Registrasi gagal' }
  finally { loading.value = false }
}
</script>

<style scoped>
.auth-card { max-width: 440px; margin: 0 auto; padding: var(--space-2xl); }
.auth-title { text-align: center; margin-bottom: var(--space-xs); }
.auth-desc { text-align: center; color: var(--color-text-secondary); margin-bottom: var(--space-xl); font-size: 0.9rem; }
.error-msg { color: var(--color-danger); font-size: 0.85rem; margin-bottom: var(--space-md); }
.auth-link { text-align: center; margin-top: var(--space-lg); font-size: 0.9rem; color: var(--color-text-secondary); }
</style>
