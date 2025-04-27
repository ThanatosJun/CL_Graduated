<template>
    <Head title=" | Home" />
    <div class="flex-col">
        <!-- <div class="w-full flex justify-center items-center">
            <img src="@/assets/open03.gif" alt="" class="w-full">
        </div> -->
        <!-- 影片展示 -->
        <div class="relative">
            <video
                src="@/assets/open02.mov"
                autoplay
                loop
                muted
                playsinline
                class="w-full h-screen object-cover" />
            <div class="absolute inset-0 flex justify-center items-center">
                <div class="bg-[#19833444] bg-opacity-30 p-8 rounded-lg backdrop-blur-md text-center">
                    <h1 class="text-7xl font-bold font-boku text-white mb-4">文字森林</h1>
                    <!-- 這邊到時候要放置一篇詩文或短句 -->
                    <span class="text-lg text-white">陽光燦爛，綠樹如蔭</span>
                </div>
            </div>
        </div>
        <div>OKOK</div>
    </div>
</template>

<script>
</script>

<style scoped>

</style>
