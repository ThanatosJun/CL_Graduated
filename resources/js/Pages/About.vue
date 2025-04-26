<script setup>
    defineProps({
        User: String
    });
</script>
<template>
    <Head title=" | About" />
    <div>
        <h1>About {{ User }}</h1>
    </div>
</template>