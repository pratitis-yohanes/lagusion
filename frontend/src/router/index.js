import { createRouter, createWebHistory } from 'vue-router'

const routes = [
  { path: '/', name: 'home', component: () => import('../views/HomeView.vue') },
  { path: '/songs', name: 'songs', component: () => import('../views/SongsView.vue') },
  { path: '/songs/:number', name: 'song-detail', component: () => import('../views/SongDetailView.vue'), props: true },
  { path: '/categories/:slug', name: 'category', component: () => import('../views/CategoryView.vue'), props: true },
  { path: '/search', name: 'search', component: () => import('../views/SearchView.vue') },
  { path: '/present/:number', name: 'present', component: () => import('../views/PresentView.vue'), props: true },
  { path: '/bookmarks', name: 'bookmarks', component: () => import('../views/BookmarksView.vue'), meta: { requiresAuth: true } },
  { path: '/login', name: 'login', component: () => import('../views/LoginView.vue') },
  { path: '/register', name: 'register', component: () => import('../views/RegisterView.vue') },
  { path: '/admin', name: 'admin', component: () => import('../views/admin/DashboardView.vue'), meta: { requiresAdmin: true } },
  { path: '/admin/songs/:id/edit', name: 'admin-song-edit', component: () => import('../views/admin/SongEditView.vue'), meta: { requiresAdmin: true }, props: true },
]

const router = createRouter({
  history: createWebHistory(),
  routes,
  scrollBehavior() { return { top: 0 } }
})

router.beforeEach((to, from, next) => {
  const token = localStorage.getItem('auth_token')
  const user = JSON.parse(localStorage.getItem('auth_user') || 'null')

  if (to.meta.requiresAuth && !token) {
    next({ name: 'login', query: { redirect: to.fullPath } })
  } else if (to.meta.requiresAdmin && (!user || user.role !== 'admin')) {
    next({ name: 'home' })
  } else {
    next()
  }
})

export default router
