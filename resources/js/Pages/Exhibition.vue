<template>
    <Head title=" | 展覽介紹" />
    <div>
        <div class="relative">
            <img src="@/assets/open02.gif" alt="a image for forest walking road" class="w-full h-screen object-cover" />
            
            <div class="absolute inset-0 flex justify-center items-center">
                <div
                @click="toggleBlur"
                :class="[
                    'bg-green-900/40',
                    'p-6 sm:p-10 md:p-16 lg:p-20 xl:p-24',
                    'rounded-xl text-center shadow-2xl',
                    'transition-all duration-700 ease-in-out',
                    'cursor-pointer hover:bg-green-800/50',
                    'max-w-[90%] sm:max-w-2xl md:max-w-3xl lg:max-w-4xl',
                    { 'backdrop-blur-lg': isBlurred }
                ]"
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
        <div class="p-8 bg-green-50 relative">
            <h2 class="text-4xl font-bold text-center mb-6 text-green-800">各區特色互動</h2>

            <button @click="prev" class="absolute left-0 top-1/2 -translate-y-1/2 z-10 bg-green-200 hover:bg-green-300 p-2 rounded-full shadow-md">
            ◀
            </button>
            <button @click="next" class="absolute right-0 top-1/2 -translate-y-1/2 z-10 bg-green-200 hover:bg-green-300 p-2 rounded-full shadow-md">
            ▶
            </button>

            <div class="overflow-hidden">
                <div class="flex transition-transform duration-500 ease-in-out"
                    :style="{ transform: `translateX(-${currentIndex * cardWidth}px)` }">
                    <div v-for="(card, index) in cards" :key="index" class="flex-shrink-0 w-80 mx-2 bg-white rounded-lg shadow-lg overflow-hidden flex flex-col">
                        <img :src="card.image" class="w-full h-40 object-cover" />
                        <div class="p-6 flex flex-col h-full">
                            <h3 class="text-xl font-semibold text-green-800 mb-2">{{ card.title }}</h3>
                            <p class="text-gray-600 text-sm leading-relaxed mb-4 flex-grow">{{ card.description }}</p>
                            <p class="text-green-600 font-semibold hover:underline mt-auto">{{ card.tag }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="p-8 bg-green-50">
            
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


        <!-- 流水之屏 -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 p-8 items-center">
            <div class="text-center">
                <h2 class="text-5xl font-extrabold text-green-900 mb-4 leading-tight drop-shadow-md">流水之屏</h2>
                <hr>
                <p class="text-xl sm:text-2xl text-slate-800 p-6 leading-relaxed tracking-wide text-justify">
                    在進入神聖空間之前必然有個試煉，但這個試煉對我來說只是小事一件，今天我就要證明我才是真正的大天使。<br><br>
                    或許那時我走進此處，便已迷失於一首首剛落筆而成的詩林中。美麗的詩句隨著我指尖的輕拂而緩緩剝落，我驚訝地發現其中羞藏的一方天地，有著春花秋月亦有金戈鐵馬。隨著世界的扭曲，急促的軍鼓與碎落的城牆逐漸轉換為悠揚的絲竹與落寞的自語。<br><br>
                    我抬頭看著歌樓中的士人舉著酒，對著大街上的邏兵與小巷中的百姓歌著曲，最後向著天地仰頭一飲。當我回過神來，我獨自立於文字森林之外，手中緊攥的心願葉也消失了！<br><br>
                    我還沒真正進門就被趕出來了......<br><br>
                    <small class="text-lg text-green-700">By 某個中二病細胞</small>
                </p>            
            </div>
            <div class="justify-center">
                <img src="@/assets/images/A001.png" alt="" class="w-full max-w-4xl object-contain rounded-xl shadow-2xl transition duration-700 ease-in-out hover:scale-102 hover:shadow-green-300">
            </div>
        </div>
        <!-- 詩詞曲 -->
        <div class="grid justify-center gap-8 p-8 items-center">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 w-full">
                <!-- 第一首詩 -->
                <div class="flex flex-col items-center">
                    <h3 class="text-xl font-semibold text-green-800 mb-2">〈長相憶〉湯偉傑</h3>
                    <p class="text-lg text-slate-700 leading-relaxed text-center">
                        淚滴孤襟望碧宵，魂隨暮雨斷藍橋。<br>
                        忘川褪盡長相憶，不復歡顏好細腰。
                    </p>
                </div>
                <!-- 第二首詩 -->
                <div class="flex flex-col items-center">
                    <h3 class="text-xl font-semibold text-green-800 mb-2">〈天淨沙 • 晚景〉王海萍</h3>
                    <p class="text-lg text-slate-700 leading-relaxed text-center">
                        三方斷霓垂丹，兩聲宿鳥催寒，一夕汀花欲晚。<br>
                        煙波漸散，半江萍血洇山。
                    </p>
                </div>
            </div>
            
            <!-- 第三首詩 -->
            <div class="text-center">
                <h3 class="text-xl font-semibold text-green-800 mb-2">〈采桑子〉傅奕瑄</h3>
                <p class="text-lg text-slate-700 leading-relaxed max-w-2xl mx-auto">
                    少年不識何為倦，只恐倉皇。光透羅窗，笑把簾遮嗔暖陽。<br>
                    鶯聲竊竊談空語，不入黃粱。西敏鐘揚，意識方明晝未央。
                </p>
            </div>
        </div>

        <!-- 甲金之地 -->

        <!-- 思想之巔 -->


        <!-- 文豪之室 -->

    </div>
</template>

<script setup>
import { ref } from 'vue'

const isBlurred = ref(true)

const toggleBlur = () => {
  isBlurred.value = !isBlurred.value
}

const currentIndex = ref(0)
const cardWidth = 336 // 320 + 16 (mx-2)

const cards = [
  {
    image: 'https://via.placeholder.com/400x200',
    title: '詩詞選作品觀賞',
    description: '進入廊道中張貼中文系同學們詩選、詞選、曲選的創作，讓我們一同觀賞有趣的故事與秘辛。',
    tag: '# 流水之屏'
  },
  {
    image: 'https://via.placeholder.com/400x200',
    title: '那些被塵土輕輕拂過的隻字片語',
    description: '古老塵封的秘聞，今天將透過甲骨文與金文的拓片敘說一段又一段的過往，準備好揭開隱藏在骨骼和青銅中的DNA了嗎？',
    tag: '# 甲金之地'
  },
  {
    image: 'https://via.placeholder.com/400x200',
    title: '「金甲」吉祥語翻翻樂',
    description: '甲古文或是金文的喜祥語看過嗎？古老而又神秘的九宮格等待您探索。',
    tag: '# 甲金之地 # 互動'
  },
  {
    image: 'https://via.placeholder.com/400x200',
    title: '帶走專屬書籤',
    description: '您可以透過吉祥語來選擇寫在書籤上的文字，或是自由發揮，再最後也可以加蓋我們刻有「文字森林」的印章，帶走您的專屬書籤。',
    tag: '# 甲金之地 # 互動'
  },
  {
    image: 'https://via.placeholder.com/400x200',
    title: '認識思想家',
    description: '我們共選出五位中國過往思想家，包含莊子、荀子、王充、嵇康、王弼，並以客觀歷史與中文系同學們的主觀看法匯集成五本冊子，簡單介紹五位思想家',
    tag: '# 思想之巔'
  },
  {
    image: 'https://via.placeholder.com/400x200',
    title: '決戰思想之巔',
    description: '莊子、荀子、王充、嵇康、王弼五位思想家後即將在思想之巔論辯，您的一票將影響他們論辯的結果，請為您所支持的你推投下神聖的一票。',
    tag: '# 思想之巔 # 互動'
  },
  {
    image: 'https://via.placeholder.com/400x200',
    title: '現代文豪',
    description: '文豪的密室中展示著中文系同學們新詩、散文、小說等現代作品，他們能否成為一代文豪呢？',
    tag: '# 文豪之室'
  },
  {
    image: 'https://via.placeholder.com/400x200',
    title: '逃出中文系',
    description: '準備好成為中文系的一份子了嗎？沒有？那麼就逃出中文系吧！',
    tag: '# 文豪之室 # 互動'
  },
]

const next = () => {
  if (currentIndex.value < cards.length - 1) currentIndex.value++
}

const prev = () => {
  if (currentIndex.value > 0) currentIndex.value--
}
</script>

<style scoped>

</style>