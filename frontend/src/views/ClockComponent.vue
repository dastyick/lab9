<template>
  <div class="clock-container flex-shrink-0 w-fit mx-auto">
    <div class="text-white text-sm font-mono bg-black bg-opacity-30 px-2 py-1 rounded-lg whitespace-nowrap border border-white/20">
      {{ currentTime }}
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted, onUnmounted } from 'vue'

const currentTime = ref('')
let intervalId = null

const months = [
  'января', 'февраля', 'марта', 'апреля', 'мая', 'июня',
  'июля', 'августа', 'сентября', 'октября', 'ноября', 'декабря'
]

const updateDateTime = () => {
  const now = new Date()
  const hours = String(now.getHours()).padStart(2, '0')
  const minutes = String(now.getMinutes()).padStart(2, '0')
  const seconds = String(now.getSeconds()).padStart(2, '0')
  const day = now.getDate()
  const month = months[now.getMonth()]
  const year = now.getFullYear().toString().slice(-2)
  
  currentTime.value = `${hours}:${minutes}:${seconds} ${day} ${month} ${year} г.`
}

onMounted(() => {
  updateDateTime()
  intervalId = setInterval(updateDateTime, 1000)
})

onUnmounted(() => {
  if (intervalId) {
    clearInterval(intervalId)
  }
})
</script>