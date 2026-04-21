<template>
  <div class="calendar absolute bg-white border border-[#6B46C1] rounded-lg p-3 shadow-lg z-50 w-72 mt-1">
    <div class="calendar-header flex justify-between items-center mb-3 px-2">
      <button 
        @click="prevMonth" 
        class="bg-none border-none text-lg cursor-pointer p-1 rounded hover:bg-[#EDE9FE] text-[#6B46C1] transition-colors"
      >
        &lt;
      </button>
      <div class="calendar-title font-bold text-base text-[#6B46C1]">
        {{ currentMonthYear }}
      </div>
      <button 
        @click="nextMonth" 
        class="bg-none border-none text-lg cursor-pointer p-1 rounded hover:bg-[#EDE9FE] text-[#6B46C1] transition-colors"
      >
        &gt;
      </button>
    </div>
    
    <div class="calendar-week-days grid grid-cols-7 gap-1 mb-2">
      <div 
        v-for="day in ['Пн', 'Вт', 'Ср', 'Чт', 'Пт', 'Сб', 'Вс']" 
        :key="day" 
        class="text-center font-bold text-xs text-[#6B46C1] py-1"
      >
        {{ day }}
      </div>
    </div>
    
    <div class="calendar-grid grid grid-cols-7 gap-1">
      <div 
        v-for="day in calendarDays" 
        :key="day.date"
        @click="selectDate(day)"
        class="calendar-day text-center p-2 cursor-pointer rounded text-sm transition-all duration-200"
        :class="getDayClasses(day)"
      >
        {{ day.day }}
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed } from 'vue'

const props = defineProps({
  modelValue: String
})

const emit = defineEmits(['update:modelValue', 'dateSelected'])

const currentDate = ref(new Date())
const selectedDate = ref(props.modelValue ? new Date(props.modelValue) : null)

const currentMonthYear = computed(() => {
  return currentDate.value.toLocaleDateString('ru-RU', { month: 'long', year: 'numeric' })
})

const calendarDays = computed(() => {
  const year = currentDate.value.getFullYear()
  const month = currentDate.value.getMonth()
  
  const firstDay = new Date(year, month, 1)
  const lastDay = new Date(year, month + 1, 0)
  
  const days = []
  
  // Добавляем дни предыдущего месяца
  const firstDayOfWeek = firstDay.getDay() === 0 ? 6 : firstDay.getDay() - 1
  for (let i = firstDayOfWeek - 1; i >= 0; i--) {
    const date = new Date(year, month, -i)
    days.push({
      day: date.getDate(),
      date: date.toISOString(),
      isCurrentMonth: false
    })
  }
  
  // Добавляем дни текущего месяца
  for (let i = 1; i <= lastDay.getDate(); i++) {
    const date = new Date(year, month, i)
    days.push({
      day: i,
      date: date.toISOString(),
      isCurrentMonth: true
    })
  }
  
  // Добавляем дни следующего месяца
  const totalCells = 42 // 6 недель
  const remaining = totalCells - days.length
  for (let i = 1; i <= remaining; i++) {
    const date = new Date(year, month + 1, i)
    days.push({
      day: i,
      date: date.toISOString(),
      isCurrentMonth: false
    })
  }
  
  return days
})

const getDayClasses = (day) => {
  const classes = []
  classes.push(day.isCurrentMonth ? 'bg-white text-gray-800 hover:bg-[#EDE9FE]' : 'bg-gray-100 text-gray-500')
  
  const today = new Date()
  const dayDate = new Date(day.date)
  if (dayDate.toDateString() === today.toDateString()) {
    classes.push('bg-[#6B46C1] text-white font-bold')
  }
  
  if (selectedDate.value && dayDate.toDateString() === new Date(selectedDate.value).toDateString()) {
    classes.push('bg-[#38A169] text-white font-bold')
  }
  
  return classes.join(' ')
}

const selectDate = (day) => {
  const date = new Date(day.date)
  const formattedDate = date.toLocaleDateString('ru-RU')
  selectedDate.value = day.date
  emit('update:modelValue', formattedDate)
  emit('dateSelected', formattedDate)
}

const prevMonth = () => {
  currentDate.value = new Date(currentDate.value.getFullYear(), currentDate.value.getMonth() - 1, 1)
}

const nextMonth = () => {
  currentDate.value = new Date(currentDate.value.getFullYear(), currentDate.value.getMonth() + 1, 1)
}
</script>

<style scoped>
.calendar-day {
  transition: all 0.2s ease;
}
</style>