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


      setInterval(() => {
        scrollAmount += 1;


        if (scrollAmount >= gallery.scrollWidth - gallery.clientWidth) {

          scrollAmount = 0;

          const firstImage = gallery.firstElementChild;
          gallery.appendChild(firstImage);
        }

        gallery.scrollTo({
          left: scrollAmount,
          behavior: 'smooth', 
        });
      }, 30);
    },
  },
};
</script>

<style scoped>
.gallery-wrapper {
  overflow: hidden;
}

#gallery {
  display: flex;
  overflow-x: auto;
  padding: 10px 0;
}

#gallery::-webkit-scrollbar {
  display: none;
}

#gallery img {
  transition: transform 0.5s ease;
}
</style>
