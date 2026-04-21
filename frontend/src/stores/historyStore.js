import { defineStore } from 'pinia'
import { ref, computed } from 'vue'

export const useHistoryStore = defineStore('history', () => {
  const sessionHistory = ref({})
  const totalHistory = ref({})

  const pageNames = {
    '/': 'Главная',
    '/album': 'Фотоальбом',
    '/interests': 'Интересы',
    '/contact': 'Контакт',
    '/test': 'Тест',
    '/history': 'История просмотра',
    '/table': 'Таблица',
    '/blog': 'Блог' 
  }

  // Методы для работы с Cookies
  const setCookie = (name, value, expirationDays = 365) => {
    const date = new Date()
    date.setTime(date.getTime() + (expirationDays * 24 * 60 * 60 * 1000))
    const expires = `expires=${date.toUTCString()}`
    document.cookie = `${name}=${encodeURIComponent(JSON.stringify(value))};${expires};path=/`
  }

  const getCookie = (name) => {
    const nameEQ = name + "="
    const ca = document.cookie.split(';')
    for (let i = 0; i < ca.length; i++) {
      let c = ca[i]
      while (c.charAt(0) === ' ') c = c.substring(1, c.length)
      if (c.indexOf(nameEQ) === 0) {
        const cookieValue = decodeURIComponent(c.substring(nameEQ.length, c.length))
        try {
          return JSON.parse(cookieValue)
        } catch {
          return cookieValue
        }
      }
    }
    return null
  }

  // Инициализация - вызывается ОДИН раз при старте приложения
  const initialize = () => {
    // sessionHistory всегда пустой при запуске (только текущая сессия)
    
    // Загружаем общую историю из Cookies
    const totalSaved = getCookie('totalHistory')
    if (totalSaved) {
      totalHistory.value = totalSaved
    }

    console.log('History store initialized')
  }

  // Отслеживание страницы - вызывается при КАЖДОМ переходе
  const trackPage = (path) => {
    const pageKey = path || '/'

    // Сессионная история (только в памяти)
    sessionHistory.value[pageKey] = (sessionHistory.value[pageKey] || 0) + 1

    // Общая история (Cookies)
    totalHistory.value[pageKey] = (totalHistory.value[pageKey] || 0) + 1
    setCookie('totalHistory', totalHistory.value)

    console.log(`Tracked: ${pageKey}, Session: ${sessionHistory.value[pageKey]}, Total: ${totalHistory.value[pageKey]}`)
  }

  const clearSession = () => {
    sessionHistory.value = {}
  }

  const clearTotal = () => {
    totalHistory.value = {}
    setCookie('totalHistory', '', -1) // Удаляем cookie
  }

  // Getters
  const getSessionHistory = computed(() => {
    return Object.keys(pageNames).map(path => ({
      name: pageNames[path],
      count: sessionHistory.value[path] || 0
    }))
  })

  const getTotalHistory = computed(() => {
    return Object.keys(pageNames).map(path => ({
      name: pageNames[path],
      count: totalHistory.value[path] || 0
    }))
  })

  const hasSessionData = computed(() => {
    return Object.values(sessionHistory.value).some(count => count > 0)
  })

  const hasTotalData = computed(() => {
    return Object.values(totalHistory.value).some(count => count > 0)
  })

  return {
    sessionHistory,
    totalHistory,
    initialize,
    trackPage,
    clearSession,
    clearTotal,
    getSessionHistory,
    getTotalHistory,
    hasSessionData,
    hasTotalData,
    setCookie,
    getCookie
  }
})
