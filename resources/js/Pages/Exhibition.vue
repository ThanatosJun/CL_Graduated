<script setup>
import { ref } from 'vue'

const isBlurred = ref(true)

const toggleBlur = () => {
  isBlurred.value = !isBlurred.value
}

// 左右滑動

const currentIndex = ref(0)
const cardWidth = 336 // 320 + 16 (mx-2)

import activities from '@/assets/activity.json';
import areas from '@/assets/exhibitionArea.json';
import thinkers from '@/assets/thinker.json';

const area1 = areas[0];
const area2 = areas[1];
const area3 = areas[2];
const area4 = areas[3];

const next = () => {
  if (currentIndex.value < activities.length - 1) currentIndex.value++
}

const prev = () => {
  if (currentIndex.value > 0) currentIndex.value--
}
import Ex_Description from '@/Components/Exhibition_Description.vue'
</script>

<template>
    <Head title=" | 展覽介紹" />
    <div>
        <div class="relative">
            <img :src="'videos/open02.gif'" alt="a image for forest walking road" class="w-full h-screen object-cover" />
            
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
                    探索者，歡迎來到文字森林！此處是一座限時開啟的密林，在交錯的時空當中，充斥著種種挑戰以及故事。
                    探索的過程雖然凶險萬分，但據說只要能夠親自攜帶一片寫著心願的葉子前往森林中心，並掛在綻放著紅花的大樹上，該心願便會實現，
                    可如今只有一隊人馬成功。<br><br>
                    如果您確信要挑戰，請前往路口處領取心願葉。<br>
                </p>

                <small class="block mt-4 text-sm sm:text-base md:text-lg text-green-100">
                    願文與您同行，探索者。<br>
                    By 探索者公會
                </small>
                </div>
            </div>
        </div>
        <div class="p-8 bg-green-50 relative">
            <h2 class="text-4xl font-bold text-center mb-6 text-green-800">各區特色互動</h2>
            <hr>
            <button @click="prev" class="absolute left-0 top-1/2 -translate-y-1/2 z-10 bg-green-200 hover:bg-green-300 p-2 rounded-full shadow-md">
            ◀
            </button>
            <button @click="next" class="absolute right-0 top-1/2 -translate-y-1/2 z-10 bg-green-200 hover:bg-green-300 p-2 rounded-full shadow-md">
            ▶
            </button>

            <div class="scroll-container overflow-x-auto scroll-smooth">
                <div class="flex transition-transform duration-500 ease-in-out"
                    :style="{ transform: `translateX(-${currentIndex * cardWidth}px)` }">
                    <div v-for="(card, index) in activities" :key="index" class="flex-shrink-0 w-80 mx-2 bg-white rounded-lg shadow-lg overflow-hidden flex flex-col">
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

        <!-- 流水之屏 -->
        <div id="waterScreen" class="relative bg-[url('/images/exhibition/WaterScreen_BG.jpg')] bg-center bg-cover">
          <div class="absolute inset-0 bg-blue-700/50 backdrop-brightness-multiply pointer-events-none z-0"></div>
          <div class="absolute inset-0 bg-gradient-to-b from-white/100 to-white/20 z-0"></div>
          <div class="relative z-3 pb-50">
            <Ex_Description
              :title="area1.title"
              :content="area1.content"
              :slogon="area1.slogon"
              :signature="area1.signature"
              :image="area1.image"
              textColor="text-sky-800"
            />
            <!-- 詩詞曲 -->
            <div class="container mx-auto px-4 py-12 text-gray-700">
              <div class="grid grid-cols-1 sm:grid-cols-2 gap-8">
                <!-- 第一首詩 -->
                <div class="flex flex-col items-center text-center border border-blue-400 bg-white/70 opacity-80 rounded-2xl p-6 shadow-lg hover:shadow-xl transition duration-700 ease-in-out hover:scale-102 hover:shadow-blue-400 hover:opacity-100">
                  <h3 class="text-2xl font-bold text-blue-800 mb-4 tracking-wide">〈長相憶〉湯偉傑</h3>
                  <p class="text-base sm:text-lg md:text-xl leading-loose">
                    淚滴孤襟望碧宵，魂隨暮雨斷藍橋。<br>
                    忘川褪盡長相憶，不復歡顏好細腰。
                  </p>
                </div>

                <!-- 第二首詩 -->
                <div class="flex flex-col items-center text-center border border-blue-400 bg-white/70 opacity-80 rounded-2xl p-6 shadow-lg hover:shadow-xl transition duration-700 ease-in-out hover:scale-102 hover:shadow-blue-400 hover:opacity-90">
                  <h3 class="text-2xl font-bold text-blue-800 mb-4 tracking-wide">〈天淨沙 • 晚景〉王海萍</h3>
                  <p class="text-base sm:text-lg md:text-x leading-loose">
                    三方斷霓垂丹，兩聲宿鳥催寒，一夕汀花欲晚。<br>
                    煙波漸散，半江萍血洇山。
                  </p>
                </div>
              </div>

              <!-- 第三首詩 -->
              <div class="mt-10 max-w-3xl mx-auto text-center border border-blue-400 bg-white/70 opacity-80 rounded-2xl p-6 shadow-lg hover:shadow-xl transition duration-700 ease-in-out hover:scale-102 hover:shadow-blue-400 hover:opacity-90">
                <h3 class="text-2xl font-bold text-blue-800 mb-4 tracking-wide">〈采桑子〉傅奕瑄</h3>
                <p class="text-base sm:text-lg md:text-xl  leading-loose">
                  少年不識何為倦，只恐倉皇。光透羅窗，笑把簾遮嗔暖陽。<br>
                  鶯聲竊竊談空語，不入黃粱。西敏鐘揚，意識方明晝未央。
                </p>
              </div>
            </div>

          </div>
          <svg class="absolute -bottom-1 w-full" viewBox="0 0 1440 320">
            <path fill="#FFFFFF" d="M0,256L60,224C120,192,240,128,360,138.7C480,149,600,235,720,256C840,277,960,235,1080,213.3C1200,192,1320,192,1380,192L1440,192L1440,320L1380,320C1320,320,1200,320,1080,320C960,320,840,320,720,320C600,320,480,320,360,320C240,320,120,320,60,320L0,320Z"></path>
          </svg>
        </div>

        <!-- 甲金之地 -->
        <div id="goldGround" class="relative bg-[url('/images/exhibition/GoldGround_BG.jpg')] bg-center bg-cover">
          <div class="absolute inset-0 bg-yellow-700/50 backdrop-brightness-multiply pointer-events-none z-0"></div>
          <div class="absolute inset-0 bg-gradient-to-b from-white/100 to-white/20 z-0"></div>
          <div class="relative z-2 pb-50">
            <Ex_Description
              :title="area2.title"
              :content="area2.content"
              :slogon="area2.slogon"
              :signature="area2.signature"
              :image="area2.image"
              textColor="text-yellow-700"
              :reverseOnDesktop="true"
            />
            <!-- 甲金文故事與常用語 -->
            <div class="container mx-auto px-4 py-12">
              <div class="grid grid-cols-1 sm:grid-cols-2 gap-8 text-gray-700">
                <div class="flex flex-col items-center text-center border border-yellow-800 bg-yellow-100/70 opacity-70 rounded-2xl p-6 shadow-lg hover:shadow-xl transition duration-700 ease-in-out hover:scale-102 hover:shadow-[#fcf298] hover:opacity-100">
                  <h3 class="text-xl sm:text-2xl md:text-3xl font-bold mb-4 tracking-wide text-yellow-900">甲骨文-問彩虹是否影響收成</h3>
                  <h3 class="text-xl sm:text-2xl md:text-3xl font-bold font-oracle mb-4 tracking-wide">貞虹隹年<br>貞虹不隹年</h3>
                </div>
                <div class="flex flex-col items-center text-center border border-yellow-800 bg-yellow-100/70 opacity-70 rounded-2xl p-6 shadow-lg hover:shadow-xl transition duration-700 ease-in-out hover:scale-102 hover:shadow-[#fcf298] hover:opacity-100">
                  <h3 class="text-xl sm:text-2xl md:text-3xl font-bold mb-4 tracking-wide text-yellow-900">甲骨文-問白牛</h3>
                  <h3 class="text-xl sm:text-2xl md:text-3xl font-bold font-oraclemb-4 tracking-wide">庚子卜<br>賓貞王夢白牛隹禍</h3>
                </div>
              </div>

              <div class="mt-10 max-w-3xl mx-auto text-center border border-yellow-800 bg-yellow-100/70 opacity-70 rounded-2xl p-6 shadow-lg hover:shadow-xl transition duration-700 ease-in-out hover:scale-102 hover:shadow-[#fcf298] hover:opacity-100">
                <h3 class="text-xl sm:text-2xl md:text-3xl font-bold mb-4 tracking-wide text-yellow-900">金文-眉壽</h3>
                <h3 class="text-xl sm:text-2xl md:text-3xl font-bold font-bronze mb-4 tracking-wide">眉壽</h3>
                <p class="text-sm sm:text-base md:text-lg leading-loose">
                  長壽。人年老時，眉毛會長出幾根特別長的毫毛，為長壽的象徵。
                </p>
              </div>
            </div>
          </div>
          <svg class="absolute -bottom-1 w-full" viewBox="0 0 1440 320">
            <path fill="#FFFFFF" d="M0,192L60,202.7C120,213,240,235,360,240C480,245,600,235,720,202.7C840,171,960,117,1080,96C1200,75,1320,85,1380,90.7L1440,96L1440,320L1380,320C1320,320,1200,320,1080,320C960,320,840,320,720,320C600,320,480,320,360,320C240,320,120,320,60,320L0,320Z"></path>
          </svg>
        </div>



        <!-- 思想之巔 -->
        <div id="ideaTop" class="relative bg-[url('/images/exhibition/IdeaTop_BG.png')] bg-center bg-cover">
          <div class="absolute inset-0 bg-green-800/60 backdrop-brightness-multiply pointer-events-none z-0"></div>
          <div class="absolute inset-0 bg-gradient-to-b from-white/100 to-white/20 z-0"></div>
          <div class="relative z-1 pb-50">
            <Ex_Description
              :title="area3.title"
              :content="area3.content"
              :slogon="area3.slogon"
              :signature="area3.signature"
              :image="area3.image"
              textColor="text-emerald-900"
            />
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-8 p-8 rounded-2xl">
              <div
                v-for="(thinker, index) in thinkers"
                :key="index"
                class="flex flex-col items-center space-y-2 p-4 border-green-400 bg-green-100/70 opacity-80 rounded-xl transition duration-700 hover:opacity-100 hover:scale-102 hover:shadow-green-400 hover:shadow-lg"
              >
                <!-- 大頭貼 -->
                <img
                  :src="thinker.avatar"
                  alt="頭像"
                  class="w-24 h-24 rounded-full object-cover shadow-md hover:scale-105 transition duration-300"
                />
                <!-- 人物名字 -->
                <p class="text-lg font-semibold text-gray-800">{{ thinker.name }}</p>
              </div>
            </div>
          </div>
          <svg class="absolute -bottom-1 w-full" viewBox="0 0 1440 320">
            <path fill="#FFFFFF" d="M0,288L48,272C96,256,192,224,288,197.3C384,171,480,149,576,165.3C672,181,768,235,864,250.7C960,267,1056,245,1152,250.7C1248,256,1344,288,1392,304L1440,320L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z"></path>
          </svg>
        </div>
        <!-- 文豪之室 -->
        <div id="literaryMaster" class="relative bg-[url('/images/exhibition/LiteraryMaster_BG.jpg')] bg-center bg-cover">
          <div class="absolute inset-0 bg-gradient-to-b from-white/100 to-white/20 z-0"></div>
          <div class="relative">
            <Ex_Description
              :title="area4.title"
              :content="area4.content"
              :slogon="area4.slogon"
              :signature="area4.signature"
              :image="area4.image"
              textColor="text-neutral-500"
              :reverseOnDesktop="true" 
            />
            <div class="flex justify-center p-10">
              <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 p-6 scale-100 w-full items-top">
                <!-- 左側：遊戲說明 -->
                <div class="relative flex flex-col items-center text-center space-y-5 bg-slate-100 p-6 rounded-xl shadow-md max-h-[1000px]
                  border-green-40 transition duration-700 hover:scale-102 hover:shadow-neutral-900 hover:shadow-lg
                ">

                  <img :src="'/images/exhibition/LiteraryMaster_Game.png'" alt="遊戲畫面" 
                      class="w-full max-h-[400px] object-contain rounded-lg shadow-sm" />

                  <p class="text-gray-700 text-base md:text-lg leading-relaxed tracking-normal px-2 text-justify">
                    揭密中文系生活！在故事中的四年，你將會扮演一位中文系學生，
                    你所下的一切決定將會影響你能否在四年後準時畢業！
                    <span class="font-semibold text-red-600">請謹慎選擇，機會不再……</span>
                  </p>
                  <div class="w-full flex justify-end pr-36 md:pr-38"></div>
                  <img :src="'/images/exhibition/LiteraryMaster_Game.png'" alt="逃出中文系 QR Code" 
                      class="absolute bottom-0 right-5 w-25 h-25 md:w-30 md:h-30 object-contain" />
                </div>

                <div>
                  <img :src="'/images/exhibition/LiteraryMaster_F01.jpg'" alt="Conposition01" class="rounded-lg shadow-md object-contain w-full max-h-[1000px]
                    border-green-40 transition opacity-80 duration-700 hover:scale-102 hover:shadow-neutral-900 hover:shadow-lg hover:opacity-100
                  " />
                </div>

                <div class="flex-col">
                  <img :src="'/images/exhibition/LiteraryMaster_F02.jpg'" alt="Conposition02" class="rounded-lg shadow-md object-contain w-full max-h-[500px]
                    border-green-40 transition opacity-80 duration-700 hover:scale-102 hover:shadow-neutral-900 hover:shadow-lg hover:opacity-100
                  " />
                  <img :src="'/images/exhibition/LiteraryMaster_F03.jpg'" alt="Conposition03" class="rounded-lg shadow-md object-contain w-full max-h-[500px]
                    border-green-40 transition opacity-80 duration-700 hover:scale-102 hover:shadow-neutral-900 hover:shadow-lg hover:opacity-100
                  " />
                </div>
              </div>
            </div>
          </div>
        </div>
    </div>
</template>

<style scoped>
.scroll-container::-webkit-scrollbar {
  height: 5px;
}

.scroll-container::-webkit-scrollbar-track {
  background: transparent;
}

.scroll-container::-webkit-scrollbar-thumb {
  background-color: rgba(0, 128, 0, 0.3);
  border-radius: 4px;
}
</style>