<script setup>
import ItemsList from '@/components/ItemsList.vue';
import ListRelationItems from '@/components/ListRelationItems.vue';
import RelationsForm from '@/components/RelationsForm.vue';
import axios from 'axios';
import { onMounted, ref } from 'vue';


const providersArray = ref([])

const fetchProviders = async () => {
    await axios.get('/providers')
        .then(res => providersArray.value = res.data)
        .catch(error =>
            console.error('Error fetching provieders:', error)
        )

    console.table(providersArray.value)
}

onMounted(() => {
    fetchProviders()
})

</script>

<template>
    <main class="flex flex-row justify-between w-max h-min!">

        <ItemsList class="flex-1 px-30! py-4" title="Relations" :trash-can="false">

            <ListRelationItems v-for="provider in providersArray" :key="provider.id" :data="provider" />

        </ItemsList>

        <RelationsForm @form-submited="fetchProviders" />
    </main>
</template>
