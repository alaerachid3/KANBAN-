<template>
  <!-- App.vue : Composant racine -->
  <div class="app-container">
    <RouterView />
    <button class="theme-toggle-btn" @click="toggleTheme" :title="isDarkMode ? 'Passer en mode clair' : 'Passer en mode sombre'">
      {{ isDarkMode ? '☀️' : '🌙' }}
    </button>
  </div>
</template>

<script setup>
import { RouterView } from 'vue-router'
import { ref, onMounted } from 'vue'

const isDarkMode = ref(true)

function toggleTheme() {
  isDarkMode.value = !isDarkMode.value
  document.documentElement.setAttribute('data-theme', isDarkMode.value ? 'dark' : 'light')
  localStorage.setItem('theme', isDarkMode.value ? 'dark' : 'light')
}

onMounted(() => {
  const savedTheme = localStorage.getItem('theme')
  if (savedTheme) {
    isDarkMode.value = savedTheme === 'dark'
    document.documentElement.setAttribute('data-theme', savedTheme)
  }
})
</script>

<style>
.theme-toggle-btn {
  position: fixed;
  bottom: 24px;
  left: 24px;
  width: 48px;
  height: 48px;
  border-radius: 50%;
  background: var(--color-bg-secondary);
  border: 1px solid var(--color-border);
  color: var(--color-text-primary);
  font-size: 1.5rem;
  display: flex;
  align-items: center;
  justify-content: center;
  cursor: pointer;
  box-shadow: var(--shadow-md);
  z-index: 9999;
  transition: all var(--transition-normal);
}

.theme-toggle-btn:hover {
  transform: scale(1.1);
  box-shadow: var(--shadow-lg);
  border-color: var(--color-accent);
}
</style>
