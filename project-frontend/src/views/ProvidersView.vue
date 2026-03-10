<script setup>
import { onMounted, ref } from 'vue';
import axios from 'axios';

import ItemsList from '@/components/ItemsList.vue';
import { FontAwesomeIcon } from '@fortawesome/vue-fontawesome';
import { faSadCry } from '@fortawesome/free-solid-svg-icons';
import SubmitForm from '@/components/SubmitForm.vue';
import ListItem from '@/components/ListItem.vue';
import { useAlertStore } from '@/stores/alert';

const alertStore = useAlertStore()
const providersArray = ref([])
const selectedProviders = ref(new Set())

const handleSelection = (id) => {
    if (selectedProviders.value.delete(id)) {
        selectedProviders.value.pop(id)
        return
    }
    selectedProviders.value.add(id)

}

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

    console.table(providersArray.value)
}

const deleteClients = () => {
    if (selectedProviders.value.length === 0) return;
    console.table(selectedProviders.value)

    selectedProviders.value.forEach(async client => {
        await axios.delete(`/providers/${client}`)
            .then(res => {
                if (res.status !== 200) {
                    return;
                }
                fetchProviders()
            })
            .catch(error =>
                alertStore.showAlert(
                    'An error has ocurred while fetching clients:',
                    error,
                    'error'
                )
            )
    })
}

onMounted(() => {
    fetchProviders()
})

</script>
<template>
    <main class="flex flex-row justify-between w-max h-min!">
        <ItemsList class="flex-1 px-30! py-4" title="Providers" @delete-clicked="deleteClients">

            <div class="not-found
            flex flex-col items-center justify-center
            p-6 bg-(--vt-c-black-soft) rounded-2xl" v-if="providersArray.length === 0">
                <FontAwesomeIcon :icon="faSadCry" size="2x" />
                <h3 class="text-2xl">Could not display items.</h3>
            </div>

            <ListItem class="listed-item flex lfex-row p-4!" v-for="provider in providersArray" :key="provider.id"
                :data="provider" :provider="true" :selected="selectedProviders.has(provider.id)"
                @selected="handleSelection" />

        </ItemsList>
        <SubmitForm :title="'Provider'" :url="'providers'" @form-submited="fetchProviders" />
    </main>
</template>
