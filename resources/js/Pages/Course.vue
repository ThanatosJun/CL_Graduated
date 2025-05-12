<template>
  <div class="min-h-screen bg-gradient-to-br from-green-50 to-white py-12 px-4">
    <div class="max-w-7xl mx-auto space-y-10">
      <h1 class="text-3xl sm:text-4xl md:text-5xl font-extrabold text-green-900 text-center tracking-wide drop-shadow">
        🌱 必修課程導覽
      </h1>

      <div
        v-for="course in courses"
        :key="course.id"
        class="bg-white p-6 sm:p-8 rounded-2xl shadow-md hover:shadow-xl transition-shadow duration-300 border border-green-100"
      >
        <div class="flex flex-col sm:flex-row sm:justify-between sm:items-start mb-2 gap-2">
          <h2 class="text-xl sm:text-2xl md:text-3xl font-semibold text-green-800">
            {{ course.course }}
          </h2>
          <span
            class="text-s sm:text-base bg-green-100 text-green-700 font-medium px-3 py-1 rounded-full"
          >
            {{ course.grade }}｜{{ course.credit }} 學分
          </span>
        </div>

        <p class="text-lg sm:text-xl text-gray-500 mb-1">👨‍🏫 授課教授：{{ course.professor }}</p>

        <blockquote class="text-green-700 italic border-l-4 border-green-400 pl-4 my-3 text-lg sm:text-xl md:text-2xl">
          「{{ course.slogan }}」
        </blockquote>

        <p class="text-gray-800 whitespace-pre-line leading-relaxed tracking-wide text-sm sm:text-base md:text-lg">
          {{ course.content }}
        </p>
      </div>
    </div>
  </div>
</template>

<script setup>
defineProps({
  courses: Array
});
</script>