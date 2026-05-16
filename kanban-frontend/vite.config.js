import { defineConfig } from 'vite'
import vue from '@vitejs/plugin-vue'

// Configuration Vite pour le projet Kanban
// https://vitejs.dev/config/
export default defineConfig({
  plugins: [vue()],
  server: {
    port: 5173,       // Port fixe du serveur de développement Vue.js
    strictPort: false, // false = si 5173 est occupé, Vite prend le suivant (5174, 5175...)

    // ─── Proxy Vite → Symfony ────────────────────────────────────────────────
    // Toutes les requêtes /api/* faites depuis le navigateur sont redirigées
    // vers Symfony. Le navigateur ne voit jamais le changement d'origine
    // → problème CORS complètement éliminé en développement.
    proxy: {
      '/api': {
        target: 'http://127.0.0.1:8000', // Serveur Symfony
        changeOrigin: true,
        secure: false,
        // Pas de rewrite : /api/login_check → http://127.0.0.1:8000/api/login_check
      }
    }
  }
})


