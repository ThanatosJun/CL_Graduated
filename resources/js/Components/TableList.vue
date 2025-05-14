<template>
  <div>
    <h2 class="text-xl font-semibold mb-2">{{ title }}</h2>

    <table class="table-auto w-full text-center border-collapse">
      <thead>
        <tr class="bg-gray-100">
          <th v-for="header in headers" :key="header.key" class="px-4 py-2 border">
            {{ header.label }}
          </th>
          <th class="px-4 py-2 border w-[200px]">操作</th>
        </tr>
      </thead>

      <tbody>
        <tr v-for="item in items" :key="item.id">
          <td v-for="header in headers" :key="header.key" class="px-4 py-2 border">
            <template v-if="editingItem && editingItem.id === item.id">
              <template v-if="header.key === 'avatar' || header.key === 'picture'">
                <input 
                  type="file" 
                  @change="handleFileChange" 
                  class="px-2 py-1 border rounded w-full" 
                  accept="image/*" 
                />
              </template>
              <template v-else>
                <input
                  v-model="editingItem[header.key]"
                  :type="header.key === 'password' ? 'password' : 'text'"
                  class="px-2 py-1 border rounded w-full"
                />
              </template>
            </template>
            <template v-else>
              <span v-if="header.key === 'password'">••••••</span>
              <span v-else-if="header.key === 'avatar' || header.key === 'picture'" class="flex justify-center">
                <img :src="getImageSrc(item[header.key])" class="w-12 h-12 rounded-full" />
              </span>
              <span v-else>{{ item[header.key] }}</span>
            </template>
          </td>

          <!-- 操作欄 -->
          <td class="px-4 py-2 border">
            <div v-if="editingItem && editingItem.id === item.id" class="flex justify-center space-x-2">
              <button
                @click="saveWithImage(item)"
                class="px-2 py-1 bg-green-500 text-white rounded hover:bg-green-700"
              >
                保存
              </button>
              <button
                @click="cancelEdit"
                class="px-2 py-1 bg-gray-500 text-white rounded hover:bg-gray-700"
              >
                取消
              </button>
            </div>
            <div v-else class="flex justify-center space-x-2">
              <button
                @click="startEdit(item)"
                class="px-2 py-1 bg-blue-500 text-white rounded hover:bg-blue-700"
              >
                編輯
              </button>
              <form @submit.prevent="$emit('delete', item.id)">
                <button
                  type="submit"
                  class="px-2 py-1 bg-red-500 text-white rounded hover:bg-red-700"
                >
                  刪除
                </button>
              </form>
            </div>
          </td>
        </tr>
      </tbody>
    </table>
  </div>
</template>

<script setup>
defineProps({
  title: String,
  headers: Array, // e.g., [{ key: 'name', label: '姓名' }, ...]
  items: Array,
  editingItem: Object,
  tableType: String, // e.g., 'user' or 'studentcard'
})

import { ref } from 'vue';

const getImageSrc = (path) => {
  return path ? `/storage/${path}` : '/storage/avatars/default.png';
};

const imageFile = ref(null);

const emit = defineEmits(['edit', 'save', 'cancel', 'delete'])

const handleFileChange = (e) => {
  const file = e.target.files[0];
  if (!file) return;
  
  imageFile.value = file;
};

const startEdit = (item) => {
  imageFile.value = null;
  emit('edit', item);
};

const cancelEdit = () => {
  imageFile.value = null;
  emit('cancel');
};

const saveWithImage = (item) => {
  if (imageFile.value) {
    const updatedItem = {
      ...item,
      imageFile: imageFile.value
    };
    emit('save', updatedItem);
  } else {
    emit('save', item);
  }
};
</script>
