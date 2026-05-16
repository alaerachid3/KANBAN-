import axios from 'axios'

/**
 * Instance Axios configurée pour l'API Symfony
 *
 * Configuration :
 * - baseURL : pointe vers le proxy Vite → Symfony (voir vite.config.js)
 * - Content-Type : JSON par défaut pour tous les appels
 */
const api = axios.create({
  baseURL: '/api',
  headers: {
    'Content-Type': 'application/json'
  }
})

/**
 * Intercepteur de requête (Request Interceptor)
 * Ajoute automatiquement le token JWT dans le header Authorization
 * de CHAQUE requête sortante, si un token est stocké dans localStorage.
 *
 * Format attendu par Symfony : "Authorization: Bearer {token}"
 */
api.interceptors.request.use(config => {
  const token = localStorage.getItem('jwt_token')
  if (token) {
    config.headers.Authorization = `Bearer ${token}`
  }
  return config
})

/**
 * Intercepteur de réponse (Response Interceptor)
 * Gère les erreurs d'authentification (401 Unauthorized) globalement :
 * Si Symfony renvoie 401, le token est invalide/expiré.
 * On efface le localStorage et on redirige vers /login.
 */
api.interceptors.response.use(
  response => response, // Réponse OK → passe normalement
  error => {
    if (error.response?.status === 401) {
      // Token expité ou invalide
      localStorage.removeItem('jwt_token')
      localStorage.removeItem('user_info')
      window.location.href = '/login' // Redirection forcée vers login
    }
    return Promise.reject(error)
  }
)

export default api
