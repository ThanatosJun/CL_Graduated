<template>
  <div class="max-w-3xl mx-auto p-6 bg-white shadow-md rounded-lg m-5">
    <h2 class="text-2xl font-bold mb-6">新增文章</h2>

    <form @submit.prevent="submit">
      <TextInput label="標題" v-model="form.title" :message="form.errors.title" />
      <TextInput label="作者" v-model="form.writer" :message="form.errors.writer" />
      <TextInput label="分類" v-model="form.category" :message="form.errors.category" />

      <div class="mb-4">
        <label class="block text-sm font-medium text-gray-700 mb-1">文章內容</label>
        <textarea
          v-model="form.content"
          rows="8"
          class="w-full border border-gray-300 rounded-md p-2 focus:outline-none focus:ring-2 focus:ring-indigo-300"
        ></textarea>
        <p v-if="form.errors.content" class="text-red-500 text-sm mt-1">{{ form.errors.content }}</p>
      </div>

      <button
        type="submit"
        class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold px-5 py-2 rounded-lg transition"
        :disabled="form.processing"
      >
        建立文章
      </button>
    </form>

    <p v-if="$page.props.flash.success" class="text-green-600 mt-4">
      {{ $page.props.flash.success }}
    </p>
    <p v-if="$page.props.flash.error" class="text-red-600 mt-4">
      {{ $page.props.flash.error }}
    </p>
  </div>
</template>

<script setup>
import { useForm } from '@inertiajs/vue3'
import TextInput from '@/Components/TextInput.vue'



const form = useForm({
  title: null,
  writer: null,
  category: null,
  content: null,
})

const submit = () => {
  form.post(route('article.create'), {
    onSuccess: () => {
      form.reset();
      alert('文章新增成功');
    },
    onError: (errors) => {
      console.error(errors)
    },
  })
}
</script>
