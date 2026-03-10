<script setup>
import ItemsList from '@/components/ItemsList.vue';
import ListRelationItems from '@/components/ListRelationItems.vue';
import RelationsForm from '@/components/RelationsForm.vue';
import { useAlertStore } from '@/stores/alert';
import { faSadCry } from '@fortawesome/free-solid-svg-icons';
import { FontAwesomeIcon } from '@fortawesome/vue-fontawesome';
import axios from 'axios';
import { onMounted, ref } from 'vue';

const alertStore = useAlertStore()
const providersArray = ref([])

const fetchProviders = async () => {
    await axios.get('/providers')
        .then(res => providersArray.value = res.data)
        .catch(error =>
            alertStore.showAlert(
                'An error has ocurred while fetching clients:',
                error,
                'error'
            )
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
                alertStore.showAlert(
                    'An error has ocurred while deleting client relations:',
                    error,
                    'error'
                )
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

            <div class="not-found
            flex flex-col items-center justify-center
            p-6 bg-(--vt-c-black-soft) rounded-2xl" v-if="providersArray.length === 0">
                <FontAwesomeIcon :icon="faSadCry" size="2x" />
                <h3 class="text-2xl">Could not display items.</h3>
            </div>

            <ListRelationItems v-for="provider in providersArray" :key="provider.id" :data="provider"
                @delete-relations="deleteRelations" />

        </ItemsList>

        <RelationsForm @form-submited="fetchProviders" />
    </main>
</template>
