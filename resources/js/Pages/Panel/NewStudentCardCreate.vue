<template>
  <div class="max-w-2xl mx-auto p-6 bg-white rounded-xl shadow-md mt-10">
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
            :src="form.preview ?? '/storage/cards/default.png'"
            alt="Preview"
          />
        </div>
        <p v-if="form.errors.picture" class="text-red-600 mt-2">{{ form.errors.picture }}</p>
      </div>

      <!-- 姓名 -->
      <TextInput label="姓名" v-model="form.name" :message="form.errors.name" />

      <!-- 標語 -->
      <TextInput label="標語" v-model="form.slogan" :message="form.errors.slogan" />

      <!-- 未來期許 -->
      <div class="mb-4">
        <label class="block mb-1 font-medium text-gray-700">未來期許</label>
        <textarea
          v-model="form.hope"
          class="w-full border rounded px-3 py-2 text-sm"
          rows="3"
          placeholder="填寫對未來的期望..."
        ></textarea>
        <p v-if="form.errors.hope" class="text-red-600 text-sm mt-1">{{ form.errors.hope }}</p>
      </div>

      <!-- 性格類型 ID 選單 -->
      <div class="mb-4">
        <label class="block mb-1 font-medium text-gray-700">性格類型</label>
        <select
          v-model="form.personality_type_id"
          class="w-full border rounded px-3 py-2 text-sm"
        >
          <option disabled value="">請選擇性格</option>
          <option v-for="id in 12" :key="id" :value="id">
            類型 {{ id }}
          </option>
        </select>
        <p v-if="form.errors.personality_type_id" class="text-red-600 text-sm mt-1">{{ form.errors.personality_type_id }}</p>
      </div>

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
  name: null,
  slogan: null,
  hope: null,
  personality_type_id: null,
  picture: null,
  preview: null,
})

const handleImage = (e) => {
  form.picture = e.target.files[0]
  form.preview = URL.createObjectURL(file)
}

const submit = () => {
  form.post(route('student-card.create'), {
    forceFormData: true,
    onSuccess: () => {
      form.reset();
      if (form.preview) {
        URL.revokeObjectURL(form.preview);
        form.preview = null
      }
      alert('學生小卡新增成功');
    },
    onError: (errors) => {
      console.error(errors)
    }
  })
}
</script>
