<template>
  <div class="present" @click="nextVerse" @mousemove="showControls" @keydown="handleKey" tabindex="0" ref="presentEl">
    <div class="present-controls" :class="{ hidden: !controlsVisible }">
      <div class="present-header">
        <span class="present-badge">LS {{ song?.number }}</span>
        <h2 class="present-title">{{ song?.title }}</h2>
        <button @click.stop="exitPresent" class="btn btn-outline btn-sm">✕ Keluar</button>
      </div>
      <div class="present-progress">
        <span v-for="(v, i) in verses" :key="i" class="dot" :class="{ active: i === currentVerse }" @click.stop="currentVerse = i"></span>
      </div>
    </div>

    <div class="present-body">
      <transition name="verse" mode="out-in">
        <div class="verse-display" :key="currentVerse">
          <p class="verse-label" v-if="verses[currentVerse]?.label">{{ verses[currentVerse]?.label }}</p>
          <p class="verse-text">{{ verses[currentVerse]?.text }}</p>
        </div>
      </transition>
    </div>

    <div class="present-footer" :class="{ hidden: !controlsVisible }">
      <span>{{ currentVerse + 1 }} / {{ verses.length }}</span>
      <span>← → Navigasi | ESC Keluar | F11 Fullscreen</span>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted, onUnmounted } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { api } from '../composables/useApi'

const props = defineProps({ number: [String, Number] })
const route = useRoute()
const router = useRouter()
const song = ref(null)
const currentVerse = ref(0)
const controlsVisible = ref(true)
const presentEl = ref(null)
let hideTimer = null

const verses = computed(() => {
  if (!song.value?.lyrics) return []
  const parts = song.value.lyrics.split(/\n\n+/)
  return parts.map(p => {
    const lines = p.trim().split('\n')
    const firstLine = lines[0]
    if (/^(Bait|Koor|Chorus|Reff)/i.test(firstLine)) {
      return { label: firstLine.replace(/:$/, ''), text: lines.slice(1).join('\n') }
    }
    return { label: '', text: p.trim() }
  }).filter(v => v.text)
})

function nextVerse() { if (currentVerse.value < verses.value.length - 1) currentVerse.value++ }
function prevVerse() { if (currentVerse.value > 0) currentVerse.value-- }
function exitPresent() { router.back() }

function handleKey(e) {
  if (e.key === 'ArrowRight' || e.key === ' ') { e.preventDefault(); nextVerse() }
  else if (e.key === 'ArrowLeft') { e.preventDefault(); prevVerse() }
  else if (e.key === 'Escape') exitPresent()
}

function showControls() {
  controlsVisible.value = true
  clearTimeout(hideTimer)
  hideTimer = setTimeout(() => { controlsVisible.value = false }, 3000)
}

onMounted(async () => {
  try {
    const data = await api.getSong(props.number || route.params.number)
    song.value = data.data
  } catch(e) { router.back() }
  presentEl.value?.focus()
  showControls()
  document.addEventListener('keydown', handleKey)
})

onUnmounted(() => { document.removeEventListener('keydown', handleKey); clearTimeout(hideTimer) })
</script>

<style scoped>
.present {
  position: fixed; top: 0; left: 0; right: 0; bottom: 0; z-index: 9999;
  background: #000; color: #fff; display: flex; flex-direction: column;
  cursor: pointer; outline: none;
}
.present-controls, .present-footer {
  transition: opacity 0.5s; padding: var(--space-md) var(--space-xl);
}
.present-controls.hidden, .present-footer.hidden { opacity: 0; }
.present-header { display: flex; align-items: center; gap: var(--space-md); }
.present-badge { font-size: 1.1rem; font-weight: 700; color: var(--color-gold); }
.present-title { flex: 1; font-size: 1.2rem; font-family: var(--font-display); }
.present-progress { display: flex; justify-content: center; gap: 8px; margin-top: var(--space-sm); }
.dot { width: 10px; height: 10px; border-radius: 50%; background: rgba(255,255,255,0.2); cursor: pointer; transition: all 0.3s; }
.dot.active { background: var(--color-gold); transform: scale(1.3); }
.present-body { flex: 1; display: flex; align-items: center; justify-content: center; padding: var(--space-2xl); }
.verse-display { text-align: center; max-width: 900px; }
.verse-label { font-size: 1.1rem; color: var(--color-gold); margin-bottom: var(--space-lg); font-weight: 600; }
.verse-text { font-size: 2.5rem; line-height: 1.6; font-family: var(--font-display); white-space: pre-line; }
.present-footer { text-align: center; font-size: 0.8rem; color: rgba(255,255,255,0.4); display: flex; justify-content: space-between; }

.verse-enter-active, .verse-leave-active { transition: all 0.3s ease; }
.verse-enter-from { opacity: 0; transform: translateX(30px); }
.verse-leave-to { opacity: 0; transform: translateX(-30px); }

@media (max-width: 768px) { .verse-text { font-size: 1.5rem; } }
</style>
