<!-- AutoScrollGallery.vue -->
<template>
  <div class="gallery-wrapper">
    <div
      ref="gallery"
      class="flex overflow-x-auto no-scrollbar cursor-grab"
    >
      <img
        v-for="(image, index) in images"
        :key="index"
        :src="image"
        class="w-80 flex-shrink-0 object-cover rounded-lg mx-2"
        alt=""
      />
    </div>
  </div>
</template>

<script>
export default {
  props: {
    images: {
      type: Array,
      required: true,
    },
  },
  mounted() {
    this.startAutoScroll();
  },
  methods: {
    startAutoScroll() {
      const gallery = this.$refs.gallery;
      let scrollAmount = 0;

      // 每隔30ms自動滾動
      setInterval(() => {
        scrollAmount += 1; // 滾動的距離，根據圖片的寬度來調整

        // 當滾動到最右邊，將第一張圖片移到末尾，實現無縫循環
        if (scrollAmount >= gallery.scrollWidth - gallery.clientWidth) {
          // 重置滾動距離
          scrollAmount = 0;
          // 創建一個新圖片元素並移到結尾
          const firstImage = gallery.firstElementChild;
          gallery.appendChild(firstImage);
        }

        gallery.scrollTo({
          left: scrollAmount,
          behavior: 'smooth', // 平滑滾動
        });
      }, 30); // 每30ms 滾動一次
    },
  },
};
</script>

<style scoped>
.gallery-wrapper {
  overflow: hidden; /* 隱藏超出邊界的內容 */
}

#gallery {
  display: flex;
  overflow-x: auto;
  padding: 10px 0;
}

#gallery::-webkit-scrollbar {
  display: none; /* 隱藏滑動條 */
}

#gallery img {
  transition: transform 0.5s ease;
}
</style>
