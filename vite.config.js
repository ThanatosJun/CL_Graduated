import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';
import vue from '@vitejs/plugin-vue'
import { plugin } from 'postcss';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            refresh: true,
        }),
        tailwindcss(),
        vue(),
    ],
    build: {
        minify: 'terser', // 改用 terser 才能客製壓縮選項
        terserOptions: {
        format: {
            comments: false, // 去除註解
        },
        },
    },
});
