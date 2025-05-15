<script setup>
import { useForm } from "@inertiajs/vue3";
import TextInput from "../../Components/TextInput.vue";

const form = useForm({
    email:null,
    password:null,
    remember:null,
});


const submit =() => {
    form.post(route("login.in"), {
        onError: () => form.reset('password'),
    });
};

</script>
<template>
    <h1 class="title">Login to your account</h1>
    <div class="w-2/4 mx-auto m-5">
        <form @submit.prevent="submit">
            <TextInput label="email" tpye="email" v-model="form.email" :message="form.errors.email" />

            <TextInput label="password" type="password" v-model="form.password" :message="form.errors.password" />

            <div class="flex items-center justify-between mb-2">
                <div class="flex items-center gap-2">
                    <input type="checkbox" v-model="form.remember" />
                    <label>Remember me</label>
                </div>
                <p class="text-slate-600 mb-2">Need an account? <a :href="route('register')" class="text-link text-green-300">Register</a></p>
            </div>
            <div>
                <button class="primary-btn" :disabled="form.processing">Login</button>
            </div>
        </form>
        <div class="text-center m-5">
            <button class="bg-gradient-to-r from-green-400 to-emerald-500 hover:from-green-500 hover:to-emerald-600 text-white font-semibold py-2 px-6 rounded-xl shadow-md hover:shadow-lg transition-all duration-300">
                <Link :href="route('login.vist')">訪客登入</Link>
            </button>
        </div>
    </div>
</template>