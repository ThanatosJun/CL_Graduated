<script setup>
import { useForm } from "@inertiajs/vue3";

const form = useForm({
    content:null,
    nickname:null,
});

const submitComment = () => {
    form.post(route("comment-wall.create"), {
        onSuccess: () => form.reset('content'),
    });
};

defineProps({
  comments: Array,
});
</script>
<template>
    <div class="p-10">
        <div class="w-full mx-auto">
            <div class="text-center mb-4 sm:mb-6 md:mb-8">
                <h1 class="text-3xl sm:text-4xl md:text-5xl font-extrabold text-green-900 text-center tracking-wide drop-shadow">
                    ㊗︎ 留言板
                </h1>
                <p class="mt-1 sm:mt-2 text-xs sm:text-sm md:text-base text-gray-600">歡迎分享您的想法和留言</p>
            </div>
            <div class="bg-green-200/50 shadow rounded-lg p-4 sm:p-5 md:p-6 mb-6 w-full">
                <h2 class="text-lg sm:text-xl md:text-2xl font-bold text-gray-800 mb-4">所有留言</h2>

                <div class="h-64 sm:h-80 md:h-96 overflow-y-auto scrollbar-hide space-y-4 pr-2">
                    <div
                        v-for="comment in comments"
                        :key="comment.id"
                        class="bg-green-50  rounded-lg shadow-sm p-4 border border-green-100"
                    >
                        <div class="flex items-center justify-between mb-1">
                            <div class="flex items-center space-x-2">
                                <span class="font-semibold text-gray-700 text-sm sm:text-base">暱稱：{{ comment.nickname }}</span>
                                
                            </div>
                        </div>

                        <p class="text-gray-700 text-sm sm:text-base leading-relaxed whitespace-pre-line">
                            {{ comment.content }}
                        </p>
                        <span class="text-xs text-gray-400">{{ new Date(comment.updated_at).toLocaleString() }}</span>
                    </div>
                </div>
            </div>
        </div>
        <div>
            <form @submit.prevent="submitComment" class="bg-green-300/70 shadow rounded-lg p-3 sm:p-4 md:p-6">
                <div class="mb-3 sm:mb-4">
                    <label for="content" class="block text-base sm:text-xl font-medium text-gray-800 mb-1">發言暱稱</label>
                    <input
                        v-model="form.nickname"
                        type="text"
                        class="input-class mb-2"
                        placeholder="請輸入您的暱稱"
                        required
                    />
                    <label for="content" class="block text-xs sm:text-xl font-medium text-gray-800 mb-1">留言內容</label>
                    <textarea 
                        id="content"
                        v-model="form.content"
                        rows="3"
                        class="w-full px-2 sm:px-3 py-1 sm:py-2 text-xs sm:text-sm border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500"
                        placeholder="請輸入您的留言..."
                        required
                    ></textarea>
                </div>
                <div class="text-right">
                    <button class="primary-btn" :disabled="form.processing">送出</button>
                </div>
            </form>
        </div>
    </div>
</template>

<style scoped>

.scrollbar-hide::-webkit-scrollbar {
    display: none;
}

.scrollbar-hide {
    scrollbar-width: none;
}

.scrollbar-hide {
    -ms-overflow-style: none;
}

.text-xxs {
    font-size: 0.65rem;
}
</style>