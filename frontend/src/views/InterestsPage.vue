<template>
  <div class="bg-gradient-to-br from-[#EDE9FE] to-[#F0FFF4] min-h-[calc(100vh-140px)] flex justify-center p-4">
    <div class="bg-white min-h-[800px] w-full max-w-[1000px] mx-auto p-8 rounded-lg shadow-lg">
      <h1 class="text-center mb-8 text-4xl font-bold bg-gradient-to-r from-[#6B46C1] to-[#38A169] bg-clip-text text-transparent">Мои интересы</h1>

      <!-- Навигация по категориям -->
      <div class="border border-[#E2E8F0] bg-gray-50 m-auto p-5 mb-8 rounded-lg">
        <ul class="flex flex-col gap-3 p-0 list-none m-0">
          <li v-for="category in categories" :key="category.id" class="m-0">
            <a
              :href="`#${category.id}`"
              class="block no-underline py-3 px-5 bg-white rounded-lg text-center text-base transition-all duration-300 hover:bg-[#EDE9FE] hover:transform hover:scale-105 text-gray-800"
            >
              {{ category.title }}
            </a>
          </li>
        </ul>
      </div>

      <!-- Секции интересов -->
      <section
        v-for="category in categories"
        :key="category.id"
        :id="category.id"
        class="border-2 border-gray-300 rounded-lg shadow-lg p-6 m-auto mb-8 bg-gray-50"
      >
        <h2 class="text-gray-800 mt-0 border-b border-gray-300 pb-3 text-2xl font-bold">{{ category.title }}</h2>
        <p class="mb-4 text-gray-700">{{ category.description }}</p>

        <ul class="pl-0 list-none">
          <li
            v-for="(interest, idx) in category.interests"
            :key="idx"
            class="border border-gray-300 rounded p-3 px-4 mb-2 bg-white"
          >
            <p class="border-l-4 border-[#6B46C1] pl-3 my-1">
              <strong class="text-[#6B46C1]">{{ interest.name }}</strong> — {{ interest.description }}
            </p>
          </li>
        </ul>
      </section>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'

const categories = ref([])

onMounted(async () => {
  try {
    const response = await fetch('/backend/interests/categories')
    const data = await response.json()
    if (data.success) {
      categories.value = data.categories
    }
  } catch (error) {
    console.error('Ошибка загрузки интересов:', error)
  }
})
</script>

<style scoped>
a:visited {
  color: inherit;
}
</style>
