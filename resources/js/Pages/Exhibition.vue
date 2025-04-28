<template>
    <Head title=" | 展覽介紹" />
    <div>
        <!-- 展區介紹簡介 -->
        <!-- <div class="gap-6 p-8 items-center">
            <div class="text-center">
                <h2 class="text-5xl font-bold mb-4 text-green-800">前言</h2>
                <hr>
                <p class="text-2xl text-slate-700 p-5 leading-relaxed tracking-wide text-justify">
                    探訪者，歡迎來到文字森林！此處是一座限時開啟的密林，在交錯的時空當中，充斥著種種挑戰以及故事。探索的過程雖然凶險萬分，但據說只要能夠親自攜帶一片寫著心願的葉子前往森林中心，並掛在綻放著紅花的大樹上，該心願便會實現，可如今只有一隊人馬成功。如果您確信要挑戰，請前往路口處領取心願葉。<br>
                    願文與您同行，探訪者。<br>
                    By 探訪者公會
                </p>            
            </div>
        </div>

        <div class="flex items-center justify-center">
            <img src="@/assets/open02.gif" alt="a image for forest walking road" class="w-full">
        </div> -->

        <div class="relative">
            <img src="@/assets/open02.gif" alt="a image for forest walking road" class="w-full h-screen object-cover" />
            
            <div class="absolute inset-0 flex justify-center items-center">
                <div
                @click="toggleBlur"
                :class="{
                    'backdrop-blur-md': isBlurred,
                    'bg-green-900/40': true,
                    'p-6 sm:p-10 md:p-16 lg:p-20 xl:p-24 rounded-xl text-center shadow-2xl transition-all duration-700 ease-in-out cursor-pointer hover:bg-green-800/50 max-w-[90%] sm:max-w-2xl md:max-w-3xl lg:max-w-4xl': true
                }"
                >
                <h2 class="text-3xl sm:text-4xl md:text-5xl font-bold mb-4 text-green-100 drop-shadow-lg">前言</h2>
                <hr class="border-green-300 mb-6">

                <p class="text-base sm:text-lg md:text-xl lg:text-2xl text-green-100 p-4 sm:p-5 leading-relaxed tracking-wide text-justify drop-shadow">
                    探訪者，歡迎來到文字森林！此處是一座限時開啟的密林，在交錯的時空當中，充斥著種種挑戰以及故事。
                    探索的過程雖然凶險萬分，但據說只要能夠親自攜帶一片寫著心願的葉子前往森林中心，並掛在綻放著紅花的大樹上，該心願便會實現，
                    可如今只有一隊人馬成功。<br><br>
                    如果您確信要挑戰，請前往路口處領取心願葉。<br>
                </p>

                <small class="block mt-4 text-sm sm:text-base md:text-lg text-green-100">
                    願文與您同行，探訪者。<br>
                    By 探訪者公會
                </small>
                </div>
            </div>
        </div>



        <!-- 流水之屏 -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 p-8 items-center">
            <div class="text-center">
                <h2 class="text-5xl font-bold mb-4 text-green-800">流水之屏</h2>
                <hr>
                <p class="text-2xl text-slate-700 p-5 leading-relaxed tracking-wide text-justify">
                    穿過重重森林，在光明的前方有著一塊寬廣的空地，和一棵寄有許多人期望的許願之樹。許願樹的根部汲取中文系學生四年所學以及每個人對於過去、現在、未來的話。樹在這四年間不斷茁壯，而新生的枝枒就像是每位畢業生所選擇的道路，彼此交集卻又各異。
                </p>            
            </div>
            <div class="justify-center">
                <img src="../assets/images/exhibitionArea.png" alt="" class="w-full max-w-4xl object-contain">
            </div>
        </div>

        <!-- 甲金之地 -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 p-8 items-center">
            <div class="text-center">
                <h2 class="text-5xl font-bold mb-4 text-green-800">甲金之地</h2>
                <hr>
                <p class="text-2xl text-slate-700 p-5 leading-relaxed tracking-wide text-justify">
                    穿過重重森林，在光明的前方有著一塊寬廣的空地，和一棵寄有許多人期望的許願之樹。許願樹的根部汲取中文系學生四年所學以及每個人對於過去、現在、未來的話。樹在這四年間不斷茁壯，而新生的枝枒就像是每位畢業生所選擇的道路，彼此交集卻又各異。
                </p>            
            </div>
            <div class="justify-center">
                <img src="../assets/images/exhibitionArea.png" alt="" class="w-full max-w-4xl object-contain">
            </div>
        </div>
        <!-- 思想之巔 -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 p-8 items-center">
            <div class="text-center">
                <h2 class="text-5xl font-bold mb-4 text-green-800">思想之巔</h2>
                <hr>
                <p class="text-2xl text-slate-700 p-5 leading-relaxed tracking-wide text-justify">
                    穿過重重森林，在光明的前方有著一塊寬廣的空地，和一棵寄有許多人期望的許願之樹。許願樹的根部汲取中文系學生四年所學以及每個人對於過去、現在、未來的話。樹在這四年間不斷茁壯，而新生的枝枒就像是每位畢業生所選擇的道路，彼此交集卻又各異。
                </p>            
            </div>
            <div class="justify-center">
                <img src="../assets/images/exhibitionArea.png" alt="" class="w-full max-w-4xl object-contain">
            </div>
        </div>

        <!-- 文豪之室 -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 p-8 items-center">
            <div class="text-center">
                <h2 class="text-5xl font-bold mb-4 text-green-800">文豪之室</h2>
                <hr>
                <p class="text-2xl text-slate-700 p-5 leading-relaxed tracking-wide text-justify">
                    穿過重重森林，在光明的前方有著一塊寬廣的空地，和一棵寄有許多人期望的許願之樹。許願樹的根部汲取中文系學生四年所學以及每個人對於過去、現在、未來的話。樹在這四年間不斷茁壯，而新生的枝枒就像是每位畢業生所選擇的道路，彼此交集卻又各異。
                </p>            
            </div>
            <div class="justify-center">
                <img src="../assets/images/exhibitionArea.png" alt="" class="w-full max-w-4xl object-contain">
            </div>
        </div>
    </div>
</template>

<script>
export default {
    data() {
        return {
        isBlurred: true,
        };
    },
    methods: {
        toggleBlur() {
        this.isBlurred = !this.isBlurred;
        },
    },
};
</script>

<style scoped>

</style>