import { defineStore } from 'pinia'
import { ref } from 'vue'
import { api } from '../composables/useApi'

export const useBookmarkStore = defineStore('bookmarks', () => {
  const bookmarks = ref([])
  const loading = ref(false)

  async function fetchBookmarks() {
    loading.value = true
    try {
      const data = await api.getBookmarks()
      bookmarks.value = data.data || []
    } catch(e) { /* ignore if not logged in */ }
    finally { loading.value = false }
  }

  async function addBookmark(songId, notes = null) {
    const data = await api.addBookmark({ song_id: songId, notes })
    await fetchBookmarks()
    return data
  }

  async function removeBookmark(id) {
    await api.removeBookmark(id)
    bookmarks.value = bookmarks.value.filter(b => b.id !== id)
  }

  function isBookmarked(songId) {
    return bookmarks.value.some(b => b.song?.id === songId)
  }

  function getBookmarkId(songId) {
    return bookmarks.value.find(b => b.song?.id === songId)?.id
  }

  return { bookmarks, loading, fetchBookmarks, addBookmark, removeBookmark, isBookmarked, getBookmarkId }
})
