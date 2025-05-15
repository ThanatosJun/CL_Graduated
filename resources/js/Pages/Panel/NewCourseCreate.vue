<template>
  <div class="max-w-2xl mx-auto p-6 bg-white shadow rounded-lg m-5">
    <h2 class="text-2xl font-bold mb-6">新增課程</h2>

    <form @submit.prevent="submit">
      <TextInput label="課程名稱" v-model="form.course" :message="form.errors.course" />
      <TextInput label="學分數" v-model="form.credit" :message="form.errors.credit" />
      <TextInput label="教授" v-model="form.professor" :message="form.errors.professor" />
      <TextInput label="年級" v-model="form.grade" :message="form.errors.grade" />
      <TextInput label="課程標語" v-model="form.slogan" :message="form.errors.slogan" />

      <div class="mb-4">
        <label class="block text-sm font-medium text-gray-700 mb-1">課程內容</label>
        <textarea v-model="form.content" rows="5"
          class="w-full border-gray-300 rounded-md shadow-sm focus:ring focus:ring-indigo-200"
        ></textarea>
        <p v-if="form.errors.content" class="text-red-500 text-sm mt-1">{{ form.errors.content }}</p>
      </div>

      <button
        type="submit"
        class="bg-indigo-600 text-white font-semibold px-4 py-2 rounded hover:bg-indigo-700 disabled:opacity-50"
        :disabled="form.processing"
      >
        新增課程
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
  course: null,
  credit: null,
  professor: null,
  grade: null,
  slogan: null,
  content: null,
})

const submit = () => {
  form.post(route('course.create'), {
    onSuccess: () => {
      form.reset();
      alert('課程新增成功');
    },
    onError: (errors) => {
      console.error(errors)
    },
  })
}
</script>
