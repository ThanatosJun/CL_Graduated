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
                    'bg-[#1983341f] bg-opacity-60',
                    'p-6 sm:p-10 md:p-16 lg:p-20 xl:p-24',
                    'rounded-xl text-center shadow-2xl',
                    'transition-all duration-700 ease-in-out',
                    'cursor-pointer hover:bg-green-800/50',
                    'max-w-[90%] sm:max-w-2xl md:max-w-3xl lg:max-w-4xl',
                    { 'backdrop-blur-lg': isBlurred }
                ]"
                >
                    <h1 class="text-8xl sm:text-9xl font-bold font-boku text-[#bdf37f] mb-6 drop-shadow-lg">
                        文字森林
                    </h1>
                    <span class="text-4xl font-boku text-white italic">
                        陽光燦爛，綠樹如蔭
                    </span>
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
                <img :src="'images/exhibition/area.png'" alt="" class="w-full max-w-4xl object-contain rounded-xl shadow-2xl transition duration-700 py-6">
                <!-- 展區導覽 列出四個展區 -->
                <div class="sm:col-span-2 text-center py-6 px-8">
                    <!-- <h2 class="text-3xl font-bold text-center text-amber-100 mb-10 tracking-wide">展區導覽</h2> -->
                    <div class="flex flex-wrap gap-8 w-full">
                        <Link :href="route('exhibition') + '#'" class="w-full sm:flex-1 bg-yellow-100 p-6 rounded-lg shadow-lg transition-all duration-300 ease-in-out hover:bg-green-300 hover:scale-105 cursor-pointer">
                            <h3 class="text-xl font-semibold text-center">流水之屏</h3>
                        </Link>
                        <Link :href="route('exhibition') + '#'" class="w-full sm:flex-1 bg-yellow-100 p-6 rounded-lg shadow-lg transition-all duration-300 ease-in-out hover:bg-green-300 hover:scale-105 cursor-pointer">
                            <h3 class="text-xl font-semibold text-center">甲金之地</h3>
                        </Link>
                        <Link :href="route('exhibition') + '#'" class="w-full sm:flex-1 bg-yellow-100 p-6 rounded-lg shadow-lg transition-all duration-300 ease-in-out hover:bg-green-300 hover:scale-105 cursor-pointer">
                            <h3 class="text-xl font-semibold text-center">思想之巔</h3>
                        </Link>
                        <Link :href="route('exhibition') + '#'" class="w-full sm:flex-1 bg-yellow-100 p-6 rounded-lg shadow-lg transition-all duration-300 ease-in-out hover:bg-green-300 hover:scale-105 cursor-pointer">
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
                            <th class="bg-yellow-200 p-2 text-green-800 text-2xl font-semibold rounded-lg">開幕活動</th>
                            <td class="bg-green-50 py-6 text-green-900 rounded-lg flex justify-center text-left">
                                <ul class="space-y-4">
                                    <li class><span class="text-green-600">10:30</span> - 開場</li>
                                    <li><span class="text-green-600">10:35</span> - 古琴表演（梁文騫）</li>
                                    <li><span class="text-green-600">10:50</span> - 院長致詞</li>
                                    <li><span class="text-green-600">10:53</span> - 主任致詞</li>
                                    <li><span class="text-green-600">10:56</span> - 導師致詞</li>
                                    <li><span class="text-green-600">11:00</span> - 戲曲前導</li>
                                    <li><span class="text-green-600">11:05</span> - 戲曲表演（林祥麒）</li>
                                    <li><span class="text-green-600">11:20</span> - 開幕</li>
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
                <p class="text-slate-700 leading-relaxed tracking-wide">113屆的同行者<br>無論是否一起走到最後，每一個身影都將存在</p>
            </div>

            <!-- 公共留言板 -->
            <div class="p-6 bg-white rounded-lg shadow-md text-center transition-transform transform hover:bg-green-200 hover:shadow-xl hover:scale-105">
                <h2 class="text-2xl font-bold mb-4 text-green-800">公共留言板</h2>
                <p class="text-slate-700 leading-relaxed tracking-wide">暱稱留言<br/>
                    任何紀念與期許，讓情感在此刻迸發<br>
                    歡迎每一位同學、貴賓，共享此時此刻<br/>
                </p>
            </div>

            <!-- 登入選項 -->
            <div class="p-8 col-span-1 bg-white rounded-lg shadow-lg text-center md:col-span-2 transition-transform transform hover:bg-green-100 hover:shadow-2xl hover:scale-102 hover:shadow-green-300">
                <h2 class="text-3xl font-bold mb-6 text-green-800">開始探索</h2>
                <div class="flex flex-col gap-6">
                    <!-- 學生登入 -->
                    <Link :href="route('login')" class="primary-btn py-3 px-6 text-lg font-semibold rounded-md transition-all duration-300 ease-in-out hover:bg-green-600 hover:text-white hover:scale-105 border border-transparent hover:border-green-600 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-opacity-50">
                        學生登入
                    </Link>
                    <!-- 訪客註冊後登入 -->
                    <Link :href="route('register')" class="primary-btn py-3 px-6 text-lg font-semibold rounded-md transition-all duration-300 ease-in-out bg-yellow-500 hover:bg-yellow-600 hover:text-white hover:scale-105 border border-transparent hover:border-yellow-600 focus:outline-none focus:ring-2 focus:ring-yellow-500 focus:ring-opacity-50">
                        訪客註冊後登入
                    </Link>
                    <!-- 訪客直接登入 -->
                    <Link :href="route('login')" class="primary-btn py-3 px-6 text-lg font-semibold rounded-md transition-all duration-300 ease-in-out bg-green-500 hover:bg-green-600 hover:text-white hover:scale-105 border border-transparent hover:border-green-600 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-opacity-50">
                        訪客直接登入
                    </Link>
                </div>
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