<template>
  <!-- ================================================================
       LoginView.vue — Page de connexion / inscription
       Design : Split screen avec illustration + formulaire glassmorphism
       ================================================================ -->
  <div class="login-page">
    <!-- Fond animé avec bulles de dégradé -->
    <div class="bg-orbs">
      <div class="orb orb-1"></div>
      <div class="orb orb-2"></div>
      <div class="orb orb-3"></div>
    </div>

    <div class="login-container fade-in">
      <!-- En-tête du formulaire -->
      <div class="login-header">
        <div class="login-logo">
          <span class="logo-icon">⚡</span>
          <span class="logo-text">KanbanApp</span>
        </div>
        <h1 class="login-title">
          {{ isRegisterMode ? 'Créer un compte' : 'Bon retour !' }}
        </h1>
        <p class="login-subtitle">
          {{ isRegisterMode
            ? 'Rejoignez votre équipe sur KanbanApp'
            : 'Connectez-vous pour accéder à vos projets' }}
        </p>
      </div>

      <!-- Message d'erreur global -->
      <div v-if="errorMessage" class="alert-error fade-in">
        <span>⚠️ {{ errorMessage }}</span>
      </div>

      <!-- Message de succès -->
      <div v-if="successMessage" class="alert-success fade-in">
        <span>✅ {{ successMessage }}</span>
      </div>

      <!-- Formulaire -->
      <form @submit.prevent="handleSubmit" class="login-form">
        <!-- Champ Nom (mode inscription seulement) -->
        <div v-if="isRegisterMode" class="form-group">
          <label class="form-label">Nom complet</label>
          <input
            v-model="formData.nom"
            type="text"
            class="form-input"
            placeholder="Alice Dupont"
            required
            autocomplete="name"
          />
        </div>

        <!-- Champ Email -->
        <div class="form-group">
          <label class="form-label">Adresse email</label>
          <input
            v-model="formData.email"
            type="email"
            class="form-input"
            placeholder="alice@example.com"
            required
            autocomplete="email"
          />
        </div>

        <!-- Champ Mot de passe -->
        <div class="form-group">
          <label class="form-label">Mot de passe</label>
          <div class="input-wrapper">
            <input
              v-model="formData.mot_de_passe"
              :type="showPassword ? 'text' : 'password'"
              class="form-input"
              placeholder="••••••••"
              required
              :minlength="isRegisterMode ? 6 : 1"
              autocomplete="current-password"
            />
            <button type="button" class="toggle-password" @click="showPassword = !showPassword">
              {{ showPassword ? '🙈' : '👁️' }}
            </button>
          </div>
        </div>

        <!-- Note : Le rôle admin est créé uniquement via la commande Symfony -->

        <!-- Bouton de soumission -->
        <button type="submit" class="btn btn-primary btn-full" :disabled="isLoading">
          <span v-if="isLoading" class="loading-spinner"></span>
          <span v-else>
            {{ isRegisterMode ? '🚀 Créer mon compte' : '🔐 Se connecter' }}
          </span>
        </button>
      </form>

      <!-- Lien basculer inscription / connexion -->
      <div class="login-footer">
        <p>
          {{ isRegisterMode ? 'Déjà un compte ?' : 'Pas encore de compte ?' }}
          <button class="link-btn" @click="toggleMode">
            {{ isRegisterMode ? 'Se connecter' : "S'inscrire" }}
          </button>
        </p>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, reactive } from 'vue'
import { useRouter } from 'vue-router'
import { useAuthStore } from '../stores/auth'

const router = useRouter()
const authStore = useAuthStore()

// ── État local ──────────────────────────────────────────────────────
const isRegisterMode = ref(false)
const isLoading      = ref(false)
const errorMessage   = ref('')
const successMessage = ref('')
const showPassword   = ref(false)

/** Données du formulaire (liées avec v-model) */
const formData = reactive({
  nom:          '',
  email:        '',
  mot_de_passe: ''
})

// ── Méthodes ─────────────────────────────────────────────────────────

/** Bascule entre les modes connexion et inscription */
function toggleMode() {
  isRegisterMode.value = !isRegisterMode.value
  errorMessage.value   = ''
  successMessage.value = ''
}

/**
 * Gestionnaire de soumission du formulaire.
 * Appelle login() ou register() selon le mode actif.
 */
async function handleSubmit() {
  errorMessage.value   = ''
  successMessage.value = ''
  isLoading.value      = true

  try {
    if (isRegisterMode.value) {
      // Mode inscription : appel POST /api/register
      await authStore.register({
        nom:          formData.nom,
        email:        formData.email,
        mot_de_passe: formData.mot_de_passe
        // rôle = ROLE_USER automatiquement (l'admin se crée via CLI)
      })
      successMessage.value = 'Compte créé ! Vous pouvez maintenant vous connecter.'
      isRegisterMode.value = false
      formData.nom         = ''
      formData.mot_de_passe = ''
    } else {
      // Mode connexion : appel POST /api/login_check
      await authStore.login(formData.email, formData.mot_de_passe)
      // Redirection vers le dashboard après connexion réussie
      router.push('/dashboard')
    }
  } catch (error) {
    // Extraire le message d'erreur de la réponse API
    const status = error.response?.status
    if (status === 401) {
      errorMessage.value = 'Email ou mot de passe incorrect.'
    } else if (status === 409) {
      errorMessage.value = 'Cet email est déjà utilisé.'
    } else if (status === 400) {
      errorMessage.value = error.response?.data?.error || 'Données invalides.'
    } else {
      errorMessage.value = 'Erreur de connexion au serveur. Vérifiez que Symfony est démarré.'
    }
  } finally {
    isLoading.value = false
  }
}
</script>

<style scoped>
/* ── Page Login ───────────────────────────────────────────────────── */
.login-page {
  min-height: 100vh;
  display: flex;
  align-items: center;
  justify-content: center;
  position: relative;
  overflow: hidden;
  padding: var(--spacing-lg);
}

/* Fond avec orbes de lumière animées */
.bg-orbs {
  position: absolute;
  inset: 0;
  pointer-events: none;
}

.orb {
  position: absolute;
  border-radius: 50%;
  filter: blur(80px);
  opacity: 0.3;
  animation: float 8s ease-in-out infinite;
}

.orb-1 {
  width: 400px;
  height: 400px;
  background: radial-gradient(circle, #7c5cbf, transparent);
  top: -100px;
  right: -100px;
  animation-delay: 0s;
}

.orb-2 {
  width: 300px;
  height: 300px;
  background: radial-gradient(circle, #3b82f6, transparent);
  bottom: -80px;
  left: -80px;
  animation-delay: 3s;
}

.orb-3 {
  width: 200px;
  height: 200px;
  background: radial-gradient(circle, #8b5cf6, transparent);
  top: 50%;
  left: 30%;
  animation-delay: 6s;
}

@keyframes float {
  0%, 100% { transform: translateY(0) scale(1); }
  50%       { transform: translateY(-20px) scale(1.05); }
}

/* ── Conteneur principal du formulaire ──────────────────────────── */
.login-container {
  background: rgba(26, 24, 37, 0.85);
  backdrop-filter: blur(20px);
  border: 1px solid var(--color-border);
  border-radius: var(--radius-xl);
  padding: var(--spacing-2xl);
  width: 100%;
  max-width: 440px;
  box-shadow: var(--shadow-lg), var(--shadow-glow);
  position: relative;
  z-index: 1;
}

/* Logo */
.login-logo {
  display: flex;
  align-items: center;
  gap: 10px;
  margin-bottom: var(--spacing-lg);
}

.logo-icon {
  font-size: 1.75rem;
  filter: drop-shadow(0 0 10px var(--color-accent));
}

.logo-text {
  font-size: 1.4rem;
  font-weight: 800;
  background: linear-gradient(135deg, var(--color-accent-light), #a78bfa);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  background-clip: text;
}

.login-title {
  font-size: 1.75rem;
  margin-bottom: var(--spacing-xs);
}

.login-subtitle {
  color: var(--color-text-muted);
  font-size: 0.9rem;
  margin-bottom: var(--spacing-lg);
}

/* Alertes */
.alert-error,
.alert-success {
  padding: 12px 16px;
  border-radius: var(--radius-md);
  font-size: 0.875rem;
  margin-bottom: var(--spacing-md);
}

.alert-error {
  background: rgba(248, 113, 113, 0.1);
  border: 1px solid rgba(248, 113, 113, 0.3);
  color: var(--color-danger);
}

.alert-success {
  background: rgba(74, 222, 128, 0.1);
  border: 1px solid rgba(74, 222, 128, 0.3);
  color: var(--color-success);
}

/* Formulaire */
.login-form {
  display: flex;
  flex-direction: column;
  gap: var(--spacing-md);
}

/* Input wrapper pour le bouton voir/cacher mot de passe */
.input-wrapper {
  position: relative;
}

.input-wrapper .form-input {
  padding-right: 48px;
}

.toggle-password {
  position: absolute;
  right: 12px;
  top: 50%;
  transform: translateY(-50%);
  background: none;
  border: none;
  cursor: pointer;
  font-size: 1rem;
  padding: 4px;
  opacity: 0.7;
  transition: opacity var(--transition-fast);
}

.toggle-password:hover {
  opacity: 1;
}

/* Footer avec lien */
.login-footer {
  margin-top: var(--spacing-lg);
  text-align: center;
  font-size: 0.875rem;
  color: var(--color-text-muted);
}

.link-btn {
  background: none;
  border: none;
  color: var(--color-accent-light);
  cursor: pointer;
  font-size: inherit;
  font-weight: 600;
  text-decoration: underline;
  transition: color var(--transition-fast);
}

.link-btn:hover {
  color: var(--color-accent);
}
</style>
