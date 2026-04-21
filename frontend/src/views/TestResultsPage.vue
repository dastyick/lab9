<template>
  <div class="bg-gradient-to-br from-[#EDE9FE] to-[#F0FFF4] min-h-[calc(100vh-140px)] p-4">
    <div class="max-w-6xl mx-auto bg-white rounded-xl shadow-lg p-8">
      <h1 class="text-3xl font-bold text-[#6B46C1] mb-6 text-center">Результаты тестирования</h1>
      
      <div v-if="isLoading" class="text-center py-10">Загрузка...</div>
      
      <div v-else-if="results.length === 0" class="text-center py-10 text-gray-500">
        Результатов пока нет.
      </div>

      <div v-else class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
          <thead>
            <tr class="bg-[#6B46C1] text-white">
              <th class="p-3 border-b">Дата</th>
              <th class="p-3 border-b">ФИО</th>
              <th class="p-3 border-b">Группа</th>
              <th class="p-3 border-b text-center">Балл</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="(res, idx) in results" :key="idx" class="hover:bg-gray-50 border-b">
              <td class="p-3 text-sm text-gray-600">{{ res.created_at }}</td>
              <td class="p-3 font-medium">{{ res.fullname }}</td>
              <td class="p-3">{{ res.group }}</td>
              <td class="p-3 text-center font-bold" :class="getScoreColor(res.score, res.total)">
                {{ res.score }} / {{ res.total }}
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'

const results = ref([])
const isLoading = ref(true)

const getScoreColor = (score, total) => {
  const percent = (score / total) * 100;
  if (percent >= 80) return 'text-green-600';
  if (percent >= 50) return 'text-yellow-600';
  return 'text-red-600';
}

onMounted(async () => {
  try {
    const response = await fetch('/backend/testresults/index')
    const data = await response.json()
    if (data.success) {
      results.value = data.results
    }
  } catch (e) {
    console.error(e)
  } finally {
    isLoading.value = false
  }
})
</script>