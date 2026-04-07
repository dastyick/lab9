<template>
  <div class="flex flex-col min-h-screen">
    <header class="bg-gradient-to-r from-[#6B46C1] to-[#38A169] text-white shadow-lg">
      <nav class="container mx-auto px-4 py-4">
        <ul class="flex flex-wrap gap-4 justify-center">
          <li><router-link to="/" class="nav-link">Главная</router-link></li>
          <li><router-link to="/album" class="nav-link">Фотоальбом</router-link></li>
          <li><router-link to="/interests" class="nav-link">Мои интересы</router-link></li>
          <li><router-link to="/contact" class="nav-link">Контакт</router-link></li>
          <li><router-link to="/test" class="nav-link">Тест</router-link></li>
          <li><router-link to="/history" class="nav-link">История</router-link></li>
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
</script>

<style scoped>
.nav-link {
  @apply px-4 py-2 rounded-lg transition-all duration-300 hover:bg-white hover:bg-opacity-20;
}

.nav-link.router-link-active {
  @apply bg-white bg-opacity-20 font-bold;
}
</style>
