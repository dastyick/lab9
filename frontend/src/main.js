import { createApp } from 'vue'
import { createPinia } from 'pinia'
import router from './router'
import App from './App.vue'
import './assets/styles.css'
import { useHistoryStore } from './stores/historyStore'

const app = createApp(App)
const pinia = createPinia()

app.use(pinia)
app.use(router)

// Инициализация истории
const historyStore = useHistoryStore()
historyStore.initialize()

// Отслеживание переходов
router.afterEach((to) => {
  historyStore.trackPage(to.path)
})

app.mount('#app')
