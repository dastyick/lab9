<template>
  <div class="bg-gradient-to-br from-[#EDE9FE] to-[#F0FFF4] min-h-[calc(100vh-140px)] w-full max-w-[1000px] mx-auto flex flex-col justify-start items-center overflow-hidden p-8">
    <h1 class="text-center mb-6 text-3xl font-bold bg-gradient-to-r from-[#6B46C1] to-[#38A169] bg-clip-text text-transparent">Контактная форма</h1>

    <form id="contactForm" class="w-full max-w-[600px] bg-white p-8 rounded-lg shadow-lg border border-[#E2E8F0]" @submit.prevent="submitForm">
      <!-- ФИО -->
      <div class="form-group mb-4">
        <label for="fullname" class="block mb-2 text-[#6B46C1] font-medium">Фамилия Имя Отчество:</label>
        <input
          type="text"
          id="fullname"
          name="fullname"
          v-model="formData.fullname"
          @blur="validateFullName"
          class="w-full p-3 border border-gray-300 text-sm font-sans rounded-lg focus:border-[#6B46C1] focus:ring-2 focus:ring-[#6B46C1]"
          :class="{ 'border-red-500': errors.fullname, 'border-green-500': !errors.fullname && formData.fullname }"
        >
        <span v-if="errors.fullname" class="error-message text-red-500 text-sm block mt-1">{{ errors.fullname }}</span>
      </div>

      <!-- Телефон -->
      <div class="form-group mb-4">
        <label for="phone" class="block mb-2 text-[#6B46C1] font-medium">Телефон:</label>
        <input
          type="text"
          id="phone"
          name="phone"
          placeholder="+7XXXXXXXXX"
          v-model="formData.phone"
          @blur="validatePhone"
          class="w-full p-3 border border-gray-300 text-sm font-sans rounded-lg focus:border-[#6B46C1] focus:ring-2 focus:ring-[#6B46C1]"
          :class="{ 'border-red-500': errors.phone, 'border-green-500': !errors.phone && formData.phone }"
        >
        <span v-if="errors.phone" class="error-message text-red-500 text-sm block mt-1">{{ errors.phone }}</span>
      </div>

      <!-- Email -->
      <div class="form-group mb-4">
        <label for="email" class="block mb-2 text-[#6B46C1] font-medium">E-mail:</label>
        <input
          type="email"
          id="email"
          name="email"
          v-model="formData.email"
          @blur="validateEmail"
          class="w-full p-3 border border-gray-300 text-sm font-sans rounded-lg focus:border-[#6B46C1] focus:ring-2 focus:ring-[#6B46C1]"
          :class="{ 'border-red-500': errors.email, 'border-green-500': !errors.email && formData.email }"
        >
        <span v-if="errors.email" class="error-message text-red-500 text-sm block mt-1">{{ errors.email }}</span>
      </div>

      <!-- Сообщение -->
      <div class="form-group mb-4">
        <label for="message" class="block mb-2 text-[#6B46C1] font-medium">Сообщение:</label>
        <textarea
          id="message"
          name="message"
          rows="5"
          v-model="formData.message"
          @blur="validateMessage"
          class="bg-white w-full p-3 border border-gray-300 text-sm font-sans rounded-lg focus:border-[#6B46C1] focus:ring-2 focus:ring-[#6B46C1]"
          :class="{ 'border-red-500': errors.message, 'border-green-500': !errors.message && formData.message }"
        ></textarea>
        <span v-if="errors.message" class="error-message text-red-500 text-sm block mt-1">{{ errors.message }}</span>
      </div>

      <!-- Кнопки -->
      <div class="form-buttons flex gap-3 mt-5">
        <button
          type="submit"
          class="px-5 py-3 border border-[#6B46C1] bg-gradient-to-r from-[#6B46C1] to-[#38A169] text-white cursor-pointer text-sm rounded-lg hover:from-[#553C9A] hover:to-[#2F855A] transition-all duration-300 font-medium"
        >
          Отправить
        </button>
        <button
          type="button"
          @click="clearForm"
          class="px-5 py-3 border border-gray-600 bg-gray-600 text-white cursor-pointer text-sm rounded-lg hover:bg-gray-700 transition-all duration-300 font-medium"
        >
          Очистить форму
        </button>
      </div>

      <!-- Сообщение об успехе/ошибке -->
      <div v-if="successMessage" class="mt-4 p-3 bg-green-100 border border-green-400 text-green-700 rounded">
        {{ successMessage }}
      </div>
      <div v-if="serverError" class="mt-4 p-3 bg-red-100 border border-red-400 text-red-700 rounded">
        {{ serverError }}
      </div>
    </form>
  </div>
</template>

<script setup>
import { reactive, ref } from 'vue'

const formData = reactive({
  fullname: '',
  phone: '',
  email: '',
  message: ''
})

const errors = reactive({
  fullname: '',
  phone: '',
  email: '',
  message: ''
})

const successMessage = ref('')
const serverError = ref('')

const isEmpty = (value) => value === null || value === undefined || value.toString().trim() === ''

const validateFullName = () => {
  if (isEmpty(formData.fullname)) {
    errors.fullname = 'Поле ФИО обязательно для заполнения'
    return false
  }

  const regexpCheck = /^[А-Яа-яёЁ]+(\s+[А-Яа-яёЁ]+){2}$/
  if (!regexpCheck.test(formData.fullname.trim())) {
    errors.fullname = 'ФИО должно состоять из трех слов на русском языке, разделенных пробелами'
    return false
  }

  errors.fullname = ''
  return true
}

const validatePhone = () => {
  if (isEmpty(formData.phone)) {
    errors.phone = 'Поле номер телефона обязательно для заполнения'
    return false
  }

  if (formData.phone.substring(0, 2) !== '+7' && formData.phone.substring(0, 2) !== '+3') {
    errors.phone = 'Номер должен начинаться с +7 или +3'
    return false
  }

  if (formData.phone.includes(' ')) {
    errors.phone = 'Номер не должен содержать пробелы'
    return false
  }

  if (!/^\+?\d+$/.test(formData.phone)) {
    errors.phone = 'Номер должен состоять из цифр (после знака +)'
    return false
  }

  const digitsOnly = formData.phone.substring(1)
  if (digitsOnly.length < 9 || digitsOnly.length > 11) {
    errors.phone = 'Номер должен содержать от 9 до 11 цифр'
    return false
  }

  errors.phone = ''
  return true
}

const validateEmail = () => {
  if (isEmpty(formData.email)) {
    errors.email = 'Поле email обязательно для заполнения'
    return false
  }

  const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/
  if (!emailRegex.test(formData.email)) {
    errors.email = 'Введите корректный email адрес'
    return false
  }

  errors.email = ''
  return true
}

const validateMessage = () => {
  if (isEmpty(formData.message)) {
    errors.message = 'Поле сообщения обязательно для заполнения'
    return false
  }

  errors.message = ''
  return true
}

const submitForm = async () => {
  successMessage.value = ''
  serverError.value = ''

  const validations = [
    validateFullName(),
    validatePhone(),
    validateEmail(),
    validateMessage()
  ]

  if (!validations.every(valid => valid)) {
    return
  }

  try {
    const response = await fetch('/backend/contact/send', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json'
      },
      body: JSON.stringify(formData)
    })

    const data = await response.json()

    if (response.ok && data.success) {
      successMessage.value = data.message || 'Сообщение успешно отправлено!'
      clearForm()
    } else {
      serverError.value = data.message || 'Ошибка при отправке сообщения'
      if (data.errors) {
        Object.keys(data.errors).forEach(key => {
          if (key in errors) {
            errors[key] = Array.isArray(data.errors[key]) ? data.errors[key][0] : data.errors[key]
          }
        })
      }
    }
  } catch (error) {
    serverError.value = 'Ошибка сети. Попробуйте позже.'
    console.error('Ошибка отправки формы:', error)
  }
}

const clearForm = () => {
  Object.keys(formData).forEach(key => {
    formData[key] = ''
  })
  Object.keys(errors).forEach(key => {
    errors[key] = ''
  })
  successMessage.value = ''
  serverError.value = ''
}
</script>

<style scoped>
input, textarea {
  background: white;
}

.error-message {
  display: block;
}
</style>
