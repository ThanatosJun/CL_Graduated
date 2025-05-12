<template>
    <!-- 留言顯示區塊 -->
    <div class="bg-yellow-50 shadow rounded-lg p-4 sm:p-5 md:p-6 mb-6 w-full">
        <h2 class="text-lg sm:text-xl md:text-2xl font-bold text-gray-800 mb-4">所有留言</h2>

        <!-- 可滾動留言容器 -->
        <div class="h-64 sm:h-80 md:h-96 overflow-y-auto scrollbar-hide space-y-4 pr-2">
        <div
            v-for="comment in comments"
            :key="comment.id"
            class="bg-white rounded-lg shadow-sm p-4 border border-yellow-100"
         >
            <div class="flex items-center justify-between mb-1">
                <img
                    :src="comment.commentor.avatar || '/images/default-avatar.png'"
                    alt="avatar"
                    class="w-8 h-8 rounded-full object-cover"
                />
                <div class="flex items-center space-x-2">
                    <span class="font-semibold text-gray-700 text-sm sm:text-base">{{ comment.commentor.name }}</span>
                    <span class="text-xs text-gray-400">{{ new Date(comment.updated_at).toLocaleString() }}</span>
                </div>
            </div>

            <p class="text-gray-700 text-sm sm:text-base leading-relaxed whitespace-pre-line">
                {{ comment.content }}
            </p>
        </div>
    </div>
  </div>
</template>

<script setup>
defineProps({
  comments: Array
});
</script>