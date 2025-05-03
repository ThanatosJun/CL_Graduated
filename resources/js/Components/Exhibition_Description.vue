<template>
  <div>
    <div
      :class="['grid grid-cols-1 sm:grid-cols-2 gap-6 p-8 items-center', bgColor]"
    >
    <div :class="textOrderClass" class="text-center px-4 sm:px-6 md:px-8">
      <!-- 主標題 -->
      <h2
        @click="isOpen = !isOpen"
        class="cursor-pointer text-4xl sm:text-5xl md:text-6xl lg:text-7xl font-extrabold text-[#000000] mb-4
          transition-all duration-300 ease-in-out transform
          hover: hover:scale-[1.03]
          hover:[text-shadow:0_0_12px_#22c55e]
          flex items-center justify-center gap-2"
      >
        {{ title }}
        <span class="text-2xl sm:text-3xl md:text-4xl lg:text-5xl transition-transform">📘</span>
      </h2>


      <!-- 分隔線 -->
      <hr/>

      <!-- 標語 -->
      <p class="text-xl sm:text-2xl md:text-3xl lg:text-4xl text-[#099151] tracking-wide my-8">
        {{ slogon }}
      </p>

      <!-- 簽名 -->
      <p class="text-base sm:text-lg md:text-xl lg:text-2xl text-[#099151]">
        By {{ signature }}
      </p>
    </div>

      <!-- Image Section -->
      <div :class="imageOrderClass" class="flex justify-center items-center">
        <img
          :src="image"
          alt="section image"
          class="w-full max-w-xl h-auto object-contain rounded-xl shadow-2xl transition duration-700 ease-in-out hover:scale-102 hover:shadow-[#f7a900]"
        />
      </div>
    </div>

    
    <!-- Popup Content -->
    <transition name="fade">
      <div v-if="isOpen" class="popup-overlay" @click="isOpen = false">
        <div class="popup-content overflow-auto max-h-[80vh] p-6 w-full sm:w-[600px] bg-white rounded-xl shadow-lg">
          <button
            class="close-btn text-2xl absolute top-4 right-4 text-gray-600 hover:text-red-500"
            @click="isOpen = false"
            >
            ✖
          </button>
          <div class="flex text-center justify-center items-center">
            <h3 class="popup-title text-4xl font-bold text-gray-900">{{ title }}</h3>
          </div>
          <div class="popup-body mt-4">
            <p class="text-xl sm:text-2xl text-slate-800 leading-relaxed tracking-wide text-justify mb-4" v-html="content"></p>
            <small class="text-lg text-green-700">By {{ signature }}</small>
          </div>
        </div>
      </div>
    </transition>
  </div>
</template>

<script setup>
import { computed, ref } from 'vue';

const isOpen = ref(false);

const props = defineProps({
  title: String,
  content: String,
  slogon: String,
  signature: String,
  image: String,
  bgColor: {
    type: String,
    default: '',
  },
  reverseOnDesktop: {
    type: Boolean,
    default: false,
  },
});

// 根據是否要在大螢幕反轉來設定 order class
const textOrderClass = computed(() =>
  props.reverseOnDesktop ? 'order-1 sm:order-2' : 'order-1 sm:order-1'
);
const imageOrderClass = computed(() =>
  props.reverseOnDesktop ? 'order-2 sm:order-1' : 'order-2 sm:order-2'
);
</script>

<style scoped>
/* Popup Overlay */
.popup-overlay {
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background: rgba(0, 0, 0, 0.8);
  display: flex;
  justify-content: center;
  align-items: center;
  z-index: 999;
}

/* Popup Content */
.popup-content {
  background: #edeeb6ce;
  border-radius: 8px;
  box-shadow: 0 4px 10px rgba(0, 0, 0, 0.4);
  transform: translateY(30px);
  transition: transform 0.3s ease-in-out;
}

.popup-title {
  font-size: 2rem;
  font-weight: bold;
  color: #333;
  align-items: center;
}

.close-btn {
  font-size: 1.5rem;
  background: none;
  border: none;
  cursor: pointer;
  color: #333;
}

.popup-body {
  margin-top: 15px;
  color: #555;
}

/* Fade Transition */
.fade-enter-active,
.fade-leave-active {
  transition: opacity 0.3s ease, transform 0.3s ease-in-out;
}

.fade-enter-from,
.fade-leave-to {
  opacity: 0;
  transform: translateY(-30px);
}

/* Hide Scrollbar */
.popup-content::-webkit-scrollbar {
  width: 0;
  height: 0;
}

.popup-content {
  -ms-overflow-style: none;
  scrollbar-width: none;
}
</style>