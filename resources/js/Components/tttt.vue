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
            <template v-if="isEditing(item.id)">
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
                  v-model="editingData[header.key]"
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
            <div v-if="isEditing(item.id)" class="flex justify-center space-x-2">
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
import { ref, defineProps, defineEmits } from 'vue';

const props = defineProps({
  title: String,
  headers: Array, // e.g., [{ key: 'name', label: '姓名' }, ...]
  items: Array,
  editingItem: Object,
  tableType: String, // e.g., 'user' or 'studentcard'
});

// 本地管理編輯狀態
const editingId = ref(null);
const editingData = ref({});
const imageFile = ref(null);

const emit = defineEmits(['edit', 'save', 'cancel', 'delete']);

const getImageSrc = (path) => {
  return path ? `/storage/${path}` : '/storage/avatars/default.png';
};

const handleFileChange = (e) => {
  const file = e.target.files[0];
  if (!file) return;
  
  imageFile.value = file;
};

// 檢查是否正在編輯特定項目
const isEditing = (itemId) => {
  return editingId.value === itemId && props.tableType === editingData.value.tableType;
};

// 開始編輯時重置頭像預覽
const startEdit = (item) => {
  imageFile.value = null;
  editingId.value = item.id;
  // 複製項目數據並添加 tableType 標識
  editingData.value = {
    ...item,
    tableType: props.tableType
  };
  console.log('編輯中：', editingData.value);
  emit('edit', editingData.value);
};

// 取消編輯時清除預覽
const cancelEdit = () => {
  imageFile.value = null;
  editingId.value = null;
  editingData.value = {};
  emit('cancel');
};

const saveWithImage = (item) => {
  // 如果有新上傳的頭像，將其添加到項目中
  if (imageFile.value) {
    const updatedItem = {
      ...editingData.value,
      imageFile: imageFile.value,
      tableType: props.tableType
    };
    console.log('保存項目（含圖片）：', updatedItem);
    emit('save', updatedItem);
  } else {
    // 沒有新頭像，直接保存
    const updatedItem = {
      ...editingData.value,
      tableType: props.tableType
    };
    console.log('保存項目：', updatedItem);
    emit('save', updatedItem);
  }
  
  // 重置編輯狀態
  editingId.value = null;
  editingData.value = {};
};
</script>