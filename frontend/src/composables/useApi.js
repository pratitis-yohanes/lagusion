const API_BASE = '/api/v1'

function getHeaders() {
  const headers = { 'Content-Type': 'application/json', 'Accept': 'application/json' }
  const token = localStorage.getItem('auth_token')
  if (token) headers['Authorization'] = `Bearer ${token}`
  return headers
}

async function request(url, options = {}) {
  const res = await fetch(`${API_BASE}${url}`, { headers: getHeaders(), ...options })
  const data = await res.json()
  if (!res.ok) throw { status: res.status, ...data }
  return data
}

export const api = {
  // Songs
  getSongs: (params = {}) => {
    const qs = new URLSearchParams(params).toString()
    return request(`/songs${qs ? '?' + qs : ''}`)
  },
  getSong: (number) => request(`/songs/${number}`),
  getRandomSong: () => request('/songs/random'),

  // Categories
  getCategories: () => request('/categories'),
  getCategory: (slug) => request(`/categories/${slug}`),

  // Search
  search: (q) => request(`/search?q=${encodeURIComponent(q)}`),

  // Stats
  getStats: () => request('/stats'),

  // Auth
  login: (data) => request('/auth/login', { method: 'POST', body: JSON.stringify(data) }),
  register: (data) => request('/auth/register', { method: 'POST', body: JSON.stringify(data) }),
  logout: () => request('/auth/logout', { method: 'POST' }),
  getUser: () => request('/auth/user'),

  // Bookmarks
  getBookmarks: () => request('/bookmarks'),
  addBookmark: (data) => request('/bookmarks', { method: 'POST', body: JSON.stringify(data) }),
  removeBookmark: (id) => request(`/bookmarks/${id}`, { method: 'DELETE' }),

  // Admin
  createSong: (data) => request('/admin/songs', { method: 'POST', body: JSON.stringify(data) }),
  updateSong: (id, data) => request(`/admin/songs/${id}`, { method: 'PUT', body: JSON.stringify(data) }),
  deleteSong: (id) => request(`/admin/songs/${id}`, { method: 'DELETE' }),
}
