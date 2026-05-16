import { createRouter, createWebHistory } from 'vue-router'
import { useAuthStore } from '../stores/auth'

/**
 * Configuration du Router Vue.js
 * Gère la navigation entre les 3 pages principales de l'application :
 * 1. /login         → Page de connexion (publique)
 * 2. /dashboard      → Liste des projets (privée)
 * 3. /kanban/:id     → Vue Kanban d'un projet (privée)
 */
const routes = [
  {
    path: '/',
    redirect: '/dashboard' // Redirection de la racine vers le dashboard
  },
  {
    path: '/login',
    name: 'Login',
    component: () => import('../views/LoginView.vue'),
    meta: { requiresAuth: false } // Page publique
  },
  {
    path: '/dashboard',
    name: 'Dashboard',
    component: () => import('../views/DashboardView.vue'),
    meta: { requiresAuth: true } // Page protégée : JWT requis
  },
  {
    path: '/kanban/:id', // :id = identifiant du projet
    name: 'Kanban',
    component: () => import('../views/KanbanView.vue'),
    meta: { requiresAuth: true } // Page protégée : JWT requis
  }
]

const router = createRouter({
  history: createWebHistory(), // URLs propres sans # (ex: /dashboard)
  routes
})

/**
 * Navigation Guard Global (garde de navigation)
 * Exécuté avant chaque changement de route.
 * Redirige vers /login si la route nécessite auth et que l'utilisateur n'est pas connecté.
 */
router.beforeEach((to, from, next) => {
  const authStore = useAuthStore()

  if (to.meta.requiresAuth && !authStore.isAuthenticated) {
    // Pas authentifié → rediriger vers login
    next('/login')
  } else if (to.path === '/login' && authStore.isAuthenticated) {
    // Déjà connecté → rediriger vers dashboard (évite d'afficher login si déjà connecté)
    next('/dashboard')
  } else {
    next() // Laisser passer
  }
})

export default router
