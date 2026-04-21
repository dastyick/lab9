<template>
  <div class="bg-gradient-to-br from-[#EDE9FE] to-[#F0FFF4] min-h-[calc(100vh-140px)] p-4">
    <div class="max-w-4xl mx-auto">
      
      <h1 class="text-center mb-8 text-4xl font-bold bg-gradient-to-r from-[#6B46C1] to-[#38A169] bg-clip-text text-transparent">
        Гостевая Книга (Файлы)
      </h1>

      <!-- Форма добавления отзыва (Задание 3) -->
      <div class="bg-white p-6 rounded-xl shadow-lg border border-[#E2E8F0] mb-10">
        <h2 class="text-2xl font-bold text-[#6B46C1] mb-4">Оставить отзыв</h2>
        
        <form @submit.prevent="addMessage" class="space-y-4">
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">ФИО</label>
            <input 
              v-model="newMsg.fio" 
              type="text" 
              required
              class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#6B46C1] outline-none"
              placeholder="Иванов Иван Иванович"
            >
          </div>

          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
            <input 
              v-model="newMsg.email" 
              type="email" 
              required
              class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#6B46C1] outline-none"
              placeholder="example@mail.ru"
            >
          </div>

          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Сообщение</label>
            <textarea 
              v-model="newMsg.text" 
              rows="3" 
              required
              class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#6B46C1] outline-none resize-none"
              placeholder="Ваш отзыв..."
            ></textarea>
          </div>

          <div class="flex justify-end">
            <button 
              type="submit" 
              :disabled="isLoading"
              class="px-6 py-2 bg-gradient-to-r from-[#6B46C1] to-[#38A169] text-white font-bold rounded-lg hover:opacity-90 transition disabled:opacity-50"
            >
              {{ isLoading ? 'Отправка...' : 'Отправить' }}
            </button>
          </div>
        </form>
      </div>

      <!-- Секция загрузки файла (Задание 4) -->
      <div class="bg-white p-6 rounded-xl shadow-lg border border-[#E2E8F0] mb-10">
        <h2 class="text-2xl font-bold text-[#6B46C1] mb-4">Загрузить файл с отзывами</h2>
        <p class="text-gray-600 mb-4 text-sm">
          Выберите подготовленный файл <code>messages.inc</code> для массовой загрузки отзывов.
        </p>
        
        <div class="flex items-center gap-4">
          <input 
            type="file" 
            id="fileInput"
            @change="uploadFile"
            class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-[#EDE9FE] file:text-[#6B46C1] hover:file:bg-[#ddd6fe]"
          />
        </div>
        <p v-if="isUploading" class="text-blue-500 text-sm mt-2">Загрузка файла...</p>
      </div>

      <!-- Список сообщений -->
      <div v-if="messages.length === 0 && !isLoading" class="text-center text-gray-500 py-10">
        Пока нет отзывов. Будьте первым или загрузите файл!
      </div>

      <div v-else class="space-y-4">
        <div 
          v-for="(msg, index) in messages" 
          :key="index" 
          class="bg-white p-5 rounded-xl shadow-md border-l-4 border-[#38A169]"
        >
          <div class="flex justify-between items-start mb-2">
            <h3 class="text-lg font-bold text-gray-800">{{ msg.fio }}</h3>
            <span class="text-xs text-gray-400 bg-gray-100 px-2 py-1 rounded">
              {{ msg.date }}
            </span>
          </div>
          
          <p class="text-gray-600 mb-2 text-sm italic">{{ msg.email }}</p>
          <p class="text-gray-700 whitespace-pre-line">{{ msg.text }}</p>
        </div>
      </div>

    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'

const messages = ref([])
const isLoading = ref(false)
const isUploading = ref(false) // Отдельный флаг для загрузки файла

const newMsg = ref({
  fio: '',
  email: '',
  text: ''
})

// Загрузка сообщений из файла (GET /backend/guestbook/index)
const loadMessages = async () => {
  isLoading.value = true
  try {
    const response = await fetch('/backend/guestbook/index')
    const data = await response.json()
    
    if (Array.isArray(data)) {
      messages.value = data
    }
  } catch (error) {
    console.error('Ошибка загрузки:', error)
  } finally {
    isLoading.value = false
  }
}

// Отправка нового сообщения (POST /backend/guestbook/store)
const addMessage = async () => {
  if (!newMsg.value.fio || !newMsg.value.email || !newMsg.value.text) return

  isLoading.value = true
  try {
    const response = await fetch('/backend/guestbook/store', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify(newMsg.value)
    })

    const data = await response.json()

    if (response.ok && data.success) {
      newMsg.value = { fio: '', email: '', text: '' } // Очистка формы
      await loadMessages() // Перезагрузка списка
    } else {
      alert('Ошибка: ' + (data.message || 'Не удалось сохранить'))
    }
  } catch (error) {
    console.error('Ошибка отправки:', error)
    alert('Ошибка сети')
  } finally {
    isLoading.value = false
  }
}

// Загрузка файла на сервер (POST /backend/guestbook/upload)
const uploadFile = async (event) => {
    const file = event.target.files[0];
    if (!file) return;

    isUploading.value = true;
    const formData = new FormData();
    formData.append('messages', file); 

    try {
        const response = await fetch('/backend/guestbook/upload', {
            method: 'POST',
            body: formData
        });
        
        const data = await response.json();
        if (data.success) {
            alert('Файл успешно загружен!');
            loadMessages(); // Обновляем список, чтобы увидеть записи из файла
        } else {
            alert('Ошибка загрузки: ' + data.message);
        }
    } catch (e) {
        console.error(e);
        alert('Ошибка сети при загрузке файла');
    } finally {
        isUploading.value = false;
        // Очищаем input, чтобы можно было загрузить тот же файл повторно
        event.target.value = ''; 
    }
};

onMounted(() => {
  loadMessages()
})
</script>