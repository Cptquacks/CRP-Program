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
const clientsArray = ref([])
const selectedClients = ref(new Set())

const handleSelection = (id) => {
    if (selectedClients.value.delete(id)) {
        selectedClients.value.pop(id)
        return
    }
    selectedClients.value.add(id)

}

const fetchClients = async () => {
    await axios.get('/clients')
        .then(res => clientsArray.value = res.data)
        .catch(error =>
            alertStore.showAlert(
                'An error has ocurred while fetching clients:',
                error,
                'error'
            )
        )

}

const deleteClients = () => {
    if (selectedClients.value.length === 0) return;
    console.table(selectedClients.value)

    selectedClients.value.forEach(async client => {
        await axios.delete(`/clients/${client}`)
            .then(res => {
                if (res.status !== 200) {
                    return;
                }
                fetchClients()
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
    fetchClients()
})

</script>

<template>
    <main class="flex flex-row justify-between w-max h-min!">
        <ItemsList class="flex-1 px-30! py-4" title="Clients" @delete-clicked="deleteClients">

            <div class="not-found
            flex flex-col items-center justify-center
            p-6 bg-(--vt-c-black-soft) rounded-2xl" v-if="clientsArray.length === 0">
                <FontAwesomeIcon :icon="faSadCry" size="2x" />
                <h3 class="text-2xl">Could not display items.</h3>
            </div>

            <ListItem class="listed-item flex lfex-row p-4!" v-for="client in clientsArray" :key="client.id"
                :data="client" :selected="selectedClients.has(client.id)" @selected="handleSelection" />

        </ItemsList>
        <SubmitForm :title="'Client'" :url="'clients'" @form-submited="fetchClients" />
    </main>
</template>
