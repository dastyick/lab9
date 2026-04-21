<template>
  <div class="bg-gradient-to-br from-[#EDE9FE] to-[#F0FFF4] min-h-[calc(100vh-140px)] w-full max-w-[1000px] mx-auto flex flex-col justify-start items-center overflow-hidden p-8 relative">
    <h1 class="text-center mb-6 text-3xl font-bold bg-gradient-to-r from-[#6B46C1] to-[#38A169] bg-clip-text text-transparent">Контактная форма</h1>
    
    <form id="contactForm" class="w-full max-w-[600px] bg-white p-8 rounded-lg shadow-lg border border-[#E2E8F0]" @submit.prevent>
      
      <!-- ФИО -->
      <div class="form-group mb-4 relative">
        <label for="fullname" class="block mb-2 text-[#6B46C1] font-medium">Фамилия Имя Отчество:</label>
        <input 
          type="text" 
          id="fullname" 
          v-model="formData.fullname"
          @blur="validateFullName"
          class="w-full p-3 border border-gray-300 text-sm rounded-lg focus:border-[#6B46C1] focus:ring-2 focus:ring-[#6B46C1] outline-none"
          :class="{ 'border-red-500': errors.fullname }"
        >
        <span v-if="errors.fullname" class="text-red-500 text-xs mt-1 block">{{ errors.fullname }}</span>
      </div>

      <!-- Пол -->
      <div class="form-group mb-4">
        <label class="block mb-2 text-[#6B46C1] font-medium">Пол:</label>
        <div class="flex gap-4">
          <label class="flex items-center cursor-pointer">
            <input type="radio" name="gender" value="male" v-model="formData.gender" class="mr-2 accent-[#6B46C1]"> Мужской
          </label>
          <label class="flex items-center cursor-pointer">
            <input type="radio" name="gender" value="female" v-model="formData.gender" class="mr-2 accent-[#6B46C1]"> Женский
          </label>
        </div>
        <span v-if="errors.gender" class="text-red-500 text-xs mt-1 block">{{ errors.gender }}</span>
      </div>

      <!-- Возраст -->
      <div class="form-group mb-4">
        <label for="age" class="block mb-2 text-[#6B46C1] font-medium">Возраст:</label>
        <select 
          id="age" 
          v-model="formData.age"
          class="w-full p-3 border border-gray-300 text-sm rounded-lg focus:border-[#6B46C1] focus:ring-2 focus:ring-[#6B46C1] outline-none bg-white"
          :class="{ 'border-red-500': errors.age }"
        >
          <option value="">Выберите возраст</option>
          <option value="-18">менее 18 лет</option>
          <option value="18+">более 18 лет</option>
        </select>
        <span v-if="errors.age" class="text-red-500 text-xs mt-1 block">{{ errors.age }}</span>
      </div>

      <!-- Дата рождения (С КАЛЕНДАРЕМ) -->
      <div class="form-group mb-4 relative" ref="birthDateContainer">
        <label for="birth" class="block mb-2 text-[#6B46C1] font-medium">Дата рождения:</label>
        <input 
          type="text" 
          id="birth" 
          readonly 
          placeholder="дд.мм.гггг"
          v-model="formData.birth"
          @click="toggleCalendar"
          class="w-full p-3 border border-gray-300 text-sm rounded-lg focus:border-[#6B46C1] focus:ring-2 focus:ring-[#6B46C1] outline-none cursor-pointer bg-white"
          :class="{ 'border-red-500': errors.birth }"
        >
        <span v-if="errors.birth" class="text-red-500 text-xs mt-1 block">{{ errors.birth }}</span>
        
        <!-- Компонент календаря -->
        <CalendarComponent 
          v-if="showCalendar"
          v-model="formData.birth"
          @dateSelected="handleDateSelected"
        />
      </div>
      
      <!-- Телефон -->
      <div class="form-group mb-4">
        <label for="phone" class="block mb-2 text-[#6B46C1] font-medium">Телефон:</label>
        <input 
          type="text" 
          id="phone" 
          v-model="formData.phone"
          @blur="validatePhone"
          placeholder="+7XXXXXXXXX"
          class="w-full p-3 border border-gray-300 text-sm rounded-lg focus:border-[#6B46C1] focus:ring-2 focus:ring-[#6B46C1] outline-none"
          :class="{ 'border-red-500': errors.phone }"
        >
        <span v-if="errors.phone" class="text-red-500 text-xs mt-1 block">{{ errors.phone }}</span>
      </div>

      <!-- Email -->
      <div class="form-group mb-4">    
        <label for="email" class="block mb-2 text-[#6B46C1] font-medium">E-mail:</label>
        <input 
          type="email" 
          id="email" 
          v-model="formData.email"
          @blur="validateEmail"
          class="w-full p-3 border border-gray-300 text-sm rounded-lg focus:border-[#6B46C1] focus:ring-2 focus:ring-[#6B46C1] outline-none"
          :class="{ 'border-red-500': errors.email }"
        >
        <span v-if="errors.email" class="text-red-500 text-xs mt-1 block">{{ errors.email }}</span>
      </div>

      <!-- Сообщение -->
      <div class="form-group mb-4">
        <label for="message" class="block mb-2 text-[#6B46C1] font-medium">Сообщение:</label>
        <textarea 
          id="message" 
          rows="5"
          v-model="formData.message"
          @blur="validateMessage"
          class="w-full p-3 border border-gray-300 text-sm rounded-lg focus:border-[#6B46C1] focus:ring-2 focus:ring-[#6B46C1] outline-none"
          :class="{ 'border-red-500': errors.message }"
        ></textarea>
        <span v-if="errors.message" class="text-red-500 text-xs mt-1 block">{{ errors.message }}</span>
      </div>
      
      <!-- Кнопки -->
      <div class="flex gap-3 mt-5">
        <button 
          type="button" 
          @click="validateForm"
          class="px-5 py-3 bg-gradient-to-r from-[#6B46C1] to-[#38A169] text-white rounded-lg hover:opacity-90 transition font-medium"
        >
          Отправить
        </button>
        <button 
          type="button" 
          @click="clearForm"
          class="px-5 py-3 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition font-medium"
        >
          Очистить
        </button>
      </div>
    </form>
  </div>
</template>

<script setup>
import { reactive, ref, onMounted, onUnmounted } from 'vue'
import CalendarComponent from './CalendarComponent.vue'

// Простое реактивное состояние (без Pinia для простоты, если не нужно сохранять между перезагрузками)
const formData = reactive({
  fullname: '',
  gender: '',
  age: '',
  birth: '',
  phone: '',
  email: '',
  message: ''
})

const errors = reactive({
  fullname: '',
  gender: '',
  age: '',
  birth: '',
  phone: '',
  email: '',
  message: ''
})

const showCalendar = ref(false)
const birthDateContainer = ref(null)

// --- Логика Календаря ---
const toggleCalendar = () => {
  showCalendar.value = !showCalendar.value
}

const handleDateSelected = () => {
  showCalendar.value = false
  validateBirthDate()
}

// Закрытие календаря при клике вне формы
const handleClickOutside = (event) => {
  if (birthDateContainer.value && !birthDateContainer.value.contains(event.target)) {
    showCalendar.value = false
  }
}

onMounted(() => {
  document.addEventListener('click', handleClickOutside)
})

onUnmounted(() => {
  document.removeEventListener('click', handleClickOutside)
})

// --- Валидация ---
const validateFullName = () => {
  const regexpCheck = /^[А-Яа-яёЁ]+(\s+[А-Яа-яёЁ]+){2}$/
  if (!formData.fullname || !regexpCheck.test(formData.fullname)) {
    errors.fullname = 'ФИО: три слова на русском (Иванов Иван Иванович)'
  } else {
    errors.fullname = ''
  }
}

const validatePhone = () => {
  const phoneRegex = /^\+?[0-9]{10,12}$/
  if (!formData.phone || !phoneRegex.test(formData.phone.replace(/\s/g, ''))) {
    errors.phone = 'Некорректный номер телефона'
  } else {
    errors.phone = ''
  }
}

const validateBirthDate = () => {
  if (!formData.birth) {
    errors.birth = 'Выберите дату рождения'
  } else {
    errors.birth = ''
  }
}

const validateEmail = () => {
  const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/
  if (!formData.email || !emailRegex.test(formData.email)) {
    errors.email = 'Некорректный Email'
  } else {
    errors.email = ''
  }
}

const validateMessage = () => {
  if (!formData.message || formData.message.trim().length < 5) {
    errors.message = 'Сообщение должно быть длиннее 5 символов'
  } else {
    errors.message = ''
  }
}

const validateForm = () => {
  validateFullName()
  validatePhone()
  validateBirthDate()
  validateEmail()
  validateMessage()
  
  if (!formData.gender) errors.gender = 'Выберите пол'
  else errors.gender = ''
  
  if (!formData.age) errors.age = 'Выберите возраст'
  else errors.age = ''

  const hasErrors = Object.values(errors).some(err => err !== '')
  
  if (!hasErrors) {
    alert('Форма валидна! Здесь будет отправка на сервер.')
    // Тут можно вызвать fetch('/backend/contact/send', ...)
  }
}

const clearForm = () => {
  Object.keys(formData).forEach(key => formData[key] = '')
  Object.keys(errors).forEach(key => errors[key] = '')
}
</script>