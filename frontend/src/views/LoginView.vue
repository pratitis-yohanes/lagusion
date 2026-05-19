<template>
  <div class="auth-page section">
    <div class="container">
      <div class="auth-card glass-card animate-fade-in">
        <h1 class="auth-title">Masuk</h1>
        <p class="auth-desc">Masuk untuk menyimpan lagu favorit Anda</p>
        <form @submit.prevent="handleLogin" class="auth-form">
          <div class="form-group">
            <label class="form-label">Email</label>
            <input v-model="email" type="email" class="input" placeholder="email@contoh.com" required />
          </div>
          <div class="form-group">
            <label class="form-label">Password</label>
            <input v-model="password" type="password" class="input" placeholder="••••••" required />
          </div>
          <p v-if="error" class="error-msg">{{ error }}</p>
          <button type="submit" class="btn btn-primary btn-lg" style="width:100%;justify-content:center" :disabled="loading">
            {{ loading ? 'Memproses...' : 'Masuk' }}
          </button>
        </form>
        <p class="auth-link">Belum punya akun? <router-link to="/register">Daftar di sini</router-link></p>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue'
import { useRouter, useRoute } from 'vue-router'
import { useAuthStore } from '../stores/authStore'

const auth = useAuthStore()
const router = useRouter()
const route = useRoute()
const email = ref('')
const password = ref('')
const error = ref('')
const loading = ref(false)

async function handleLogin() {
  loading.value = true; error.value = ''
  try {
    await auth.login(email.value, password.value)
    router.push(route.query.redirect || '/')
  } catch(e) { error.value = e.message || 'Email atau password salah' }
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
