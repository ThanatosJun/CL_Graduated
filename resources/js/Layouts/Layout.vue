<!-- resources/js/Layouts/AppLayout.vue -->
<template>
  
  <div class="min-h-screen flex flex-col">
    <Navbar />
    <button
      @click="goBack"
      class="fixed bottom-4 left-4 w-10 h-10 bg-blue-600 hover:bg-blue-700 text-white rounded-full flex items-center justify-center shadow-lg z-50"
      aria-label="返回上一頁"
      title="返回上一頁"
    >
      <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
      </svg>
    </button>
    <main class="flex-1 p-0">
      <slot />
    </main>

    <Footer />
  </div>
</template>

<script setup>
import Navbar from '@/Components/Navbar.vue'
import Footer from '@/Components/Footer.vue'
function goBack() {
  if (window.history.length > 1) {
    window.history.back()
  } else {
    router.visit('/')
  }
}
</script>