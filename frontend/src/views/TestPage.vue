<template>
  <div class="bg-gradient-to-br from-[#EDE9FE] to-[#F0FFF4] min-h-[calc(100vh-140px)] flex justify-center p-4">
    <div class="bg-gradient-to-br from-[#6B46C1] to-[#38A169] min-h-[800px] w-full max-w-[1000px] mx-auto p-8 relative rounded-xl shadow-2xl">
      <section class="test-section">
        <h1 class="text-center mb-8 text-white text-4xl font-bold">Тест по Основам дискретной математики</h1>

        <form id="testForm" class="test-form" @submit.prevent="submitTest">
          <!-- Данные студента -->
          <div class="user-info bg-white p-8 rounded-2xl mb-8 flex flex-col shadow-lg border border-[#6B46C1]">
            <h2 class="text-2xl font-bold mb-6 text-[#6B46C1] text-center">Данные студента</h2>

            <div class="form-group mb-6">
              <label for="fullname" class="block mb-3 text-[#6B46C1] font-medium text-lg">Фамилия Имя Отчество:</label>
              <input
                type="text"
                id="fullname"
                name="fullname"
                placeholder="Введите ваше ФИО"
                v-model="formData.fullname"
                @blur="validateFullName"
                class="w-full p-4 border-2 border-gray-300 rounded-xl text-base bg-white focus:border-[#6B46C1] focus:ring-2 focus:ring-[#6B46C1] transition-all"
                :class="{ 'border-red-500': errors.fullname, 'border-[#38A169]': !errors.fullname && formData.fullname }"
              >
              <span v-if="errors.fullname" class="error-message text-red-500 text-sm block mt-2 font-medium">{{ errors.fullname }}</span>
            </div>

            <div class="form-group mb-6">
              <label for="group" class="block mb-3 text-[#6B46C1] font-medium text-lg">Группа:</label>
              <select
                id="group"
                name="group"
                v-model="formData.group"
                @change="validateGroup"
                @blur="validateGroup"
                class="w-full p-4 border-2 border-gray-300 rounded-xl text-base bg-white focus:border-[#6B46C1] focus:ring-2 focus:ring-[#6B46C1] transition-all"
                :class="{ 'border-red-500': errors.group, 'border-[#38A169]': !errors.group && formData.group }"
              >
                <option value="">-- Выберите группу --</option>
                <optgroup label="1 курс" class="text-[#6B46C1]">
                  <option value="ИТ-25-1">ИТ-25-1</option>
                  <option value="ИТ-25-2">ИТ-25-2</option>
                  <option value="ПИ-25-1">ПИ-25-1</option>
                </optgroup>
                <optgroup label="2 курс" class="text-[#6B46C1]">
                  <option value="ИТ-24-1">ИТ-24-1</option>
                  <option value="ИТ-24-2">ИТ-24-2</option>
                  <option value="ПИ-24-1">ПИ-24-1</option>
                </optgroup>
                <optgroup label="3 курс" class="text-[#6B46C1]">
                  <option value="ИТ-23-1">ИТ-23-1</option>
                  <option value="ИТ-23-2">ИТ-23-2</option>
                  <option value="ПИ-23-1">ПИ-23-1</option>
                </optgroup>
                <optgroup label="4 курс" class="text-[#6B46C1]">
                  <option value="ИТ-22-1">ИТ-22-1</option>
                  <option value="ИТ-22-2">ИТ-22-2</option>
                  <option value="ПИ-22-1">ПИ-22-1</option>
                </optgroup>
              </select>
              <span v-if="errors.group" class="error-message text-red-500 text-sm block mt-2 font-medium">{{ errors.group }}</span>
            </div>
          </div>

          <!-- Вопрос 1 -->
          <div class="question bg-white mb-8 p-8 rounded-2xl shadow-lg border border-[#6B46C1]">
            <h3 class="text-xl font-bold mb-6 text-[#6B46C1]">Вопрос 1: Что измеряется в Омах?</h3>
            <div class="options radio-options-options space-y-4">
              <label class="flex items-center p-4 cursor-pointer rounded-xl border-2 border-transparent hover:border-[#6B46C1] hover:bg-[#EDE9FE] transition-all">
                <input
                  type="radio"
                  name="question1"
                  value="a"
                  v-model="formData.question1"
                  class="mr-4 w-5 h-5 text-[#6B46C1] focus:ring-[#6B46C1]"
                  @change="validateQuestion1"
                >
                <span class="text-gray-800 text-lg">а) Электрическое сопротивление</span>
              </label>
              <label class="flex items-center p-4 cursor-pointer rounded-xl border-2 border-transparent hover:border-[#6B46C1] hover:bg-[#EDE9FE] transition-all">
                <input
                  type="radio"
                  name="question1"
                  value="b"
                  v-model="formData.question1"
                  class="mr-4 w-5 h-5 text-[#6B46C1] focus:ring-[#6B46C1]"
                  @change="validateQuestion1"
                >
                <span class="text-gray-800 text-lg">b) Электрическое напряжение</span>
              </label>
              <label class="flex items-center p-4 cursor-pointer rounded-xl border-2 border-transparent hover:border-[#6B46C1] hover:bg-[#EDE9FE] transition-all">
                <input
                  type="radio"
                  name="question1"
                  value="c"
                  v-model="formData.question1"
                  class="mr-4 w-5 h-5 text-[#6B46C1] focus:ring-[#6B46C1]"
                  @change="validateQuestion1"
                >
                <span class="text-gray-800 text-lg">c) Сила тока</span>
              </label>
            </div>
            <span v-if="errors.question1" class="error-message text-red-500 text-base block mt-4 font-medium">{{ errors.question1 }}</span>
          </div>

          <!-- Вопрос 2 -->
          <div class="question bg-white mb-8 p-8 rounded-2xl shadow-lg border border-[#6B46C1]">
            <h3 class="text-xl font-bold mb-6 text-[#6B46C1]">Вопрос 2: Какой компонент используется для усиления сигнала?</h3>
            <div class="form-group">
              <select
                name="question2"
                v-model="formData.question2"
                @change="validateQuestion2"
                @blur="validateQuestion2"
                class="w-full p-4 border-2 border-gray-300 rounded-xl text-base bg-white focus:border-[#6B46C1] focus:ring-2 focus:ring-[#6B46C1] transition-all"
                :class="{ 'border-red-500': errors.question2, 'border-[#38A169]': !errors.question2 && formData.question2 }"
              >
                <option value="">-- Выберите ответ --</option>
                <option value="resistor">Резистор</option>
                <option value="capacitor">Конденсатор</option>
                <option value="transistor">Транзистор</option>
                <option value="diode">Диод</option>
              </select>
              <span v-if="errors.question2" class="error-message text-red-500 text-base block mt-4 font-medium">{{ errors.question2 }}</span>
            </div>
          </div>

          <!-- Вопрос 3 -->
          <div class="question bg-white mb-8 p-8 rounded-2xl shadow-lg border border-[#6B46C1]">
            <h3 class="text-xl font-bold mb-6 text-[#6B46C1]">Вопрос 3: Опишите принцип работы MVC архитектуры (минимум 35 слов)</h3>
            <div class="form-group input-questions flex flex-col gap-6">
              <label class="flex flex-col text-gray-800 text-lg">
                Ваш ответ:
                <textarea
                  name="question3"
                  placeholder="Введите развернутый ответ..."
                  v-model="formData.question3"
                  @blur="validateQuestion3"
                  rows="6"
                  class="p-4 border-2 border-gray-300 rounded-xl mt-2 bg-white focus:border-[#6B46C1] focus:ring-2 focus:ring-[#6B46C1] transition-all resize-none"
                  :class="{ 'border-red-500': errors.question3, 'border-[#38A169]': !errors.question3 && formData.question3 }"
                ></textarea>
              </label>
            </div>
            <span v-if="errors.question3" class="error-message text-red-500 text-base block mt-4 font-medium">{{ errors.question3 }}</span>
          </div>

          <!-- Кнопки -->
          <div class="form-buttons flex justify-between mt-12">
            <button
              type="submit"
              class="submit-btn px-8 py-4 bg-gradient-to-r from-[#6B46C1] to-[#38A169] text-white rounded-2xl cursor-pointer text-lg font-bold hover:from-[#553C9A] hover:to-[#2F855A] transition-all duration-300 shadow-lg hover:shadow-xl transform hover:scale-105"
            >
              Отправить тест
            </button>
            <button
              type="button"
              class="reset-btn px-8 py-4 bg-gradient-to-r from-[#EF4444] to-[#DC2626] text-white rounded-2xl cursor-pointer text-lg font-bold hover:from-[#DC2626] hover:to-[#B91C1C] transition-all duration-300 shadow-lg hover:shadow-xl transform hover:scale-105"
              @click="clearForm"
            >
              Очистить форму
            </button>
          </div>
        </form>

        <!-- Результаты теста -->
        <div v-if="testResults" class="mt-8 bg-white p-8 rounded-2xl shadow-lg border border-[#6B46C1]">
          <h2 class="text-2xl font-bold mb-6 text-[#6B46C1] text-center">Результаты теста</h2>
          <div class="text-center mb-6">
            <p class="text-xl mb-2">Правильных ответов: <strong class="text-[#6B46C1]">{{ testResults.score }} из {{ testResults.total }}</strong></p>
            <p class="text-lg">Процент правильных ответов: <strong class="text-[#38A169]">{{ testResults.percentage }}%</strong></p>
          </div>
          <div class="results-details">
            <h3 class="text-xl font-bold mb-4 text-[#6B46C1]">Детализация по вопросам:</h3>
            <ul class="space-y-3">
              <li
                v-for="(isCorrect, question) in testResults.details"
                :key="question"
                class="p-4 rounded-lg"
                :class="isCorrect ? 'bg-green-100 border border-green-300' : 'bg-red-100 border border-red-300'"
              >
                <strong>{{ question }}:</strong>
                <span :class="isCorrect ? 'text-green-700' : 'text-red-700'">
                  {{ isCorrect ? ' Верно' : ' Неверно' }}
                </span>
              </li>
            </ul>
          </div>
        </div>
      </section>
    </div>
  </div>
</template>

<script setup>
import { reactive, ref } from 'vue'

const formData = reactive({
  fullname: '',
  group: '',
  question1: '',
  question2: '',
  question3: ''
})

const errors = reactive({
  fullname: '',
  group: '',
  question1: '',
  question2: '',
  question3: ''
})

const testResults = ref(null)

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

const validateGroup = () => {
  if (isEmpty(formData.group)) {
    errors.group = 'Выберите группу'
    return false
  }

  errors.group = ''
  return true
}

const validateQuestion1 = () => {
  if (isEmpty(formData.question1)) {
    errors.question1 = 'Выберите вариант ответа'
    return false
  }

  errors.question1 = ''
  return true
}

const validateQuestion2 = () => {
  if (isEmpty(formData.question2)) {
    errors.question2 = 'Выберите ответ'
    return false
  }

  errors.question2 = ''
  return true
}

const validateQuestion3 = () => {
  if (isEmpty(formData.question3)) {
    errors.question3 = 'Введите ответ'
    return false
  }

  const words = formData.question3.trim().split(/\s+/).filter(w => w !== '')
  if (words.length < 35) {
    errors.question3 = `Ответ должен содержать не менее 35 слов (сейчас: ${words.length})`
    return false
  }

  errors.question3 = ''
  return true
}

const submitTest = async () => {
  testResults.value = null

  const validations = [
    validateFullName(),
    validateGroup(),
    validateQuestion1(),
    validateQuestion2(),
    validateQuestion3()
  ]

  if (!validations.every(valid => valid)) {
    return
  }

  try {
    const response = await fetch('/backend/test/check', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json'
      },
      body: JSON.stringify({
        // ВАЖНО: Отправляем ФИО и Группу для сохранения в БД
        fullname: formData.fullname,
        group: formData.group,
        question1: formData.question1,
        question2: formData.question2,
        question3: formData.question3
      })
    })

    const data = await response.json()

    if (response.ok && data.success) {
      testResults.value = {
        score: data.score,
        total: data.total,
        percentage: data.percentage,
        details: data.details,
        message: data.message
      }
    } else {
      if (data.errors) {
        Object.keys(data.errors).forEach(key => {
          if (key in errors) {
            errors[key] = Array.isArray(data.errors[key]) ? data.errors[key][0] : data.errors[key]
          }
        })
      }
    }
  } catch (error) {
    console.error('Ошибка отправки теста:', error)
  }
}

const clearForm = () => {
  Object.keys(formData).forEach(key => {
    formData[key] = ''
  })
  Object.keys(errors).forEach(key => {
    errors[key] = ''
  })
  testResults.value = null
}
</script>

<style scoped>
.question {
  transition: all 0.3s ease;
}

.error-message {
  display: block;
}

.input-questions input:focus, textarea:focus {
  outline: none;
  border-color: #6B46C1;
  box-shadow: 0 0 0 3px rgba(107, 70, 193, 0.1);
}

input[type="radio"] {
  accent-color: #6B46C1;
}

select:focus {
  outline: none;
  border-color: #6B46C1;
  box-shadow: 0 0 0 3px rgba(107, 70, 193, 0.1);
}
</style>