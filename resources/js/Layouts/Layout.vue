<template>
    <div>
        <!-- <header class="bg-indigo-500 text-white"> -->
        <header>
            <!-- <nav class="flex items-center justifu-between p-4 max-w-screen-lg"> -->
            <nav>
                <div class="space-x-6">
                    <Link :href="route('home')" class="nav-link" :class="{ 'bg-green-700': $page.component === 'Home' }">Home</Link>
                    <Link :href="route('exhibition')" class="nav-link" :class="{ 'bg-green-700': $page.component === 'Exhibition' }">展區介紹</Link>
                    <Link :href="route('course')" class="nav-link" :class="{ 'bg-green-700': $page.component === 'Course' }">四年之夏</Link>
                    <Link :href="route('student-card')" class="nav-link" :class="{ 'bg-green-700': $page.component === 'StudentCard' }">畢業生小卡</Link>
                    <Link :href="route('comment-wall')" class="nav-link" :class="{ 'bg-green-700': $page.component === 'CommentWall' }">共通留言板</Link>
                </div>
                <div v-if="$page.props.auth.user" class="space-x-6 flex">
                    <img class="avatar" :src="$page.props.auth.user.avatar ? ('storage/' + $page.props.auth.user.avatar) : ('storage/avatars/default.png')" alt="User Avatar">
                    <Link :href="route('dashboard')" class="nav-link" :class="{ 'bg-green-700': $page.component === 'Dashboard' }">Dashboard</Link>
                    <Link :href="route('logout')" method="post" as="button" type="button" class="nav-link">Logout</Link>
                </div>
                <div v-else class="space-x-6">
                    <Link :href="route('login')" class="nav-link" :class="{ 'bg-green-700': $page.component === 'Auth/Login' }">Login</Link>
                    <Link :href="route('register')" class="nav-link" :class="{ 'bg-green-700': $page.component === 'Auth/Register' }">Register</Link>
                </div>
            </nav>
        </header>
        <main class="p-0">
            <slot />
        </main>
    </div>
</template>