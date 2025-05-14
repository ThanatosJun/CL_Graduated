<template>
    <Head title=" | Home" />
    <div class="flex-col">
        <!-- 影片展示 -->
        <div class="relative">
            <video
                :src="'videos/open02.mov'"
                autoplay
                loop
                muted
                playsinline
                class="w-full h-screen object-cover" />
            <div class="absolute inset-0 flex justify-center items-center">
                <div
                @click="toggleBlur"
                :class="[
                    isBlurred ? 'bg-green-700/40' : 'bg-amber-100/10',
                    'p-6 sm:p-10 md:p-16 lg:p-20 xl:p-24',
                    'rounded-xl text-center shadow-2xl',
                    'transition-all duration-700 ease-in-out',
                    'cursor-pointer hover:bg-green-800/80',
                    'max-w-[90%] sm:max-w-2xl md:max-w-3xl lg:max-w-4xl',
                    { 'backdrop-blur-lg': isBlurred }
                ]"
                >
                    <h1 class="text-8xl sm:text-9xl font-semibold text-[#FFFFF0] mb-8 drop-shadow-[0_0_15px_rgba(189,243,127,0.8)]">
                        文字森林
                    </h1>

                    <!-- 副標語 -->
                    <p class="text-3xl sm:text-4xl font-semibold text-[#FDF6EC] my-4 italic drop-shadow-[0_0_10px_rgba(255,255,255,0.4)]">
                        陽光燦爛，綠樹如蔭
                    </p>

                    <!-- 展覽資訊 -->
                    <h3 class="text-lg sm:text-xl md:text-2xl font-semibold text-[#BCE7B2] mt-6 tracking-wide drop-shadow-[0_0_8px_rgba(195,243,210,0.8)]">
                        國立中央大學｜中國文學系｜114級畢業成果展
                    </h3>
                </div>
            </div>
        </div>
        
        <!-- 展區介紹簡介 -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 p-8 items-center text-center">
            <div class="sm:col-span-2">
                <h2 class="text-5xl font-bold mb-4 text-green-800">展覽時間表</h2>
                <hr>
            </div>
            <div class="justify-center">
                <img :src="'images/home/area.png'" alt="" class="w-full max-w-4xl object-contain rounded-xl shadow-2xl transition duration-700 py-6">
                <!-- 展區導覽 列出四個展區 -->
                <div class="sm:col-span-2 text-center py-6 px-8">
                    <!-- <h2 class="text-3xl font-bold text-center text-amber-100 mb-10 tracking-wide">展區導覽</h2> -->
                    <div class="flex flex-wrap gap-8 w-full">
                        <Link :href="route('exhibition') + '#waterScreen'" class="w-full sm:flex-1 bg-yellow-100 p-6 rounded-lg shadow-lg transition-all duration-300 ease-in-out hover:bg-green-300 hover:scale-105 cursor-pointer">
                            <h3 class="text-xl font-semibold text-center">流水之屏</h3>
                        </Link>
                        <Link :href="route('exhibition') + '#goldGround'" class="w-full sm:flex-1 bg-yellow-100 p-6 rounded-lg shadow-lg transition-all duration-300 ease-in-out hover:bg-green-300 hover:scale-105 cursor-pointer">
                            <h3 class="text-xl font-semibold text-center">甲金之地</h3>
                        </Link>
                        <Link :href="route('exhibition') + '#ideaTop'" class="w-full sm:flex-1 bg-yellow-100 p-6 rounded-lg shadow-lg transition-all duration-300 ease-in-out hover:bg-green-300 hover:scale-105 cursor-pointer">
                            <h3 class="text-xl font-semibold text-center">思想之巔</h3>
                        </Link>
                        <Link :href="route('exhibition') + '#literaryMaster'" class="w-full sm:flex-1 bg-yellow-100 p-6 rounded-lg shadow-lg transition-all duration-300 ease-in-out hover:bg-green-300 hover:scale-105 cursor-pointer">
                            <h3 class="text-xl font-semibold text-center">文豪之室</h3>
                        </Link>
                    </div>
                </div>
            </div>
            <div class="max-w-5xl mx-auto my-6 text-center">
                <table class="min-w-full table-fixed border-separate border-spacing-2 text-[1.1em]">
                    <tbody>
                        <tr class="space-y-4 lg:space-y-0">
                            <th class="bg-green-200 p-2 text-green-800 text-2xl font-semibold rounded-lg">每天時間</th>
                            <td class="bg-green-50 py-6 text-green-900 rounded-lg">
                            10:00 ~ 17:00
                            </td>
                        </tr>
                        <tr class="space-y-4 lg:space-y-0">
                            <th class="bg-green-200 p-2 text-green-800 text-2xl font-semibold rounded-lg">展覽地點</th>
                            <td class="bg-green-50 py-6 text-green-900 rounded-lg text-center">
                            國立中央大學文學院二館2樓<br>崑曲博物館旁
                            </td>
                        </tr>
                        <tr class="space-y-4 lg:space-y-0">
                            <th class="bg-green-200 p-2 text-green-800 text-2xl font-semibold rounded-lg">展覽日期</th>
                            <td class="bg-green-50 py-6 text-green-900 rounded-lg text-center">
                            5/20 至 5/24<br/>（二 ~ 六）
                            </td>
                        </tr>
                        <tr class="space-y-4 lg:space-y-0">
                            <th class="bg-yellow-200 p-2 text-green-800 text-2xl font-semibold rounded-lg">114級畢業成果展開幕式</th>
                            <td class="bg-green-50 py-6 text-green-900 rounded-lg flex justify-center text-left">
                                <ul class="space-y-4">
                                    <li class><span class="text-green-600">12:00 - 12:05</span> - 來賓入座</li>
                                    <li><span class="text-green-600">12:05 - 12:15</span> - 古琴表演</li>
                                    <li><span class="text-green-600">12:15 - 12:30</span> - 師長致詞</li>
                                    <li><span class="text-green-600">12:30 - 12:35</span> - 戲曲前導</li>
                                    <li><span class="text-green-600">12:35 - 12:45</span> - 戲曲表演</li>
                                    <li><span class="text-green-600">12:45 - 12:50</span> - 正式開幕</li>
                                </ul>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        

        <!-- 網站總覽 -->
        <div class="grid grid-cols-1 gap-8 p-8 md:grid-cols-2">
            <!-- 展覽簡介 -->
            <div class="p-6 col-span-1 bg-white rounded-lg shadow-md text-center transition-transform transform hover:bg-green-200 hover:shadow-xl hover:scale-105">
                <h2 class="text-2xl font-bold mb-4 text-green-800">展覽介紹</h2>
                <p class="text-slate-700 leading-relaxed tracking-wide">無論過去，不問將來<br>在文字森林中許下心中所願</p>
            </div>

            <!-- 四年之夏 -->
            <div class="p-6 col-span-1 bg-white rounded-lg shadow-md text-center transition-transform transform hover:bg-green-200 hover:shadow-xl hover:scale-105">
                <h2 class="text-2xl font-bold mb-4 text-green-800">四年之夏</h2>
                <p class="text-slate-700 leading-relaxed tracking-wide">萌新入局從夏天開始<br>回顧中文系那些年的必修課程</p>
            </div>

            <!-- 畢業生小卡 -->
            <div class="p-6 col-span-1 bg-white rounded-lg shadow-md text-center transition-transform transform hover:bg-green-200 hover:shadow-xl hover:scale-105">
                <h2 class="text-2xl font-bold mb-4 text-green-800">畢業生小卡</h2>
                <p class="text-slate-700 leading-relaxed tracking-wide">114屆畢業同行者<br>無論是否一起走到最後，每一個身影都將存在</p>
            </div>

            <!-- 公共留言板 -->
            <div class="p-6 bg-white rounded-lg shadow-md text-center transition-transform transform hover:bg-green-200 hover:shadow-xl hover:scale-105">
                <h2 class="text-2xl font-bold mb-4 text-green-800">公共留言板</h2>
                <p class="text-slate-700 leading-relaxed tracking-wide">暱稱留言<br/>
                    任何紀念與期許，讓情感在此刻迸發<br>
                    歡迎每一位同學、貴賓，共享此時此刻<br/>
                </p>
            </div>
        </div>
    </div>
</template>

<script setup>
// 切換影片展示區文字背景模糊度
import { ref } from 'vue'

const isBlurred = ref(true)

const toggleBlur = () => {
  isBlurred.value = !isBlurred.value
}
</script>