<script setup>
import { faEnvelope, faPhone, faUser } from '@fortawesome/free-solid-svg-icons';
import { FontAwesomeIcon } from '@fortawesome/vue-fontawesome';

</script>
<template>
    <div 
        class="
        client-form
        flex flex-col bg-(--vt-c-black-soft) gap-2! h-min items-center
        "
    >
        <p class="font-bold! text-2xl mb-1.5!">Client form</p>
        <div class="flex flex-row gap-1! items-center">
            <FontAwesomeIcon :icon="faUser" size="xl"/>
            <input
                type="text" 
                placeholder="Client name"
            >
        </div>
        <div class="flex flex-row gap-1! items-center">
            <FontAwesomeIcon :icon="faEnvelope" size="xl"/>
            <input
                type="email" 
                placeholder="Client email"
            >
        </div>
        <div class="flex flex-row gap-1! items-center">
            <FontAwesomeIcon :icon="faPhone" size="xl"/>
            <input
                type="tel" 
                placeholder="Client phone"
            >
        </div>
        <button
            class="normal rounded-2xl w-max! mt-1.5! px-10 py-0.5 font-semibold!"
        >
            Add new client
        </button>
    </div>
</template>