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

// The fetch request below should store all the client
// requested data here on clientsArray

// Meanwhile selectedClients is used to store the ID
// of the selected client element to use with the
// delete button of itemsList
const clientsArray = ref([])
const selectedClients = ref(new Set())

const handleSelection = (id) => {
    // similar piece of code and with explanation
    // can be found on the components folder

    // nevermind this only checks if the id is in the list,
    // if it is, it is deleted, so it will not be selected to deletion
    if (selectedClients.value.has(id)) {
        selectedClients.value.delete(id)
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
    // we should check for at least one ID on the list
    // we won't make a garbage request
    if (selectedClients.value.length === 0) return;

    selectedClients.value.forEach(async client => {

        // then we iterate over the array to delete element by element
        // the selected clients
        await axios.delete(`/clients/${client}`)
            .then(res => {
                if (![200, 201].includes(res.status)) return;

                fetchClients() // if the response is ok we update the frontend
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
    <main class="flex flex-row justify-between w-max h-min">

        <ItemsList class="flex-1 px-30 py-4" title="Clients" @delete-clicked="deleteClients">

            <div class="not-found
            flex flex-col items-center justify-center
            p-6 bg-(--vt-c-black-soft) rounded-2xl" v-if="clientsArray.length === 0">

                <FontAwesomeIcon :icon="faSadCry" size="2x" />
                <h3 class="text-2xl">Could not display items.</h3>

            </div>

            <!--
            For clarification. Here we generate a list of clients (in case of ProvidersView, providers)
            with a similar loop that we discussed in the ListRelationItem component
            -->
            <ListItem class="listed-item flex lfex-row p-4!" v-for="client in clientsArray" :key="client.id"
                :data="client" :selected="selectedClients.has(client.id)" @item-selected="handleSelection" />

        </ItemsList>

        <SubmitForm :title="'Client'" :url="'clients'" @form-submited="fetchClients" />

    </main>
</template>
