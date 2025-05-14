<template>
  <div class="max-w-xl mx-auto p-6 bg-white rounded-xl shadow-md mt-10">
    <h2 class="text-2xl font-bold mb-6 text-center text-green-700">新增學生小卡</h2>

    <form @submit.prevent="submit">
      <!-- 頭像預覽與上傳 -->
      <div class="mb-6 text-center">
        <div class="relative w-32 h-32 mx-auto rounded-full border border-slate-300 overflow-hidden">
          <label for="picture" class="absolute inset-0 grid content-end cursor-pointer bg-white/80">
            <span class="text-sm pb-1 text-center">上傳圖片</span>
          </label>
          <input type="file" id="picture" hidden @input="handleImage" />
          <img
            class="object-cover w-full h-full"
            :src="form.preview ?? '/storage/avatars/default.png'"
            alt="Preview"
          />
        </div>
        <p v-if="form.errors.picture" class="text-red-600 mt-2">{{ form.errors.picture }}</p>
      </div>

      <!-- 性格類型 ID -->
      <TextInput
        label="性格類型 ID"
        v-model="form.personality_type_id"
        :message="form.errors.personality_type_id"
        type="number"
      />

      <!-- 姓名 -->
      <TextInput label="姓名" v-model="form.name" :message="form.errors.name" />

      <!-- 標語 -->
      <TextInput label="標語" v-model="form.slogan" :message="form.errors.slogan" />

      <!-- 按鈕 -->
      <div class="mt-6 text-center">
        <button
          type="submit"
          class="bg-green-600 hover:bg-green-700 text-white font-semibold py-2 px-6 rounded-lg transition"
          :disabled="form.processing"
        >
          新增小卡
        </button>
      </div>
    </form>
  </div>
</template>

<script setup>
import { useForm } from '@inertiajs/vue3'
import TextInput from '@/Components/TextInput.vue'

const form = useForm({
  personality_type_id: '',
  name: '',
  slogan: '',
  picture: null,
  preview: null,
})

const handleImage = (e) => {
  const file = e.target.files[0]
  form.picture = file

  if (file) {
    form.preview = URL.createObjectURL(file)
  }
}

const submit = () => {
  form.post(route('student-card.create'), {
    forceFormData: true,
    onSuccess: () => {
      form.reset()
      form.preview = null
      alert('小卡新增成功！')
    },
    onError: (errors) => {
      console.error(errors)
    }
  })
}
</script>

<style scoped>

</style>
