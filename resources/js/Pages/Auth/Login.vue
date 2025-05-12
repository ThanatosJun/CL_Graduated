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
    <Head title="| Login" />
    <h1 class="title">Login to your account</h1>
    <div class="w-2/4 mx-auto">
        <form @submit.prevent="submit">
            <TextInput label="email" tpye="email" v-model="form.email" :message="form.errors.email" />

            <TextInput label="password" type="password" v-model="form.password" :message="form.errors.password" />

            <div class="flex items-center justify-between mb-2">
                <div class="flex items-center gap-2">
                    <input type="checkbox" v-model="form.remember" />
                    <label>Remember me</label>
                </div>
                <p class="text-slate-600 mb-2">Need an account? <a :href="route('register')" class="text-link">Register</a></p>
            </div>
            <div>
                <button class="primary-btn" :disabled="form.processing">Login</button>
            </div>
        </form>
        <button>
            <div>
                <Link :href='route("login.vist")'>訪客登入</Link>
            </div>
        </button>
    </div>
</template>