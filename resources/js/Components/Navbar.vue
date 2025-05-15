<!-- resources/js/Components/Navbar.vue -->
<template>
  <header class="sticky top-0 z-50 text-white shadow-md">
    <nav class="flex items-center justify-between p-4 w-full relative">
      <div class="flex items-center flex-shrink-0 mr-2">
        
        <Link @click="closeMenu" :href="route('home')" class="nav-link flex text-xl font-bold whitespace-nowrap" :class="{ 'bg-green-700': $page.component === 'Home' }">
          <img src="@/assets/logo.png" alt="Logo" class="h-8 w-8 mx-1 bg-slate-200 p-1 rounded" />
          <p class="mx-1">文字森林</p>
        </Link>
      </div>
      
      <!-- 漢堡按鈕：小螢幕顯示，现在位置固定在右侧 -->
      <button @click="isOpen = !isOpen" class="lg:hidden focus:outline-none">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
            d="M4 6h16M4 12h16M4 18h16" />
        </svg>
      </button>
      
      <!-- 菜单内容，在小屏幕上以绝对定位的下拉菜单形式显示 -->
      <div
        :class="{'block': isOpen, 'hidden': !isOpen}"
        class="absolute lg:relative top-14 left-0 right-0 bg-green-800/80 lg:bg-transparent lg:flex lg:items-center lg:justify-between lg:space-x-6 lg:top-0 lg:mt-0 w-full z-50 p-4 lg:p-0 shadow-md lg:shadow-none"
      >
        <!-- 導覽連結 -->
        <div class="flex flex-col lg:flex-row lg:items-center space-y-2 lg:space-y-0 lg:space-x-6">
          <Link @click="closeMenu" :href="route('exhibition')" class="nav-link" :class="{ 'bg-green-700': $page.component === 'Exhibition' }">展區介紹</Link>
          <Link @click="closeMenu" :href="route('course')" class="nav-link" :class="{ 'bg-green-700': $page.component === 'Course' }">四年之夏</Link>
          <Link @click="closeMenu" :href="route('article')" class="nav-link" :class="{ 'bg-green-700': $page.component === 'Article' }">文章總覽</Link>
          <Link @click="closeMenu" :href="route('student-card')" class="nav-link" :class="{ 'bg-green-700': $page.component === 'StudentCard' }">畢業生小卡</Link>
          <Link @click="closeMenu" :href="route('comment-wall')" class="nav-link" :class="{ 'bg-green-700': $page.component === 'CommentWall' }">共通留言板</Link>
        </div>

        <!-- 使用者資訊 -->
        <div class="flex flex-col lg:flex-row lg:items-center lg:space-x-4 mt-4 lg:mt-0">
          <template v-if="$page.props.auth.user">
            <Link @click="closeMenu" :href="route('dashboard')" class="nav-link" :class="{ 'bg-green-700': $page.component === 'Dashboard' }">
              <img class="w-8 h-8 rounded-full mx-auto lg:mx-0" :src="$page.props.auth.user.avatar ? ('/storage/' + $page.props.auth.user.avatar) : '/storage/avatars/default.png'" alt="User Avatar">
            </Link>
            <Link @click="closeMenu" :href="route('logout')" method="post" as="button" class="nav-link">Logout</Link>
          </template>
          <template v-else>
            <Link @click="closeMenu" :href="route('login')" class="nav-link" :class="{ 'bg-green-700': $page.component === 'Auth/Login' }">Login</Link>
            <Link @click="closeMenu" :href="route('register')" class="nav-link" :class="{ 'bg-green-700': $page.component === 'Auth/Register' }">Register</Link>
          </template>
        </div>
      </div>
    </nav>
  </header>
</template>

<script setup>
import { ref } from 'vue'
const isOpen = ref(false)

const closeMenu = () => {
  if (window.innerWidth < 1024) {
    isOpen.value = false
  }
}
</script>

<style scoped>
.nav-link {
  padding: 0.5rem 1rem;
  border-radius: 0.5rem;
  transition: background 0.3s;
}
.nav-link:hover {
  background-color: #2e7d32;
}
</style>