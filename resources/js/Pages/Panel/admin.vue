<template class="font-sans">
  <div class="p-6">
    <h1 class="text-2xl font-bold mb-4">Admin 後台管理</h1>

    <!-- Tab buttons -->
    <div class="flex space-x-4 mb-6">
      <button
        class="btn"
        :class="{ 'bg-green-700': activeTab === 'users' }"
        @click="activeTab = 'users'"
      >User</button>
      <button
        class="btn"
        :class="{ 'bg-green-700': activeTab === 'studentCards' }"
        @click="activeTab = 'studentCards'"
      >StudentCard</button>
      <button
        class="btn"
        :class="{ 'bg-green-700': activeTab === 'comments' }"
        @click="activeTab = 'comments'"
      >Comment</button>
    </div>

    <!-- User Tab -->
    <div v-if="activeTab === 'users'">
       <div class="mb-2">
        <button class="btn bg-blue-600" @click="createStudentCard">+新增使用者</button>
      </div>
      <TableList
        title="使用者列表"
        :headers="[
          { key: 'id', label: 'ID' },
          { key: 'role', label: '角色權限' },
          { key: 'avatar', label: '使用者圖示'},
          { key: 'name', label: '姓名' },
          { key: 'fakename', label: '假名' },
          { key: 'email', label: 'Email', type: 'email' },
          { key: 'password', label: '密碼' }
        ]"
        :items="users"
        :editingItem="editingItem?.type === 'user' ? editingItem : null"
        @edit="editUser"
        @save="saveUser"
        @cancel="cancelEdit"
        @delete="deleteUser"
      />
    </div>

    <!-- StudentCard Tab -->
    <div v-else-if="activeTab === 'studentCards'">
      <div class="mb-2">
        <button class="btn bg-blue-600" @click="createStudentCard">+新增卡片</button>
      </div>
      <TableList
        title="畢業生小卡列表"
        :headers="[
          { key: 'id', label: 'ID' },
          { key: 'personality_type_id', label: '性格ID' },
          { key: 'name', label: '姓名' },
          { key: 'slogan', label: '標語' },
          { key: 'picture', label: '照片' }
        ]"
        :items="studentCards"
        :editingItem="editingItem?.type === 'card' ? editingItem : null"
        @edit="editCard"
        @save="saveCard"
        @cancel="cancelEdit"
        @delete="deleteStudentCard"
      />
    </div>

    <!-- Comment Tab -->
    <div v-else-if="activeTab === 'comments'">
      <div class="mb-2">
        <button class="btn bg-blue-600" @click="createStudentCard">+新增留言</button>
      </div>
      <TableList
        title="留言列表"
        :headers="[
          { key: 'id', label: 'ID' },
          { key: 'nickname', label: '留言暱稱' },
          { key: 'content', label: '內容'},
          { key: 'created_at', label: '留言時間' },
        ]"
        :items="comments"
        :editingItem="editingItem?.type === 'card' ? editingItem : null"
        @edit="editComment"
        @save="saveComment"
        @cancel="cancelEdit"
        @delete="deleteComment"
      />
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue'
import { usePage } from '@inertiajs/vue3'
// import Paginate from "vuejs-paginate-next";

const {users, studentCards, comments} = usePage().props

const activeTab = ref(localStorage.getItem('activeTab') || 'users');

// Control
import { Inertia } from '@inertiajs/inertia';
import { useForm } from "@inertiajs/vue3";
import TableList from '../../Components/TableList.vue';

// Delete
const deleteUser = (user_id) => {
    localStorage.setItem('activeTab', activeTab.value);
    const form = useForm({
        _method: 'DELETE',
    });

    form.post(route('user.delete', user_id), {
        onSuccess: () => {
        console.log(`用戶 ${user_id} 已被刪除`);
        Inertia.reload({ only: ['users'] });
        },
        onError: () => {
        console.error('刪除失敗');
        }
    });
};


const deleteStudentCard = (card_id) => {
    localStorage.setItem('activeTab', activeTab.value);
    const form = useForm({
        _method: 'DELETE',
    });

    form.post(route('student-card.delete', card_id), {
        onSuccess: () => {
        console.log(`學生卡牌 ${card_id} 已被刪除`);
        Inertia.reload({ only: ['studentCards'] });
        },
        onError: () => {
        console.error('刪除失敗');
        }
    });
};

const deleteComment = (comment_id) => {
    localStorage.setItem('activeTab', activeTab.value);
    const form = useForm({
        _method: 'DELETE',
    });

    form.post(route('comment.delete', comment_id), {
        onSuccess: () => {
        console.log(`留言 ${comment_id} 已被刪除`);
        Inertia.reload({ only: ['comments'] });
        },
        onError: () => {
        console.error('刪除失敗');
        }
    });
};


// Edit
const editingItem = ref(null);

const editUser = (user) => {
  editingItem.value = { ...user, type: 'user'};
};

function editCard(card) {
  editingItem.value = { ...card, type: 'card' }
}

function editComment(comment) {
  editingItem.value = { ...comment, type: 'comment' }
}

const cancelEdit = () => {
  editingItem.value = null;
};

const saveUser = (item) => {
  localStorage.setItem('activeTab', activeTab.value);

  const formData = new FormData();

  formData.append('_method', 'PUT');
  formData.append('id', item.id);
  formData.append('role', editingItem.value.role);
  formData.append('name', editingItem.value.name);
  formData.append('fakename', editingItem.value.fakename);
  formData.append('email', editingItem.value.email);

  if (editingItem.value.password) {
    formData.append('password', editingItem.value.password);
  }

  if (item.imageFile instanceof File) {
    formData.append('avatar', item.imageFile);
  }

  Inertia.post(route('user.update'), formData, {
    forceFormData: true,
    onSuccess: () => {
      console.log('使用者資料已更新');
      Inertia.reload({ only: ['users'] });
      editingItem.value = null;
    },
    onError: (errors) => {
      console.error('修改失敗', errors);
    }
  });
};


const saveCard = (item) => {
  localStorage.setItem('activeTab', activeTab.value);
   // 檢查是否有上傳的頭像文件
  const hasImageFile = item.imageFile instanceof File;
   
  if (hasImageFile) {
    const formData = new FormData();
    formData.append('_method', 'PUT');
    formData.append('id', item.id);
    formData.append('personality_type_id', editingItem.value.personality_type_id);
    formData.append('name', editingItem.value.name);
    formData.append('slogan', editingItem.value.slogan);
    formData.append('picture', item.imageFile);  // 確保這是 File 物件

    Inertia.post(route('student-card.update'), formData, {
      forceFormData: true,
      onSuccess: () => {
        console.log('資料及相片已更新');
        Inertia.reload({ only: ['studentCards'] });
        editingItem.value = null;
      },
      onError: (errors) => {
        console.error('修改失敗', errors);
      }
    });
  }
};

function saveComment() {
  localStorage.setItem('activeTab', activeTab.value);
  const form = useForm({
    _method: 'PUT',
    id: editingItem.value.id,
    nickname: editingItem.value.nickname,
    content: editingItem.value.content,
  })

  form.post(route('comment.update'), {
    onSuccess: () => {
      console.log('資料已更新');
      Inertia.reload({ only: ['comments'] });
      editingItem.value = null;
    }
  })
};

</script>

<style scoped>
.btn {
  padding: 0.5rem 1rem;
  background-color: #38a169;
  color: white;
  border-radius: 0.25rem;
  transition: background-color 0.3s;
}
.btn:hover {
  background-color: #2f855a;
}
</style>
