import { defineStore } from 'pinia'
import { ref, computed } from 'vue'
import { api } from '../composables/useApi'

export const useAuthStore = defineStore('auth', () => {
  const user = ref(JSON.parse(localStorage.getItem('auth_user') || 'null'))
  const token = ref(localStorage.getItem('auth_token') || null)

  const isAuthenticated = computed(() => !!token.value)
  const isAdmin = computed(() => user.value?.role === 'admin')

  async function login(email, password) {
    const data = await api.login({ email, password })
    user.value = data.user
    token.value = data.token
    localStorage.setItem('auth_user', JSON.stringify(data.user))
    localStorage.setItem('auth_token', data.token)
    return data
  }

  async function register(name, email, password, password_confirmation) {
    const data = await api.register({ name, email, password, password_confirmation })
    user.value = data.user
    token.value = data.token
    localStorage.setItem('auth_user', JSON.stringify(data.user))
    localStorage.setItem('auth_token', data.token)
    return data
  }

  async function logout() {
    try { await api.logout() } catch(e) { /* ignore */ }
    user.value = null
    token.value = null
    localStorage.removeItem('auth_user')
    localStorage.removeItem('auth_token')
  }

  return { user, token, isAuthenticated, isAdmin, login, register, logout }
})
