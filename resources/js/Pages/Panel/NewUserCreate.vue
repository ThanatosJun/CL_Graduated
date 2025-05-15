<template>
    <div class="p-6">
        <h2 class="text-xl font-bold mb-4">新增使用者</h2>
        <form @submit.prevent="submit">
            <!-- Upload Avatar -->
             <div class="grid place-items-center">
                <div class="relative w-28 h-28 rounded-full overflow-hidden border border-slate-300">
                    <label for="avatar" class="absolute inset-0 grid content-end cursro-pointer">
                        <span class="bg-white/70 pb-2 text-center">Avatar</span>
                    </label>
                    <input type="file" @input="change" id="avatar" hidden />
                    <img class="object-cover w-28 h-28" :src="form.preview ?? '/storage/avatars/default.png'" alt="preview image">
                </div>
                <p class="error mt-2">{{ form.errors.avatar }}</p>
             </div>

            <TextInput label="name" v-model="form.name" :message="form.errors.name" />

            <TextInput label="fakename" v-model="form.fakename" :message="form.errors.name" />

            <TextInput label="email" type="email" v-model="form.email" :message="form.errors.email" />

            <TextInput label="password" type="password" v-model="form.password" :message="form.errors.password" />

            <div class="mb-4">
                <label for="role" class="block text-sm font-medium text-gray-700 mb-1">Role</label>
                <select
                    id="role"
                    v-model="form.role"
                    class="input"
                >
                    <option disabled value="">-- 請選擇角色 --</option>
                    <option value="admin">Admin</option>
                    <option value="student">Student</option>
                    <option value="normal">Normal</option>
                    <option value="visitor">Visitor</option>
                </select>
                <p class="text-red-500 text-sm mt-1">{{ form.errors.role }}</p>
            </div>
            <div>
                <p class="text-slate-600 mb-2">GO BACK <a :href="route('panel')" class="text-link">panel</a></p>
                <button class="primary-btn" :disabled="form.processing">ADD USER</button>
            </div>
        </form>
    </div>
</template>

<script setup>
import { useForm } from '@inertiajs/vue3'
import TextInput from "@/Components/TextInput.vue";

const form = useForm({
  name: null,
  fakename:null,
  email: null,
  password: null,
  role: null,
  avatar: null,
});

const change = (e) =>{
    form.avatar = e.target.files[0];
    form.preview = URL.createObjectURL(e.target.files[0]);
};

function submit() {
  form.post(route('user.create'), {
    forceFormData: true,
    onSuccess: () => {
      form.reset();
      if (form.preview) {
        URL.revokeObjectURL(form.preview);
      }
      alert('使用者新增成功');
    },
    onError: (err) => {
      console.error(err);
    },
  });
};

</script>

<style scoped>
.input {
  width: 100%;
  padding: 0.5rem;
  border: 1px solid #ddd;
  border-radius: 0.25rem;
}
</style>
