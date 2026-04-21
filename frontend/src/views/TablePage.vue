<template>
  <div class="bg-gradient-to-br from-[#EDE9FE] to-[#F0FFF4] min-h-[calc(100vh-140px)] flex justify-center p-4">
    <div class="w-full max-w-6xl mx-auto" v-if="loaded">
      
      <!-- Показываем ошибку, если данные не загрузились -->
      <div v-if="error" class="text-red-500 text-center mb-4">
        {{ error }}
      </div>

      <table v-else class="disciplines-table m-auto text-center border-2 border-collapse bg-white shadow-lg rounded-lg overflow-hidden">
        
        <!-- ЗАГОЛОВКИ ТАБЛИЦЫ -->
        <thead>
          <!-- Row 1: Main Headers -->
          <tr class="font-bold text-center bg-gradient-to-r from-[#6B46C1] to-[#38A169] text-white">
            <td rowspan="4" class="border-2 border-[#6B46C1] p-3 w-12">№</td>
            <td rowspan="4" class="border-2 border-[#6B46C1] p-3 w-1/3">Дисциплина</td>
            <th colspan="12" class="border-2 border-[#6B46C1] p-3 text-sm">
              Часов в неделю<br>(Лекций, Лаб.раб, Практи.раб)
            </th>
          </tr>
          
          <!-- Row 2: Courses (1 курс, 2 курс) -->
          <tr class="bg-gradient-to-r from-[#7C3AED] to-[#10B981] text-white">
            <th colspan="6" class="border-2 border-[#6B46C1] p-2">1 курс</th>
            <th colspan="6" class="border-2 border-[#6B46C1] p-2">2 курс</th>
          </tr>
          
          <!-- Row 3: Semesters (1 сем, 2 сем...) -->
          <tr class="bg-gradient-to-r from-[#8B5CF6] to-[#34D399] text-white">
            <!-- 1 курс -->
            <th colspan="3" class="border-2 border-[#6B46C1] p-2">1 сем</th>    
            <th colspan="3" class="border-2 border-[#6B46C1] p-2">2 сем</th>
            <!-- 2 курс -->
            <th colspan="3" class="border-2 border-[#6B46C1] p-2">3 сем</th>
            <th colspan="3" class="border-2 border-[#6B46C1] p-2">4 сем</th>   
          </tr>
          
          <!-- Row 4: Types (Лек, Лаб, Прак) -->
          <tr class="font-bold bg-gradient-to-r from-[#9F7AEA] to-[#6EE7B7] text-white text-xs">
            <!-- Повторяем 4 раза по 3 ячейки (для каждого семестра) -->
            <template v-for="sem in 4" :key="sem">
              <th class="border-2 border-[#6B46C1] p-1">Лек</th>
              <th class="border-2 border-[#6B46C1] p-1">Лаб</th>
              <th class="border-2 border-[#6B46C1] p-1">Прак</th>
            </template>
          </tr>
        </thead>

        <!-- ТЕЛО ТАБЛИЦЫ (ДАННЫЕ) -->
        <tbody>
          <tr 
            v-for="(row, index) in rows" 
            :key="row.id" 
            class="hover:bg-[#EDE9FE] transition-colors"
          >
            <!-- Номер -->
            <td class="border-2 border-[#6B46C1] p-2 italic text-left font-medium text-[#6B46C1]">
              {{ row.id }}
            </td>
            
            <!-- Название предмета -->
            <td class="border-2 border-[#6B46C1] p-2 italic text-left">
              {{ row.name }}
            </td>

            <!-- Часы: Генерируем ячейки динамически -->
            <!-- Нам нужно вывести 4 семестра (1_1, 1_2, 2_3, 2_4) -->
            <!-- Для простоты пропишем ключи вручную, так как их всего 4 группы -->
            
            <!-- 1 Курс, 1 Семестр -->
            <td v-for="(val, typeIdx) in row.hours['1_1']" :key="'1_1_'+typeIdx" 
                class="border-2 border-[#6B46C1] p-2"
                :class="{'font-medium text-[#38A169]': val !== ''}">
              {{ val }}
            </td>

            <!-- 1 Курс, 2 Семестр -->
            <td v-for="(val, typeIdx) in row.hours['1_2']" :key="'1_2_'+typeIdx" 
                class="border-2 border-[#6B46C1] p-2"
                :class="{'font-medium text-[#38A169]': val !== ''}">
              {{ val }}
            </td>

            <!-- 2 Курс, 3 Семестр -->
            <td v-for="(val, typeIdx) in row.hours['2_3']" :key="'2_3_'+typeIdx" 
                class="border-2 border-[#6B46C1] p-2"
                :class="{'font-medium text-[#38A169]': val !== ''}">
              {{ val }}
            </td>

            <!-- 2 Курс, 4 Семестр -->
            <td v-for="(val, typeIdx) in row.hours['2_4']" :key="'2_4_'+typeIdx" 
                class="border-2 border-[#6B46C1] p-2"
                :class="{'font-medium text-[#38A169]': val !== ''}">
              {{ val }}
            </td>

          </tr>
        </tbody>
      </table>
    </div>
    
    <!-- Лоадер пока грузится -->
    <div v-else class="text-center mt-10 text-gray-500">
      Загрузка расписания...
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'

const rows = ref([])
const loaded = ref(false)
const error = ref(null)

onMounted(async () => {
  try {
    // Важно: проверь путь. Если index.php лежит в папке backend, то путь будет '/backend/table/content'
    const response = await fetch('/backend/table/content')
    
    if (!response.ok) {
      throw new Error('Ошибка сети при загрузке таблицы')
    }

    const data = await response.json()
    
    if (data.success) {
      rows.value = data.rows
    } else {
      error.value = 'Ошибка получения данных от сервера'
    }
  } catch (err) {
    console.error('Ошибка загрузки таблицы:', err)
    error.value = 'Не удалось загрузить данные. Проверьте консоль.'
  } finally {
    loaded.value = true
  }
})
</script>

<style scoped>
</style>