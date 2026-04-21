<template>
  <div class="bg-gradient-to-br from-[#EDE9FE] to-[#F0FFF4] min-h-[calc(100vh-140px)] p-4">
    <div class="max-w-4xl mx-auto">
      
      <h1 class="text-center mb-8 text-4xl font-bold bg-gradient-to-r from-[#6B46C1] to-[#38A169] bg-clip-text text-transparent">
        Мой Блог
      </h1>

      <!-- Секция импорта CSV (Задание 8) -->
      <div class="bg-white p-6 rounded-xl shadow-lg border border-[#E2E8F0] mb-10">
        <h2 class="text-2xl font-bold text-[#6B46C1] mb-4">Массовая загрузка (CSV)</h2>
        <p class="text-gray-600 mb-4 text-sm">
          Загрузите файл формата .csv (title, message, author, created_at).
        </p>
        
        <div class="flex items-center gap-4">
          <input 
            type="file" 
            id="csvInput"
            @change="importcsv"
            accept=".csv"
            class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-[#EDE9FE] file:text-[#6B46C1] hover:file:bg-[#ddd6fe]"
          />
        </div>
        <p v-if="isImporting" class="text-blue-500 text-sm mt-2">Обработка файла...</p>
      </div>

      <!-- Форма добавления поста -->
      <div class="bg-white p-6 rounded-xl shadow-lg border border-[#E2E8F0] mb-10">
        <h2 class="text-2xl font-bold text-[#6B46C1] mb-4">Добавить запись</h2>
        
        <form @submit.prevent="addPost" class="space-y-4">
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Тема сообщения</label>
            <input 
              v-model="newPost.title" 
              type="text" 
              required
              class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#6B46C1] focus:border-[#6B46C1] outline-none transition"
              placeholder="Введите заголовок..."
            >
          </div>

          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Автор</label>
            <input 
              v-model="newPost.author" 
              type="text" 
              required
              class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#6B46C1] focus:border-[#6B46C1] outline-none transition"
              placeholder="Ваше имя..."
            >
          </div>

          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Текст сообщения</label>
            <textarea 
              v-model="newPost.message" 
              rows="4" 
              required
              class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#6B46C1] focus:border-[#6B46C1] outline-none transition resize-none"
              placeholder="Напишите что-нибудь интересное..."
            ></textarea>
          </div>

          <div class="flex justify-end">
            <button 
              type="submit" 
              :disabled="isLoading"
              class="px-6 py-2 bg-gradient-to-r from-[#6B46C1] to-[#38A169] text-white font-bold rounded-lg hover:opacity-90 transition disabled:opacity-50 disabled:cursor-not-allowed"
            >
              {{ isLoading ? 'Отправка...' : 'Опубликовать' }}
            </button>
          </div>
        </form>
      </div>

      <!-- Список постов -->
      <div v-if="posts.length === 0 && !isLoading" class="text-center text-gray-500 py-10">
        Пока нет записей. Будьте первым или загрузите CSV!
      </div>

      <div v-else class="space-y-6">
        <article 
          v-for="post in posts" 
          :key="post.id" 
          class="bg-white p-6 rounded-xl shadow-md border-l-4 border-[#6B46C1] hover:shadow-lg transition-shadow"
        >
          <div class="flex justify-between items-start mb-2">
            <h3 class="text-xl font-bold text-gray-800">{{ post.title }}</h3>
            <span class="text-xs text-gray-400 bg-gray-100 px-2 py-1 rounded">
              {{ formatDate(post.created_at) }}
            </span>
          </div>
          
          <p class="text-gray-600 mb-4 whitespace-pre-line">{{ post.message }}</p>
          
          <div class="text-sm text-[#38A169] font-medium flex items-center gap-2">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
            </svg>
            {{ post.author }}
          </div>
        </article>
      </div>

      <!-- Пагинация -->
      <div v-if="pagination.total_pages > 1" class="mt-8 flex justify-center gap-2">
        <button 
          v-for="page in pagination.total_pages" 
          :key="page"
          @click="loadPosts(page)"
          :class="[
            'px-4 py-2 rounded-lg font-medium transition-colors',
            pagination.current_page === page 
              ? 'bg-[#6B46C1] text-white shadow-md' 
              : 'bg-white text-gray-600 hover:bg-[#EDE9FE] border border-gray-200'
          ]"
        >
          {{ page }}
        </button>
      </div>

    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'

// Состояние
const posts = ref([])
const isLoading = ref(false)
const isImporting = ref(false) // Флаг для загрузки CSV

const pagination = ref({
  current_page: 1,
  total_pages: 1,
  per_page: 5,
  total_items: 0
})

// Данные новой записи
const newPost = ref({
  title: '',
  author: '',
  message: ''
})

// Загрузка постов с сервера
const loadPosts = async (page = 1) => {
  isLoading.value = true
  try {
    const response = await fetch(`/backend/blog/index?page=${page}`)
    const data = await response.json()
    
    if (data.success) {
      posts.value = data.posts
      pagination.value = data.pagination
    }
  } catch (error) {
    console.error('Ошибка загрузки блога:', error)
    alert('Не удалось загрузить записи')
  } finally {
    isLoading.value = false
  }
}

// Добавление нового поста
const addPost = async () => {
  if (!newPost.value.title || !newPost.value.message || !newPost.value.author) return

  isLoading.value = true
  try {
    const response = await fetch('/backend/blog/store', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json'
      },
      body: JSON.stringify(newPost.value)
    })

    const data = await response.json()

    if (data.success) {
      newPost.value = { title: '', author: '', message: '' }
      await loadPosts(1)
      alert('Запись успешно добавлена!')
    } else {
      alert('Ошибка при сохранении: ' + (data.message || 'Неизвестная ошибка'))
    }
  } catch (error) {
    console.error('Ошибка отправки:', error)
    alert('Ошибка сети')
  } finally {
    isLoading.value = false
  }
}

// Импорт CSV (Задание 8)
const importcsv = async (event) => {
    const file = event.target.files[0];
    if (!file) return;

    isImporting.value = true;
    const formData = new FormData();
    formData.append('csv_file', file);

    try {
        const response = await fetch('/backend/blog/importcsv', {
            method: 'POST',
            body: formData
        });
        
        const data = await response.json();
        if (data.success) {
            alert(data.message || 'Импорт завершен успешно!');
            loadPosts(1); // Обновляем список
        } else {
            alert('Ошибка импорта: ' + data.message);
        }
    } catch (e) {
        console.error(e);
        alert('Ошибка сети при импорте');
    } finally {
        isImporting.value = false;
        event.target.value = ''; // Очищаем input
    }
};

// Форматирование даты
const formatDate = (dateString) => {
  if (!dateString) return ''
  const date = new Date(dateString)
  return date.toLocaleDateString('ru-RU', {
    day: 'numeric',
    month: 'long',
    year: 'numeric',
    hour: '2-digit',
    minute: '2-digit'
  })
}

onMounted(() => {
  loadPosts(1)
})
</script>

<style scoped>
/* Дополнительные стили не нужны, всё на Tailwind */
</style>