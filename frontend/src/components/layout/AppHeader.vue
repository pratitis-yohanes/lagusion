<template>
  <header class="header">
    <div class="container header-inner">
      <router-link to="/" class="logo">
        <span class="logo-icon">🎵</span>
        <span class="logo-text">Lagu Sion</span>
      </router-link>

      <nav class="nav" :class="{ open: menuOpen }">
        <router-link to="/" class="nav-link" @click="menuOpen = false">Beranda</router-link>
        <router-link to="/songs" class="nav-link" @click="menuOpen = false">Daftar Lagu</router-link>
        <router-link to="/search" class="nav-link" @click="menuOpen = false">🔍 Cari</router-link>
        <router-link v-if="auth.isAuthenticated" to="/bookmarks" class="nav-link" @click="menuOpen = false">🔖 Bookmark</router-link>
        <router-link v-if="auth.isAdmin" to="/admin" class="nav-link nav-admin" @click="menuOpen = false">⚙️ Admin</router-link>

        <div class="nav-auth">
          <template v-if="auth.isAuthenticated">
            <span class="nav-user">{{ auth.user?.name }}</span>
            <button class="btn btn-outline btn-sm" @click="handleLogout">Logout</button>
          </template>
          <template v-else>
            <router-link to="/login" class="btn btn-outline btn-sm" @click="menuOpen = false">Masuk</router-link>
            <router-link to="/register" class="btn btn-primary btn-sm" @click="menuOpen = false">Daftar</router-link>
          </template>
        </div>
      </nav>

      <button class="menu-toggle" @click="menuOpen = !menuOpen" aria-label="Menu">
        <span :class="{ open: menuOpen }"></span>
      </button>
    </div>
  </header>
</template>

<script setup>
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import { useAuthStore } from '../../stores/authStore'

const auth = useAuthStore()
const router = useRouter()
const menuOpen = ref(false)

async function handleLogout() {
  await auth.logout()
  menuOpen.value = false
  router.push('/')
}
</script>

<style scoped>
.header {
  position: fixed; top: 0; left: 0; right: 0; z-index: 100;
  height: var(--header-height);
  background: rgba(10, 22, 40, 0.85);
  backdrop-filter: blur(20px);
  border-bottom: 1px solid var(--color-border-glass);
}
.header-inner {
  display: flex; align-items: center; justify-content: space-between;
  height: 100%;
}
.logo {
  display: flex; align-items: center; gap: var(--space-sm);
  font-family: var(--font-display); font-size: 1.3rem; font-weight: 700;
  color: var(--color-text-primary) !important; text-decoration: none;
}
.logo-icon { font-size: 1.5rem; }
.nav {
  display: flex; align-items: center; gap: var(--space-md);
}
.nav-link {
  font-size: 0.9rem; font-weight: 500; color: var(--color-text-secondary) !important;
  padding: var(--space-xs) var(--space-sm); border-radius: var(--radius-sm);
  transition: all var(--transition-fast);
}
.nav-link:hover, .nav-link.router-link-active {
  color: var(--color-text-primary) !important;
  background: var(--color-bg-glass);
}
.nav-admin { color: var(--color-gold) !important; }
.nav-auth { display: flex; align-items: center; gap: var(--space-sm); margin-left: var(--space-md); }
.nav-user { font-size: 0.85rem; color: var(--color-text-secondary); }
.menu-toggle { display: none; background: none; border: none; cursor: pointer; padding: 8px; }
.menu-toggle span, .menu-toggle span::before, .menu-toggle span::after {
  display: block; width: 24px; height: 2px; background: var(--color-text-primary);
  transition: all 0.3s; position: relative;
}
.menu-toggle span::before, .menu-toggle span::after { content: ''; position: absolute; }
.menu-toggle span::before { top: -7px; }
.menu-toggle span::after { top: 7px; }
.menu-toggle span.open { background: transparent; }
.menu-toggle span.open::before { top: 0; transform: rotate(45deg); }
.menu-toggle span.open::after { top: 0; transform: rotate(-45deg); }

@media (max-width: 768px) {
  .menu-toggle { display: block; }
  .nav {
    position: fixed; top: var(--header-height); left: 0; right: 0; bottom: 0;
    flex-direction: column; padding: var(--space-xl);
    background: var(--color-bg-primary); gap: var(--space-lg);
    transform: translateX(100%); transition: transform 0.3s ease;
  }
  .nav.open { transform: translateX(0); }
  .nav-auth { flex-direction: column; margin-left: 0; width: 100%; }
  .nav-auth .btn { width: 100%; justify-content: center; }
}
</style>
