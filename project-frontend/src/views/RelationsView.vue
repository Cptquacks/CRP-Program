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
            console.error('Error fetching providers:', error)
        )
}

const deleteRelations = (provider, relations) => {
    console.log(relations)
    if (relations.length === 0 || !provider) return

    relations.forEach(async relation => {
        await axios.post(`/clients/${relation}/providers/${provider}`)
            .then(res => {
                if (res.status !== 200)
                    return

                fetchProviders()
            })
            .catch(error =>
                console.error('Error deleting relations:', error)
            )
    });
}

onMounted(() => {
    fetchProviders()
})

</script>

<template>
    <main class="flex flex-row justify-between w-max h-min!">

        <ItemsList class="flex-1 px-30! py-4" title="Relations" :trash-can="false">

            <ListRelationItems v-for="provider in providersArray" :key="provider.id" :data="provider"
                @delete-relations="deleteRelations" />

        </ItemsList>

        <RelationsForm @form-submited="fetchProviders" />
    </main>
</template>
