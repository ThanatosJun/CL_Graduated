<script setup>
import { ref, computed, watch} from 'vue'
import { usePage } from '@inertiajs/vue3'

const cards = usePage().props.cards
const types = usePage().props.types
const selected = ref(null)
const filterTag = ref('全部')

const tags = types.map(t => t.name)

const filteredCards = computed(() =>
  filterTag.value === '全部'
    ? cards
    : cards.filter(c => c.personality?.name === filterTag.value)
)

const scrollContainer = ref(null)
const scrollAmount = 200 // 每次移動的像素

const scrollNext = () => {
  scrollContainer.value?.scrollBy({ left: scrollAmount, behavior: 'smooth' })
}

const scrollPrev = () => {
  scrollContainer.value?.scrollBy({ left: -scrollAmount, behavior: 'smooth' })
}
const currentIndex = ref(0)

watch(filterTag, () => {
  currentIndex.value = 0
})
</script>

<template>
  <div class="m-10">
    <h1 class="text-3xl sm:text-4xl md:text-5xl font-extrabold text-green-900 text-center tracking-wide drop-shadow">
      ✉ 畢業生小卡
    </h1>
    <div class="mt-10">
      <!-- 標籤切換區 -->
      <div class=" flex flex-wrap gap-2 justify-center">
        <button
          v-for="tag in ['全部', ...tags]"
          :key="tag"
          @click="filterTag = tag"
          class="px-4 py-1 rounded-full border text-base lg:text-xl font-semibold transition"
          :class="filterTag === tag
            ? 'bg-green-700 text-white border-green-700'
            : 'bg-white text-green-700 border-green-700 hover:bg-green-100'"
        >
          {{ tag }}
        </button>
      </div>
  
      <!-- 選擇卡牌區域 -->
      <div class="p-8 relative rounded-2xl my-4">
        <!-- 左側導航按鈕 -->
        <button 
          @click="scrollPrev"
          class="absolute left-0 top-1/2 -translate-y-1/2 z-10 bg-green-200 hover:bg-green-300 p-2 rounded-full shadow-md"
        >
          ←
        </button>

        <!-- 滑動容器 -->
        <div 
          ref="scrollContainer"
          class="scroll-container overflow-x-auto w-full min-h-[280px] scroll-smooth flex space-x-5 px-10"
        >
          <div 
            v-for="(card, index) in filteredCards" 
            :key="index"
            @click="selected = card"
            class="w-[180px] h-[260px] flex-shrink-0 flex flex-col bg-blue-50 rounded-lg shadow-md shadow-green-300 p-3 cursor-pointer hover:bg-teal-100 transition"
            :class="{ 'border-2 border-green-500': selected === card }"
          >
            <div>
              <p class="text-sm text-center font-medium truncate">{{ card.name }}</p>
            </div>
            <div class="flex-grow">
              <img 
                :src="'/storage/' + card.picture" 
                :alt="card.name" 
                class="w-full h-full object-contain rounded"
              />
            </div>
          </div>
        </div>

        <!-- 右側導航按鈕 -->
        <button 
          @click="scrollNext"
          class="absolute right-0 top-1/2 -translate-y-1/2 z-10 bg-green-200 hover:bg-green-300 p-2 rounded-full shadow-md"
        >
          →
        </button>
      </div>
    </div>

    <!-- 顯示區域 -->
    <div v-if="selected" class="flex flex-col md:flex-row gap-6 mb-10 bg-teal-50 rounded-xl shadow-green-800 shadow-xl p-6 border border-green-50">
      <!-- 左側照片 -->
      <div class="md:w-1/2 flex items-center justify-center">
        <div class="relative group">
          <img 
            :src="'/storage/' + selected.picture" 
            :alt="selected.name" 
            class="w-full max-w-[400px] h-[400px] object-cover rounded-xl shadow-lg transition-transform duration-300 group-hover:scale-105"
          />
        </div>
      </div>

      <!-- 右側資訊 -->
      <div class="md:w-1/2 space-y-5">
        <div class="border-b-2 border-green-100 pb-3">
          <h2 class="text-4xl font-extrabold text-green-900 tracking-tight">
            {{ selected.name }}
          </h2>
        </div>

        <div class="space-y-4 text-base sm:text-lg md:text-xl lg:text-2xl">
          <div class="flex items-start space-x-3">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0zm6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <p class="text-gray-700">
              <span class="font-bold text-green-700 block mb-1">個性分類：{{ selected.personality?.name || '未知' }}</span>
              <span class="italic text-gray-600">"{{ selected.personality?.description || '未知' }}"</span>   
            </p>
          </div>

          <div class="flex items-start space-x-3">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8h2a2 2 0 012 2v6a2 2 0 01-2 2h-2v4l-4-4H9a1.994 1.994 0 01-1.414-.586m0 0L11 14h4a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2v4l.586-.586z" />
            </svg>
            <p class="text-gray-800">
              <span class="font-bold text-green-700 block mb-1">座右銘</span>
              <span class="italic text-gray-600">"{{ selected.slogan }}"</span>
            </p>
          </div>

          <div class="flex items-start space-x-3">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-1.657l-.707-.707m2.12 4.243a4 4 0 11-5.312 0 4 4 0 015.312 0z" />
            </svg>
            <p class="text-gray-800">
              <span class="font-bold text-green-700 block mb-1">未來期許與現況</span>
              <span class="whitespace-pre-line text-gray-600">{{ selected.hope }}</span>
            </p>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<style scoped>
.scroll-container::-webkit-scrollbar {
  height: 5px;
}

.scroll-container::-webkit-scrollbar-track {
  background: transparent;
}

.scroll-container::-webkit-scrollbar-thumb {
  background-color: rgba(0, 128, 0, 0.3);
  border-radius: 4px;
}
</style>