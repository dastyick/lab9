<template>
  <div class="flex flex-col min-h-screen">
    <header class="bg-gradient-to-r from-[#6B46C1] to-[#38A169] text-white shadow-lg relative z-50">
      
        <ClockComponent />

      <nav class="container mx-auto px-4 py-4 relative z-20">
        <ul class="flex flex-wrap gap-4 justify-center items-center">
          
          <!-- Обычные ссылки -->
          <li><router-link to="/" class="nav-link">Главная</router-link></li>
          <li><router-link to="/album" class="nav-link">Фотоальбом</router-link></li>
          
          <!-- Ссылка с выпадающим меню -->
          <li 
            class="relative group" 
            @mouseenter="openDropdown = 'interests'" 
            @mouseleave="openDropdown = null"
          >
            <router-link 
              to="/interests" 
              class="nav-link cursor-pointer"
            >
              Мои интересы
            </router-link>

            <!-- Выпадающее меню -->
            <div 
              v-if="openDropdown === 'interests'"
              class="absolute top-full left-1/2 -translate-x-1/2 pt-4 w-48 z-50"
            >
              <div class="bg-white rounded-lg shadow-xl border border-gray-100 overflow-hidden py-2">
                <a
                  v-for="item in interestMenuItems"
                  :key="item.anchor"
                  :href="'/interests' + item.anchor"
                  class="block px-4 py-2 text-gray-700 text-sm hover:bg-[#EDE9FE] hover:text-[#6B46C1] transition-colors text-center"
                >
                  {{ item.label }}
                </a>
              </div>
            </div>
          </li>

          <!-- Остальные ссылки -->
          <li><router-link to="/contact" class="nav-link">Контакт</router-link></li>
          <li><router-link to="/test" class="nav-link">Тест</router-link></li>
          <li><router-link to="/history" class="nav-link">История</router-link></li>
          <li><router-link to="/table" class="nav-link">Таблица</router-link></li>
          <li><router-link to="/blog" class="nav-link">Блог</router-link></li>
          <li><router-link to="/guestbook" class="nav-link">Гостевая книга</router-link></li>
          <li><router-link to="/testresults" class ="nav-link">Результаты Теста</router-link></li>
        </ul>
      </nav>
    </header>

    <main class="flex-grow">
      <router-view />
    </main>

    <footer class="bg-gray-800 text-white py-6">
      <div class="container mx-auto px-4 text-center">
        <p>&copy; 2026 Лабораторная работа №8. Все права защищены.</p>
      </div>
    </footer>
  </div>
</template>

<script setup>
import { ref } from 'vue'
import ClockComponent from './views/ClockComponent.vue'

// Состояние открытого меню
const openDropdown = ref(null)

// Пункты выпадающего меню
const interestMenuItems = ref([
  { anchor: '#music', label: 'Музыка' },
  { anchor: '#games', label: 'Игры' },
  { anchor: '#films', label: 'Фильмы' },
])
</script>

<style scoped>
.nav-link {
  @apply px-4 py-2 rounded-lg transition-all duration-300 hover:bg-white hover:bg-opacity-20 block;
}

.nav-link.router-link-active {
  @apply bg-white bg-opacity-20 font-bold;
}
</style>