
<template>
  <footer class="bg-gradient-to-b from-green-800 to-green-900 text-white px-6 py-10 shadow-inner">
    <div class="container mx-auto">
      <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-8">

        <div class="col-span-1 md:col-span-2 space-y-4">
          <div class="flex flex-col items-center sm:items-start">
            <h3 class="text-2xl font-bold tracking-wide mb-2 border-b-2 border-green-500 pb-2 inline-block">文字森林</h3>
            <div class="text-sm font-semibold leading-relaxed">
              國立中央大學 <br />
              中國文學系 114級畢展團隊
            </div>
          </div>
        </div>


        <div class="col-span-1 flex flex-wrap gap-6 justify-center items-center">
          <div class="flex flex-col items-center space-y-2">
            <div class="bg-white p-2 rounded-full shadow-lg">
              <img 
                src="@/assets/images/NCULOGO.png" 
                alt="NCU校徽" 
                class="w-14 h-14 object-contain"
              />
            </div>
            <span class="text-xs font-light">中央大學</span>
          </div>
          
          <div class="flex flex-col items-center space-y-2">
            <div class="bg-yellow-100 p-2 rounded-full shadow-lg">
              <img 
                src="@/assets/images/CLLOGO.png" 
                alt="中文系系徽" 
                class="w-14 h-14 object-contain"
              />
            </div>
            <span class="text-xs font-light">中文系</span>
          </div>
          
          <div class="flex flex-col items-center space-y-2">
            <div class="bg-slate-100 p-2 rounded-full shadow-lg">
              <img 
                src="@/assets/LOGO.png" 
                alt="團隊LOGO" 
                class="w-14 h-14 object-contain"
              />
            </div>
            <span class="text-xs font-light">團隊</span>
          </div>
        </div>

        <div class="col-span-1 sm:col-span-2">
          <div class="text-xs space-y-3 max-w-md leading-relaxed border-l-2 border-green-600 pl-4">
            <p class="text-green-200">© 2025 Word Forest. All rights reserved.</p>
            <p>
              本網站部分圖片遵循
              <a href="https://creativecommons.org/licenses/by/4.0/" target="_blank" class="text-green-300 hover:text-white transition-colors" rel="noopener">CC BY 4.0</a> 授權使用。
            </p>
            <p>
              圖片來源：
              部分圖片取自
              <a href="https://699pic.com/" class="text-green-300 hover:text-white transition-colors" target="_blank" rel="noopener">攝圖網</a>，
              僅用於學習交流與非商業展示。
            </p>
            <div class="flex items-center flex-wrap gap-y-2">
              <span class="mr-2">聯絡：</span>
              <div class="flex items-center gap-x-3 flex-wrap">
                <a href="mailto:thanatosjun@gmail.com" class="flex items-center text-green-300 hover:text-white transition-colors">
                  <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                  </svg>
                  <span>thanatosjun@gmail.com</span>
                </a>

                <span class="hidden sm:inline-block text-green-600">|</span>

                <div class="flex items-center space-x-2">
                  <!-- <a href="#" class="text-white hover:text-green-300 transition-colors bg-green-700 hover:bg-green-800 rounded-full p-1" title="Facebook">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24">
                      <path d="M22.675 0h-21.35c-.732 0-1.325.593-1.325 1.325v21.351c0 .731.593 1.324 1.325 1.324h11.495v-9.294h-3.128v-3.622h3.128v-2.671c0-3.1 1.893-4.788 4.659-4.788 1.325 0 2.463.099 2.795.143v3.24l-1.918.001c-1.504 0-1.795.715-1.795 1.763v2.313h3.587l-.467 3.622h-3.12v9.293h6.116c.73 0 1.323-.593 1.323-1.325v-21.35c0-.732-.593-1.325-1.325-1.325z" />
                    </svg>
                  </a>
                  <a href="#" class="text-white hover:text-green-300 transition-colors bg-green-700 hover:bg-green-800 rounded-full p-1" title="Instagram">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24">
                      <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z" />
                    </svg>
                  </a> -->
                </div>
              </div>
            </div>
          </div>
        </div> 
      </div>
      

      <div class="mt-8 pt-4 border-t border-green-700 text-center text-xs text-green-300">
        <p>文字森林 - 中央大學中文系114級畢業成果展 | 用文字建造你的心靈森林</p>
      </div>
    </div>
  </footer>
</template>
