<!-- resources/js/Components/Navbar.vue -->
<template>
    <header class="bg-green-800 text-white shadow-md">
        <nav class="flex items-center justify-between p-4 w-full">
            <div class="space-x-4">
                <Link :href="route('home')" class="nav-link" :class="{ 'bg-green-700': $page.component === 'Home' }">Home</Link>
                <Link :href="route('exhibition')" class="nav-link" :class="{ 'bg-green-700': $page.component === 'Exhibition' }">展區介紹</Link>
                <Link :href="route('course')" class="nav-link" :class="{ 'bg-green-700': $page.component === 'Course' }">四年之夏</Link>
                <Link :href="route('student-card')" class="nav-link" :class="{ 'bg-green-700': $page.component === 'StudentCard' }">畢業生小卡</Link>
                <Link :href="route('comment-wall')" class="nav-link" :class="{ 'bg-green-700': $page.component === 'CommentWall' }">共通留言板</Link>
            </div>

            <!-- 使用者 -->
            <div class="flex flex-col sm:flex-row sm:items-center space-y-2 sm:space-y-0 sm:space-x-4 mt-4 sm:mt-0">
              <template v-if="$page.props.auth.user">
                <img class="w-8 h-8 rounded-full mx-auto sm:mx-0" :src="$page.props.auth.user.avatar ? ('/storage/' + $page.props.auth.user.avatar) : '/storage/avatars/default.png'" alt="User Avatar">
                <Link :href="route('dashboard')" class="nav-link" :class="{ 'bg-green-700': $page.component === 'Dashboard' }">Dashboard</Link>
                <Link :href="route('logout')" method="post" as="button" class="nav-link">Logout</Link>
              </template>
              <template v-else>
                <Link :href="route('login')" class="nav-link" :class="{ 'bg-green-700': $page.component === 'Auth/Login' }">Login</Link>
                <Link :href="route('register')" class="nav-link" :class="{ 'bg-green-700': $page.component === 'Auth/Register' }">Register</Link>
              </template>
            </div>
        </nav>
    </header>
</template>

<script setup>
import { ref } from 'vue'
const isOpen = ref(false)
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
