<template>
  <div class="bg-gradient-to-br from-[#EDE9FE] to-[#F0FFF4] min-h-[calc(100vh-140px)] flex justify-center p-4">
    <div class="bg-white min-h-[800px] w-full max-w-[1000px] mx-auto p-8 rounded-lg shadow-lg" v-if="loaded">
      
      <h1 class="text-center mb-8 text-4xl font-bold bg-gradient-to-r from-[#6B46C1] to-[#38A169] bg-clip-text text-transparent">
        Мои интересы
      </h1>

      <!-- Навигация -->
      <div class="border border-[#E2E8F0] bg-gray-50 m-auto p-5 mb-8 rounded-lg">
        <ul class="flex flex-col gap-3 p-0 list-none m-0">
          <li class="m-0">
            <a href="#music" class="block no-underline py-3 px-5 bg-white rounded-lg text-center text-base transition-all duration-300 hover:bg-[#EDE9FE] hover:transform hover:scale-105 text-gray-800">
              Музыка
            </a>
          </li>
          <li class="m-0">
            <a href="#games" class="block no-underline py-3 px-5 bg-white rounded-lg text-center text-base transition-all duration-300 hover:bg-[#EDE9FE] hover:transform hover:scale-105 text-gray-800">
              Игры
            </a>
          </li>
          <li class="m-0">
            <a href="#films" class="block no-underline py-3 px-5 bg-white rounded-lg text-center text-base transition-all duration-300 hover:bg-[#EDE9FE] hover:transform hover:scale-105 text-gray-800">
              Фильмы
            </a>
          </li>
        </ul>
      </div>

      <!-- Секция: Музыка -->
      <section id="music" class="border-2 border-gray-300 rounded-lg shadow-lg p-6 m-auto mb-8 bg-gray-50">
        <h2 class="text-gray-800 mt-0 border-b border-gray-300 pb-3 text-2xl font-bold">Музыкальные предпочтения</h2>
        <p class="mb-4 text-gray-700">
          Среди музыки острых предпочтений нет, но, зачастую, бывает фокусировка на одной и той же композиции на протяжении нескольких дней/недель. Обычно это бывают игровые ОСТы.
        </p>
        <ul class="pl-0 list-none">
          <li v-for="(item, idx) in data.music" :key="idx" class="border border-gray-300 rounded p-3 px-4 mb-2 bg-white">
            <p class="border-l-4 border-[#6B46C1] pl-3 my-1" v-html="item"></p>
          </li>
        </ul>
      </section>

      <!-- Секция: Игры -->
      <section id="games" class="border-2 border-gray-300 rounded-lg shadow-lg p-6 m-auto mb-8 bg-gray-50">
        <h2 class="text-gray-800 mt-0 border-b border-gray-300 pb-3 text-2xl font-bold">Игры, в которые я играю</h2>
        <p class="mb-4 text-gray-700">
          В игровом плане я чаще всего отдаю предпочтение возможности поиграть с друзьями. И наверное это одна из причин, по которой сингл проектов у меня не так много, ведь мне обычно сложновато отказать другу в очередной сессии в какую-либо игру.
        </p>
        <ul class="pl-0 list-none">
          <li v-for="(item, idx) in data.games" :key="idx" class="border border-gray-300 rounded p-3 px-4 mb-2 bg-white">
            <p class="border-l-4 border-[#6B46C1] pl-3 my-1" v-html="item"></p>
          </li>
        </ul>
      </section>

      <!-- Секция: Фильмы -->
      <section id="films" class="border-2 border-gray-300 rounded-lg shadow-lg p-6 m-auto mb-8 bg-gray-50">
        <h2 class="text-gray-800 mt-0 border-b border-gray-300 pb-3 text-2xl font-bold">Фильмы / Сериалы</h2>
        <p class="mb-4 text-gray-700">
          Я редко когда уделяю внимание возможности посидеть почитать или смотреть кино-картины. Но даже несмотря на эту всю редкость, что-то да можно запомнить.
        </p>
        <ul class="pl-0 list-none">
          <li v-for="(item, idx) in data.films" :key="idx" class="border border-gray-300 rounded p-3 px-4 mb-2 bg-white">
            <p class="border-l-4 border-[#6B46C1] pl-3 my-1" v-html="item"></p>
          </li>
        </ul>
      </section>

    </div>
    
    <!-- Лоадер -->
    <div v-else class="text-center mt-10 text-gray-500">
      Загрузка интересов...
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'

const data = ref({ music: [], games: [], films: [] })
const loaded = ref(false)

onMounted(async () => {
  try {
    const response = await fetch('/backend/interests/categories')
    const result = await response.json()
    
    if (result.success) {
      data.value = result.data
    }
  } catch (error) {
    console.error('Ошибка загрузки интересов:', error)
  } finally {
    loaded.value = true
  }
})
</script>

<style scoped>
a:visited {
  color: inherit;
}
</style>