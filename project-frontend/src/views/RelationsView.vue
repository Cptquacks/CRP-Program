<script setup>
import ItemsList from '@/components/ItemsList.vue';
import ListRelationItems from '@/components/ListRelationItems.vue';
import axios from 'axios';
import { onMounted, ref } from 'vue';


const providersArray = ref([])

const fetchProviders = async () => {
    await axios.get('/providers')
        .then(res => providersArray.value = res.data)
        .catch(error =>
            console.error('Error fetching clients:', error)
        )

    console.table(providersArray.value)
}

onMounted(() => {
    fetchProviders()
})

</script>

<template>
    <main>
        <ItemsList title="Relations" :trash-can="false">
            <ListRelationItems v-for="provider in providersArray" :key="provider.id" :data="provider" />
        </ItemsList>
    </main>
</template>
