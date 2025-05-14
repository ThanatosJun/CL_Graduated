<template>
  <main class="max-w-3xl mx-auto px-4 py-10">
    <h1 class="text-4xl font-bold mb-4">{{ article.title }}</h1>
    <div class="text-sm text-gray-500 mb-6">{{ article.category }}</div>
    <article class="prose max-w-none" v-html="article.content"></article>
  </main>
</template>

<script setup>
const props = defineProps({
  article: Object,
})
</script>
