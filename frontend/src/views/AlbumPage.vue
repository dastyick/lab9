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
          @click="openModal(photo)"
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

    <!-- Модальное окно -->
    <div
      v-if="isModalOpen"
      class="modal-overlay fixed inset-0 w-full h-full bg-black bg-opacity-80 flex justify-center items-center z-50"
      @click="closeModal"
    >
      <div class="modal-content flex flex-col items-center relative" @click.stop>
        <span
          class="close-button fixed top-4 right-7 text-white text-4xl cursor-pointer z-50 bg-[#6B46C1] rounded-full w-10 h-10 flex items-center justify-center hover:bg-[#553C9A]"
          @click="closeModal"
        >
          &times;
        </span>
        <figure class="image-container flex flex-col items-center">
          <img
            :src="selectedPhoto.src"
            :alt="selectedPhoto.title"
            class="large-photo w-[600px] h-[800px] object-fill border-4 border-[#38A169]"
          />
          <figcaption class="image-title text-lg text-center text-white bg-gradient-to-r from-[#6B46C1] to-[#38A169] w-[600px] py-3 font-medium">
            {{ selectedPhoto.title }}
          </figcaption>
        </figure>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted, onUnmounted } from 'vue'

const photos = ref([])
const isModalOpen = ref(false)
const selectedPhoto = ref({ src: '', title: '' })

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

const openModal = (photo) => {
  selectedPhoto.value = photo
  isModalOpen.value = true
  document.body.style.overflow = 'hidden'
}

const closeModal = () => {
  isModalOpen.value = false
  document.body.style.overflow = 'auto'
}

const handleEscape = (event) => {
  if (event.key === 'Escape' && isModalOpen.value) {
    closeModal()
  }
}

onMounted(() => {
  document.addEventListener('keydown', handleEscape)
})

onUnmounted(() => {
  document.removeEventListener('keydown', handleEscape)
  document.body.style.overflow = 'auto'
})
</script>

<style scoped>
figure {
  transition: all 0.3s ease-in-out;
}

figcaption {
  transition: all 0.3s ease-in-out;
}

.modal-overlay {
  z-index: 9000;
}

.close-button {
  z-index: 10001;
}
</style>
