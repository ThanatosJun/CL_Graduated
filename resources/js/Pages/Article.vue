<template>
  <div class="max-w-5xl mx-auto px-4 py-8">
    <h1 class="text-3xl sm:text-4xl md:text-5xl font-extrabold text-green-900 text-center tracking-wide drop-shadow">
      ꕥ 文章總覽
    </h1>
    <!-- 分類切換 -->
    <div class="flex flex-wrap gap-2 mb-6">
      <button
        v-for="tab in ['全部', ...uniqueCategories]"
        :key="tab"
        @click="selectedCategory = tab"
        :class="[
          'px-4 py-2 rounded-full text-sm',
          selectedCategory === tab ? 'bg-blue-600 text-white' : 'bg-gray-200 text-gray-700'
        ]"
      >
        {{ tab }}
      </button>
    </div>

    <!-- 沒有文章 -->
    <div v-if="filteredArticles.length === 0" class="text-center text-gray-500 mt-10">
      沒有符合條件的文章。
    </div>

    <!-- 文章卡片 -->
    <div v-else class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
      <Link
        v-for="article in filteredArticles"
        :key="article.id"
        :href="route('articles.show', article.id)"
        class="bg-white rounded-2xl shadow p-4 hover:shadow-lg transition block"
      >
        <h2 class="text-xl font-semibold mb-1">{{ article.title }}</h2>
        <p class="text-sm text-gray-500 mb-1">分類：{{ article.category }}</p>
        <p class="text-sm text-gray-500 mb-1">作者：{{ article.writer || '匿名' }}</p>
        <p class="text-gray-700 text-sm line-clamp-3 mt-2">{{ article.excerpt }}</p>
      </Link>
    </div>
  </div>
</template>

<script setup>
import { ref, computed } from 'vue'
import { Link } from '@inertiajs/vue3'

const props = defineProps({
  articles: Array,
})

// 根據文章內容產出所有分類
const uniqueCategories = [...new Set(props.articles.map(a => a.category))]

const selectedCategory = ref('全部')

// 篩選分類
const filteredArticles = computed(() =>
  selectedCategory.value === '全部'
    ? props.articles
    : props.articles.filter(a => a.category === selectedCategory.value)
)
</script>