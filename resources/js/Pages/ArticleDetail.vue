<template>
  <div class="max-w-4xl mx-auto px-6 py-12">
    <!-- 標題 -->
    <h1 class="text-4xl md:text-5xl font-extrabold mb-4 text-gray-900 leading-tight">
      {{ article.title }}
    </h1>

    <!-- 分類與作者 -->
    <div class="flex flex-col sm:flex-row sm:items-center text-sm text-gray-600 mb-10 space-y-1 sm:space-y-0 sm:space-x-6">
      <span class="text-green-700 font-medium">分類：{{ article.category }}</span>
      <span>作者：{{ article.writer }}</span>
    </div>

    <!-- 文章內容 -->
    <article class="prose prose-lg lg:prose-xl prose-green max-w-none text-justify">
      <div style="white-space: pre-wrap;">{{ article.content }}</div>
    </article>
  </div>
</template>

<script setup>
const props = defineProps({
  article: Object,
})
</script>
