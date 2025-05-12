<template>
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
      <h2 class="text-xl font-semibold mb-2">使用者列表</h2>

      <table class="table-auto w-full text-center border-collapse">
        <thead>
          <tr class="bg-gray-100">
            <th class="px-4 py-2 border">ID</th>
            <th class="px-4 py-2 border">姓名</th>
            <th class="px-4 py-2 border">Email</th>
            <th class="px-4 py-2 border">操作</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="user in users" :key="user.id">
            <td class="px-4 py-2 border">{{ user.id }}</td>

            <td class="px-4 py-2 border">
              <template v-if="editingItem && editingItem.id === user.id">
                <input v-model="editingItem.name" type="text" class="px-2 py-1 border rounded" />
              </template>
              <template v-else>
                {{ user.name }}
              </template>
            </td>

            <td class="px-4 py-2 border">
              <template v-if="editingItem && editingItem.id === user.id">
                <input v-model="editingItem.email" type="email" class="px-2 py-1 border rounded" />
              </template>
              <template v-else>
                {{ user.email }}
              </template>
            </td>

            <td class="px-4 py-2 border grid grid-cols-2">
              <button @click="editUser(user)" class="px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-700 transition-colors duration-300">
                編輯
              </button>

              <button v-if="editingItem && editingItem.id === user.id" @click="saveEdit(user)" class="px-4 py-2 bg-green-500 text-white rounded hover:bg-green-700 ml-2 transition-colors duration-300">
                保存
              </button>
              <button v-if="editingItem && editingItem.id === user.id" @click="cancelEdit" class="px-4 py-2 bg-gray-500 text-white rounded hover:bg-gray-700 ml-2 transition-colors duration-300">
                取消
              </button>

              <form @submit.prevent="deleteUser(user.id)" class="inline-block">
                <button type="submit" class="px-4 py-2 bg-red-500 text-white rounded hover:bg-red-700 ml-2 transition-colors duration-300">
                  刪除
                </button>
              </form>
            </td>
          </tr>
        </tbody>
      </table>
    </div>

    <!-- StudentCard Tab -->
    <div v-else-if="activeTab === 'studentCards'">
      <h2 class="text-xl font-semibold mb-2">畢業生小卡列表</h2>

      <table class="table-auto w-full text-center border-collapse">
        <thead>
          <tr class="bg-gray-100">
            <th class="px-4 py-2 border">ID</th>
            <th class="px-4 py-2 border">姓名</th>
            <th class="px-4 py-2 border">標語</th>
            <th class="px-4 py-2 border">操作</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="card in studentCards" :key="card.id">
            <td class="px-4 py-2 border">{{ card.id }}</td>
            <td class="px-4 py-2 border">
              <input
                v-if="editingItem && editingItem.id === card.id && editingItem.type === 'card'"
                v-model="editingItem.name"
                class="border rounded px-2"
              />
              <span v-else>{{ card.name }}</span>
            </td>
            <td class="px-4 py-2 border">
              <input
                v-if="editingItem && editingItem.id === card.id && editingItem.type === 'card'"
                v-model="editingItem.slogan"
                class="border rounded px-2"
              />
              <span v-else>{{ card.slogan }}</span>
            </td>
            <td class="px-4 py-2 border grid grid-cols-3">
              <button @click="editCard(card)" class="px-2 py-1 bg-blue-500 text-white rounded hover:bg-blue-700">
                編輯
              </button>
              <button
                v-if="editingItem && editingItem.id === card.id && editingItem.type === 'card'"
                @click="saveCard"
                class="px-2 py-1 bg-green-500 text-white rounded hover:bg-green-700"
              >
                保存
              </button>
              <button
                v-if="editingItem && editingItem.id === card.id && editingItem.type === 'card'"
                @click="cancelEdit"
                class="px-2 py-1 bg-gray-500 text-white rounded hover:bg-gray-700"
              >
                取消
              </button>
              <form @submit.prevent="deleteStudentCard(card.id)" class="inline-block">
                <button
                  type="submit"
                  class="px-2 py-1 bg-red-500 text-white rounded hover:bg-red-700"
                >
                  刪除
                </button>
              </form>
            </td>
          </tr>
        </tbody>
      </table>
    </div>

    <!-- Comment Tab -->
    <div v-else>
      <h2 class="text-xl font-semibold mb-2">留言列表</h2>

      <table class="table-auto w-full text-center border-collapse">
        <thead>
          <tr class="bg-gray-100">
            <th class="px-4 py-2 border">ID</th>
            <th class="px-4 py-2 border">暱稱</th>
            <th class="px-4 py-2 border">留言內容</th>
            <th class="px-4 py-2 border">操作</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="comment in comments" :key="comment.id">
            <td class="px-4 py-2 border">{{ comment.id }}</td>
            <td class="px-4 py-2 border">
              <input
                v-if="editingItem && editingItem.id === comment.id && editingItem.type === 'comment'"
                v-model="editingItem.nickname"
                class="border rounded px-2"
              />
              <span v-else>{{ comment.nickname }}</span>
            </td>
            <td class="px-4 py-2 border">
              <input
                v-if="editingItem && editingItem.id === comment.id && editingItem.type === 'comment'"
                v-model="editingItem.content"
                class="border rounded px-2"
              />
              <span v-else>{{ comment.content }}</span>
            </td>
            <td class="px-4 py-2 border grid grid-cols-3">
              <button @click="editComment(comment)" class="px-2 py-1 bg-blue-500 text-white rounded hover:bg-blue-700">
                編輯
              </button>
              <button
                v-if="editingItem && editingItem.id === comment.id && editingItem.type === 'comment'"
                @click="saveComment"
                class="px-2 py-1 bg-green-500 text-white rounded hover:bg-green-700"
              >
                保存
              </button>
              <button
                v-if="editingItem && editingItem.id === comment.id && editingItem.type === 'comment'"
                @click="cancelEdit"
                class="px-2 py-1 bg-gray-500 text-white rounded hover:bg-gray-700"
              >
                取消
              </button>
              <form @submit.prevent="deleteComment(comment.id)" class="inline-block">
                <button
                  type="submit"
                  class="px-2 py-1 bg-red-500 text-white rounded hover:bg-red-700"
                >
                  刪除
                </button>
              </form>
            </td>
          </tr>
        </tbody>
      </table>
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
  editingItem.value = { ...user };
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

const saveEdit = (user) => {
  localStorage.setItem('activeTab', activeTab.value);
  const form = useForm({
    _method: 'PUT',
    id: user.id,
    name: editingItem.value.name,
    email: editingItem.value.email,
  });

  form.post(route('user.update'), {
    onSuccess: () => {
      console.log('資料已更新');
      Inertia.reload({ only: ['users'] });
      editingItem.value = null;
    },
    onError: () => {
      console.error('修改失敗');
    }
  });
};

function saveCard() {
  localStorage.setItem('activeTab', activeTab.value);
  const form = useForm({
    _method: 'PUT',
    id: editingItem.value.id,
    name: editingItem.value.name,
    slogan: editingItem.value.slogan,
  })

  form.post(route('student-card.update'), {
    onSuccess: () => {
      console.log('資料已更新');
      Inertia.reload({ only: ['users'] });
      editingItem.value = null;
    }
  })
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
      Inertia.reload({ only: ['users'] });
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
