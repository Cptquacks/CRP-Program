<script setup>
import HamburguerMenuButton from './HamburguerMenuButton.vue';

</script>

<template>
    <nav class="flex justify-between items-center w-screen bg-(--vt-c-black-soft) p-2 py-6 h-10">
        <h2 class="text-xl font-bold!">
            Client Relational Program (CRP)
        </h2>

        <div>
            <HamburguerMenuButton />
        </div>
    </nav>
</template>
