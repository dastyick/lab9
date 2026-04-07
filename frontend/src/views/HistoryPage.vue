<template>
  <div class="bg-gradient-to-br from-[#EDE9FE] to-[#F0FFF4] min-h-[calc(100vh-140px)] py-8">
    <div class="max-w-4xl mx-auto px-4">
      <h1 class="text-3xl font-bold text-center mb-8 text-transparent bg-clip-text bg-gradient-to-r from-[#6B46C1] to-[#38A169]">
        История просмотра
      </h1>

      <div class="space-y-6">
        <!-- История текущего сеанса -->
        <div class="bg-white rounded-2xl shadow-lg border border-[#6B46C1] p-6">
          <h2 class="text-xl font-bold mb-4 text-[#6B46C1] text-center">История текущего сеанса</h2>

          <div class="overflow-x-auto">
            <table class="w-full border-collapse">
              <thead>
                <tr class="bg-gradient-to-r from-[#6B46C1] to-[#6B46C1] text-white">
                  <th class="p-3 text-left border border-[#6B46C1]">Страница</th>
                  <th class="p-3 text-center border border-[#6B46C1]">Количество посещений</th>
                </tr>
              </thead>
              <tbody>
                <tr
                  v-for="item in historyStore.getSessionHistory"
                  :key="item.name"
                  class="border-b border-[#EDE9FE] hover:bg-[#EDE9FE] transition-colors"
                >
                  <td class="p-3 border border-gray-200">{{ item.name }}</td>
                  <td class="p-3 text-center border border-gray-200 font-semibold">{{ item.count }}</td>
                </tr>
                <tr v-if="!historyStore.hasSessionData">
                  <td colspan="2" class="p-4 text-center text-gray-500 italic border border-gray-200">
                    Нет данных для отображения
                  </td>
                </tr>
              </tbody>
            </table>
          </div>

          <div class="text-center mt-4">
            <button
              @click="clearSessionHistory"
              class="px-4 py-2 bg-gradient-to-r from-[#6B46C1] to-[#6B46C1] text-white rounded-lg hover:from-[#553C9A] hover:to-[#553C9A] transition-all duration-300 shadow-md hover:shadow-lg"
            >
              Очистить историю сеанса
            </button>
          </div>
        </div>

        <!-- История за все время -->
        <div class="bg-white rounded-2xl shadow-lg border border-[#38A169] p-6">
          <h2 class="text-xl font-bold mb-4 text-[#38A169] text-center">История за все время</h2>

          <div class="overflow-x-auto">
            <table class="w-full border-collapse">
              <thead>
                <tr class="bg-gradient-to-r from-[#38A169] to-[#38A169] text-white">
                  <th class="p-3 text-left border border-[#38A169]">Страница</th>
                  <th class="p-3 text-center border border-[#38A169]">Количество посещений</th>
                </tr>
              </thead>
              <tbody>
                <tr
                  v-for="item in historyStore.getTotalHistory"
                  :key="item.name"
                  class="border-b border-green-100 hover:bg-green-50 transition-colors"
                >
                  <td class="p-3 border border-gray-200">{{ item.name }}</td>
                  <td class="p-3 text-center border border-gray-200 font-semibold">{{ item.count }}</td>
                </tr>
                <tr v-if="!historyStore.hasTotalData">
                  <td colspan="2" class="p-4 text-center text-gray-500 italic border border-gray-200">
                    Нет данных для отображения
                  </td>
                </tr>
              </tbody>
            </table>
          </div>

          <div class="text-center mt-4">
            <button
              @click="clearTotalHistory"
              class="px-4 py-2 bg-gradient-to-r from-red-500 to-red-600 text-white rounded-lg hover:from-red-600 hover:to-red-700 transition-all duration-300 shadow-md hover:shadow-lg"
            >
              Очистить всю историю
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { useHistoryStore } from '../stores/historyStore'

const historyStore = useHistoryStore()

const clearSessionHistory = () => {
  if (confirm('Вы уверены, что хотите очистить историю текущего сеанса?')) {
    historyStore.clearSession()
  }
}

const clearTotalHistory = () => {
  if (confirm('Вы уверены, что хотите очистить всю историю просмотров?')) {
    historyStore.clearTotal()
  }
}
</script>
