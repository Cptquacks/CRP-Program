<script setup>
import ClientForm from '@/components/ClientForm.vue';
import ClientItem from '@/components/ClientItem.vue';
import ItemsList from '@/components/ItemsList.vue';

</script>

<template>
    <main class="flex flex-row justify-between w-max h-min!">
        <ItemsList class="flex-1 px-30! py-4">
            <ClientItem/>
        </ItemsList>
        <ClientForm/>
    </main>
</template>