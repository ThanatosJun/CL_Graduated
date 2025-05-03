<template>
    <Head title=" | 展覽介紹" />
    <div>
        <div class="relative">
            <img :src="'./videos/open02.gif'" alt="a image for forest walking road" class="w-full h-screen object-cover" />
            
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

            <div class="overflow-hidden">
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
        <div class="relative bg-[url('/images/exhibition/BBG002.jpg')] bg-center bg-cover">
          <div class="absolute inset-0 bg-green-700/50 backdrop-brightness-multiply pointer-events-none z-0"></div>
          <div class="absolute inset-0 bg-gradient-to-b from-white/100 to-white/20 z-0"></div>
          <div class="relative z-10">
            <Ex_Description
              :title="area1.title"
              :content="area1.content"
              :slogon="area1.slogon"
              :signature="area1.signature"
              :image="area1.image"
            />
            <!-- 詩詞曲 -->
            <div class="container mx-auto px-4 py-12">
              <div class="grid grid-cols-1 sm:grid-cols-2 gap-8">
                <!-- 第一首詩 -->
                <div class="flex flex-col items-center text-center border border-green-400 bg-white opacity-70 rounded-2xl p-6 shadow-lg hover:shadow-xl transition duration-700 ease-in-out hover:scale-102 hover:shadow-[#88f110] hover:opacity-90">
                  <h3 class="text-2xl font-bold text-green-800 mb-4 tracking-wide">〈長相憶〉湯偉傑</h3>
                  <p class="text-[17px] text-gray-700 leading-loose">
                    淚滴孤襟望碧宵，魂隨暮雨斷藍橋。<br>
                    忘川褪盡長相憶，不復歡顏好細腰。
                  </p>
                </div>

                <!-- 第二首詩 -->
                <div class="flex flex-col items-center text-center border border-green-400 bg-white opacity-70 rounded-2xl p-6 shadow-lg hover:shadow-xl transition duration-700 ease-in-out hover:scale-102 hover:shadow-[#88f110] hover:opacity-90">
                  <h3 class="text-2xl font-bold text-green-800 mb-4 tracking-wide">〈天淨沙 • 晚景〉王海萍</h3>
                  <p class="text-[17px] text-gray-700 leading-loose">
                    三方斷霓垂丹，兩聲宿鳥催寒，一夕汀花欲晚。<br>
                    煙波漸散，半江萍血洇山。
                  </p>
                </div>
              </div>

              <!-- 第三首詩 -->
              <div class="mt-10 max-w-3xl mx-auto text-center border border-green-400 bg-white opacity-70 rounded-2xl p-6 shadow-lg hover:shadow-xl transition duration-700 ease-in-out hover:scale-102 hover:shadow-[#88f110] hover:opacity-90">
                <h3 class="text-2xl font-bold text-green-800 mb-4 tracking-wide">〈采桑子〉傅奕瑄</h3>
                <p class="text-[17px] text-gray-700 leading-loose">
                  少年不識何為倦，只恐倉皇。光透羅窗，笑把簾遮嗔暖陽。<br>
                  鶯聲竊竊談空語，不入黃粱。西敏鐘揚，意識方明晝未央。
                </p>
              </div>
            </div>
          </div>
        </div>

        <!-- 甲金之地 -->
        <Ex_Description
          :title="area2.title"
          :content="area2.content"
          :slogon="area2.slogon"
          :signature="area2.signature"
          :image="area2.image"
          bgColor="bg-amber-100"
          reverseOnDesktop= true 
        />
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-8 p-8 bg-amber-100 rounded-2xl shadow-md">
          <div>
            <h2></h2>
          </div>
          <div>

          </div>
      </div>


        <!-- 思想之巔 -->
        <div class="relative bg-[url('/images/exhibition/CBG004.png')] bg-center bg-cover">
          <div class="absolute inset-0 bg-green-800/60 backdrop-brightness-multiply pointer-events-none z-0"></div>
          <div class="absolute inset-0 bg-gradient-to-b from-white/100 to-white/20 z-0"></div>
          <div class="relative z-10">
            <Ex_Description
              :title="area3.title"
              :content="area3.content"
              :slogon="area3.slogon"
              :signature="area3.signature"
              :image="area3.image" 
            />
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-8 p-8 rounded-2xl shadow-md">
              <div
                v-for="(thinker, index) in thinkers"
                :key="index"
                class="flex flex-col items-center space-y-2 p-4 border-green-400 bg-white rounded-xl transition duration-700 opacity-80 hover:opacity-100 hover:scale-102 hover:shadow-[#88f110] hover:shadow-lg"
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
        </div>



        <!-- 文豪之室 -->
        <Ex_Description
          :title="area4.title"
          :content="area4.content"
          :slogon="area4.slogon"
          :signature="area4.signature"
          :image="area4.image"
          bgColor="bg-rose-100"
          reverseOnDesktop= true  
        />

    </div>
</template>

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

// 故事說明與展場介紹
import Ex_Description from '@/components/Exhibition_Description.vue'
</script>

<style scoped>

</style>