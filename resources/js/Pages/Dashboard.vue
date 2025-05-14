<template>
  <div class="max-w-3xl mx-auto mt-10 px-6">
    <div v-if="$page.props.flash.greet" class="mb-4 p-4 bg-green-100 border border-green-300 text-green-800 rounded-lg">
      {{ $page.props.flash.greet }}
    </div>

    <div class="bg-white rounded-2xl shadow-md p-6 space-y-4">
      <h1 class="text-2xl font-bold text-gray-800">Welcome back, {{ $page.props.auth.user.name }} 👋</h1>

      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
          <p class="text-gray-500 text-sm">Name</p>
          <p class="text-lg font-medium text-gray-900">{{ $page.props.auth.user.name }}</p>
        </div>
        <div>
          <p class="text-gray-500 text-sm">Email</p>
          <p class="text-lg font-medium text-gray-900">{{ $page.props.auth.user.email }}</p>
        </div>
        <div>
          <p class="text-gray-500 text-sm">Role</p>
          <p class="text-lg font-medium text-gray-900">{{ $page.props.auth.user.role }}</p>
        </div>
        <div>
          <p class="text-gray-500 text-sm">Registered at</p>
          <p class="text-lg font-medium text-gray-900">
            {{ new Date($page.props.auth.user.created_at).toLocaleDateString() }}
          </p>
        </div>
      </div>

      <div v-if="$page.props.auth.user.role === 'admin'" class="pt-4">
        <a :href="route('panel')" class="inline-block bg-green-600 hover:bg-green-700 text-white text-sm font-semibold px-5 py-2 rounded-lg transition">
          進入後台管理系統
        </a>
      </div>
    </div>
  </div>
</template>