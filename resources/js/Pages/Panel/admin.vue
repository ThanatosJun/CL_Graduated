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
        :class="{ 'bg-green-700': activeTab === 'courses' }"
        @click="activeTab = 'courses'"
      >Course</button>
      <button
        class="btn"
        :class="{ 'bg-green-700': activeTab === 'articles' }"
        @click="activeTab = 'articles'"
      >Article</button>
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
        <Link :href="route('ad.user')" class="nav-link btn">+新增使用者</Link>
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

    <!-- Course Tab -->
    <div v-else-if="activeTab === 'courses'">
      <div class="mb-2">
        <Link :href="route('course.create')" class="nav-link btn">+新增課程</Link>
      </div> 
      <TableList
        title="留言列表"
        :headers="[
          { key: 'id', label: 'ID' },
          { key: 'course', label: '科目' },
          { key: 'professor', label: '教授' },
          { key: 'grade', label: '年級' },
          { key: 'slogan', label: '標語' },
          { key: 'content', label: '內容'},
        ]"
        :items="courses"
        :editingItem="editingItem?.type === 'course' ? editingItem : null"
        @edit="editCourse"
        @save="saveCourse"
        @cancel="cancelEdit"
        @delete="deleteCourse"
      />
    </div>

    <!-- Article Tab -->
    <div v-else-if="activeTab === 'articles'">
      <div class="mb-2">
        <Link :href="route('article.create')" class="nav-link btn">+新增文章</Link>
      </div> 
      <TableList
        title="留言列表"
        :headers="[
          { key: 'id', label: 'ID' },
          { key: 'title', label: '標題' },
          { key: 'writer', label: '作者'},
          { key: 'category', label: '分類' },
          { key: 'content', label: '內容' },
        ]"
        :items="articles"
        :editingItem="editingItem?.type === 'article' ? editingItem : null"
        @edit="editArticle"
        @save="saveArticle"
        @cancel="cancelEdit"
        @delete="deleteArticle"
      />
    </div>

    <!-- StudentCard Tab -->
    <div v-else-if="activeTab === 'studentCards'">
      <div class="mb-2">
        <Link :href="route('ad.student-card')" class="nav-link btn">+新增學生小卡</Link>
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
        <Link :href="route('comment-wall.create')" class="nav-link btn">+跳轉到公共留言板</Link>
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
        :editingItem="editingItem?.type === 'comment' ? editingItem : null"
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

const {users, courses, articles, studentCards, comments} = usePage().props

const activeTab = ref(localStorage.getItem('activeTab') || 'users');

// Control
import { Inertia } from '@inertiajs/inertia';
import { useForm } from "@inertiajs/vue3";
import TableList from '@/Components/TableList.vue';;

// Delete
const deleteUser = (user_id) => {
    localStorage.setItem('activeTab', activeTab.value);
    const form = useForm({
        _method: 'DELETE',
    });

    form.post(route('user.delete', user_id), {
        onSuccess: () => {
        alert(`使用者 ${user_id} 已被刪除`);
        Inertia.reload({ only: ['users'] });
        },
        onError: () => {
        console.error('刪除失敗');
        }
    });
};

const deleteCourse = (course_id) => {
    localStorage.setItem('activeTab', activeTab.value);
    const form = useForm({
        _method: 'DELETE',
    });

    form.post(route('course.delete', course_id), {
        onSuccess: () => {
        alert(`課程 ${course_id} 已被刪除`);
        Inertia.reload({ only: ['courses'] });
        },
        onError: () => {
        console.error('刪除失敗');
        }
    });
};

const deleteArticle = (article_id) => {
    localStorage.setItem('activeTab', activeTab.value);
    const form = useForm({
        _method: 'DELETE',
    });

    form.post(route('article.delete', article_id), {
        onSuccess: () => {
        alert(`文章 ${article_id} 已被刪除`);
        Inertia.reload({ only: ['articles'] });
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
        alert(`學生卡牌 ${card_id} 已被刪除`);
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
        alert(`留言 ${comment_id} 已被刪除`);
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

const editCourse = (course) => {
  editingItem.value = { ...course, type: 'course'};
};

const editArticle = (article) => {
  editingItem.value = { ...article, type: 'article'};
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
      alert(item.id + "使用者資料已更新");
      Inertia.reload({ only: ['users'] });
      editingItem.value = null;
    },
    onError: (errors) => {
      console.error('修改失敗', errors);
    }
  });
};

function saveCourse(item) {
  localStorage.setItem('activeTab', activeTab.value);

  const form = useForm({
    _method: 'PUT',
    id: item.id,
    course: editingItem.value.course,
    credit: editingItem.value.credit,
    professor: editingItem.value.professor,
    grade: editingItem.value.grade,
    slogan: editingItem.value.slogan,
    content: editingItem.value.content,
  });

  form.post(route('course.update'), {
    onSuccess: () => {
      alert(item.id + "課程資料已更新");
      Inertia.reload({ only: ['courses'] });
      editingItem.value = null;
    }
  });
}

function saveArticle(item) {
  localStorage.setItem('activeTab', activeTab.value);

  const form = useForm({
    _method: 'PUT',
    id: item.id,
    title: editingItem.value.title,
    writer: editingItem.value.writer,
    category: editingItem.value.category,
    content: editingItem.value.content,
  });

  form.post(route('article.update'), {
    onSuccess: () => {
      alert(item.id + "文章資料已更新");
      Inertia.reload({ only: ['articles'] });
      editingItem.value = null;
    }
  });
}


const saveCard = (item) => {
  localStorage.setItem('activeTab', activeTab.value);
  const formData = new FormData();
  formData.append('_method', 'PUT');
  formData.append('id', item.id);
  formData.append('personality_type_id', editingItem.value.personality_type_id);
  formData.append('name', editingItem.value.name);
  formData.append('slogan', editingItem.value.slogan);
  if (item.imageFile instanceof File) {
    formData.append('picture', item.imageFile);
  }

  Inertia.post(route('student-card.update'), formData, {
    forceFormData: true,
    onSuccess: () => {
      alert(item.id + "學生小卡資料已更新");
      Inertia.reload({ only: ['studentCards'] });
      editingItem.value = null;
    },
    onError: (errors) => {
      console.error('修改失敗', errors);
    }
  });
};

function saveComment(item) {
  localStorage.setItem('activeTab', activeTab.value);
  const form = useForm({
    _method: 'PUT',
    id: item.id,
    nickname: editingItem.value.nickname,
    content: editingItem.value.content,
  })

  form.post(route('comment.update'), {
    onSuccess: () => {
      console.log('資料已更新');
      alert(item.id + "留言資料已更新");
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
