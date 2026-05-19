<template>
  <footer class="footer">
    <div class="container footer-inner">
      <div class="footer-brand">
        <span class="logo-icon">🎵</span>
        <span>Lagu Sion Digital</span>
        <p class="footer-desc">Koleksi himne resmi Gereja Masehi Advent Hari Ketujuh</p>
      </div>
      <div class="footer-links">
        <router-link to="/">Beranda</router-link>
        <router-link to="/songs">Daftar Lagu</router-link>
        <router-link to="/search">Pencarian</router-link>
      </div>
      <p class="footer-copy">&copy; {{ new Date().getFullYear() }} Lagu Sion Digital — GMAHK</p>
    </div>
  </footer>
</template>

<style scoped>
.footer {
  border-top: 1px solid var(--color-border-glass);
  padding: var(--space-xl) 0;
  margin-top: var(--space-3xl);
}
.footer-inner { text-align: center; }
.footer-brand {
  font-family: var(--font-display); font-size: 1.1rem; font-weight: 600;
  display: flex; align-items: center; justify-content: center; gap: var(--space-sm);
  margin-bottom: var(--space-sm);
}
.footer-desc { font-size: 0.8rem; color: var(--color-text-muted); margin-top: var(--space-xs); }
.footer-links {
  display: flex; justify-content: center; gap: var(--space-lg);
  margin: var(--space-md) 0; font-size: 0.85rem;
}
.footer-copy { font-size: 0.75rem; color: var(--color-text-muted); }
</style>
