import { defineStore } from 'pinia'
import { ref, computed } from 'vue'
import api from '../services/api'

/**
 * Store Pinia : Authentification
 * Gère l'état de connexion de l'utilisateur dans toute l'application.
 *
 * Données stockées dans localStorage pour persister entre les rafraîchissements :
 * - jwt_token   : le token JWT renvoyé par Symfony
 * - user_info   : les infos de l'utilisateur (id, nom, email, roles)
 */
export const useAuthStore = defineStore('auth', () => {
  // ================================================================
  // État réactif (State)
  // ================================================================

  /** Token JWT actuel (null si non connecté) */
  const token = ref(localStorage.getItem('jwt_token') || null)

  /** Informations de l'utilisateur connecté */
  const user = ref(JSON.parse(localStorage.getItem('user_info') || 'null'))

  // ================================================================
  // Propriétés calculées (Getters)
  // ================================================================

  /** Vrai si l'utilisateur est connecté (token présent) */
  const isAuthenticated = computed(() => !!token.value)

  /** Vrai si l'utilisateur a le rôle ROLE_ADMIN */
  const isAdmin = computed(() => user.value?.roles?.includes('ROLE_ADMIN') ?? false)

  // ================================================================
  // Actions
  // ================================================================

  /**
   * Connexion de l'utilisateur.
   * Envoie POST /api/login_check à Symfony avec email + mot_de_passe.
   * Symfony (via LexikJWT) retourne : { "token": "eyJ..." }
   * On stocke le token et on récupère les infos du profil.
   *
   * @param {string} email
   * @param {string} motDePasse
   * @throws {Error} Si les credentials sont incorrects
   */
  async function login(email, motDePasse) {
    const response = await api.post('/login_check', {
      email: email,
      mot_de_passe: motDePasse
    })

    const jwtToken = response.data.token

    // Stocker le token
    token.value = jwtToken
    localStorage.setItem('jwt_token', jwtToken)

    // Récupérer les infos de l'utilisateur connecté via GET /api/me
    await fetchUserInfo()
  }

  /**
   * Récupère les informations de l'utilisateur connecté.
   * Appelé après chaque login.
   */
  async function fetchUserInfo() {
    const response = await api.get('/me')
    user.value = response.data
    localStorage.setItem('user_info', JSON.stringify(response.data))
  }

  /**
   * Déconnexion de l'utilisateur.
   * Efface le token et les infos du localStorage.
   * JWT est stateless → pas besoin d'appel API pour invalider le token.
   */
  function logout() {
    token.value = null
    user.value = null
    localStorage.removeItem('jwt_token')
    localStorage.removeItem('user_info')
  }

  /**
   * Inscription d'un nouvel utilisateur.
   *
   * @param {Object} userData - { nom, email, mot_de_passe, role }
   */
  async function register(userData) {
    const response = await api.post('/register', userData)
    return response.data
  }

  return {
    token,
    user,
    isAuthenticated,
    isAdmin,
    login,
    logout,
    register,
    fetchUserInfo
  }
})
