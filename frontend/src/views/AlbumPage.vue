<template>
  <div class="bg-gradient-to-br from-[#EDE9FE] to-[#F0FFF4] min-h-[calc(100vh-140px)] flex justify-center p-4">
    <div class="bg-gradient-to-br from-[#6B46C1] to-[#38A169] min-h-[800px] w-full max-w-[1000px] mx-auto flex justify-center overflow-hidden rounded-lg shadow-lg">
      <div class="flex flex-wrap content-start justify-center gap-5 py-5 mt-5">
        <figure
          v-for="(photo, index) in photos"
          :key="index"
          class="flex flex-col items-center cursor-pointer"
          @mouseover="interactiveImage($event, true)"
          @mouseout="interactiveImage($event, false)"
          @click="openModal(index)" 
        >
          <img
            :src="photo.src"
            :alt="photo.title"
            :title="photo.title"
            class="w-[230px] h-[300px] object-fill transition-transform duration-300 border-2 border-[#6B46C1]"
          />
          <figcaption class="bg-none from-[#6B46C1] to-[#38A169] text-white w-[230px] text-center py-2 font-medium">
            {{ photo.title }}
          </figcaption>
        </figure>
      </div>
    </div>

    <!-- Модальное окно с навигацией -->
    <div
      v-if="isModalOpen"
      class="modal-overlay fixed inset-0 w-full h-full bg-black bg-opacity-90 flex justify-center items-center z-50"
      @click="closeModal"
    >
      <div class="modal-content flex flex-col items-center relative" @click.stop>
        
        <!-- Кнопка закрытия -->
        <span
          class="close-button fixed top-4 right-7 text-white text-4xl cursor-pointer z-50 bg-[#6B46C1] rounded-full w-12 h-12 flex items-center justify-center hover:bg-[#553C9A] transition"
          @click="closeModal"
        >
          &times;
        </span>

        <!-- Кнопка ВЛЕВО -->
        <button 
          v-if="photos.length > 1"
          class="absolute left-4 top-1/2 transform -translate-y-1/2 bg-white bg-opacity-20 hover:bg-opacity-40 text-white p-4 rounded-full text-2xl transition z-50"
          @click="prevPhoto"
        >
          &#10094;
        </button>

        <!-- Изображение -->
        <figure class="image-container flex flex-col items-center">
          <img
            :src="currentPhoto.src"
            :alt="currentPhoto.title"
            class="large-photo w-[600px] h-[800px] object-contain border-4 border-[#38A169] bg-gray-800"
          />
          <figcaption class="image-title text-lg text-center text-white bg-gradient-to-r from-[#6B46C1] to-[#38A169] w-[600px] py-3 font-medium">
            {{ currentPhoto.title }} ({{ currentIndex + 1 }} / {{ photos.length }})
          </figcaption>
        </figure>

        <!-- Кнопка ВПРАВО -->
        <button 
          v-if="photos.length > 1"
          class="absolute right-4 top-1/2 transform -translate-y-1/2 bg-white bg-opacity-20 hover:bg-opacity-40 text-white p-4 rounded-full text-2xl transition z-50"
          @click="nextPhoto"
        >
          &#10095;
        </button>

      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted, onUnmounted, computed } from 'vue'

const photos = ref([])
const isModalOpen = ref(false)
const currentIndex = ref(0) // Храним индекс текущей картинки

// Вычисляемое свойство для получения текущей картинки
const currentPhoto = computed(() => {
  return photos.value[currentIndex.value] || {}
})

onMounted(async () => {
  try {
    const response = await fetch('/backend/album/photos')
    const data = await response.json()
    if (data.success) {
      photos.value = data.photos
    }
  } catch (error) {
    console.error('Ошибка загрузки фотографий:', error)
  }
})

const interactiveImage = (event, isHover) => {
  const figure = event.currentTarget
  const img = figure.querySelector('img')
  const caption = figure.querySelector('figcaption')
  if (isHover) {
    img.style.transform = 'scale(1.1)'
    caption.style.transform = 'scale(1.1)'
  } else {
    img.style.transform = 'scale(1)'
    caption.style.transform = 'scale(1)'
  }
}

// Открываем модалку на конкретном индексе
const openModal = (index) => {
  currentIndex.value = index
  isModalOpen.value = true
  document.body.style.overflow = 'hidden'
}

const closeModal = () => {
  isModalOpen.value = false
  document.body.style.overflow = 'auto'
}

// Логика перелистывания
const nextPhoto = () => {
  if (currentIndex.value < photos.value.length - 1) {
    currentIndex.value++
  } else {
    currentIndex.value = 0 // Зацикливание: переход к первой
  }
}

const prevPhoto = () => {
  if (currentIndex.value > 0) {
    currentIndex.value--
  } else {
    currentIndex.value = photos.value.length - 1 // Зацикливание: переход к последней
  }
}

const handleEscape = (event) => {
  if (event.key === 'Escape' && isModalOpen.value) closeModal()
  if (event.key === 'ArrowRight' && isModalOpen.value) nextPhoto()
  if (event.key === 'ArrowLeft' && isModalOpen.value) prevPhoto()
}

onMounted(() => document.addEventListener('keydown', handleEscape))
onUnmounted(() => {
  document.removeEventListener('keydown', handleEscape)
  document.body.style.overflow = 'auto'
})
</script>

<style scoped>
/* Твои стили остались без изменений, они хорошие */
figure { transition: all 0.3s ease-in-out; }
figcaption { transition: all 0.3s ease-in-out; }
.modal-overlay { z-index: 9000; }
.close-button { z-index: 10001; }
</style>