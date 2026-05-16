import { createApp } from 'vue'
import { createPinia } from 'pinia'
import router from './router'
import App from './App.vue'
import './style.css'

// Créer l'application Vue
const app = createApp(App)

// Activer Pinia (gestion d'état)
app.use(createPinia())

// Activer Vue Router (navigation SPA)
app.use(router)

// Monter l'application sur l'élément #app dans index.html
app.mount('#app')
