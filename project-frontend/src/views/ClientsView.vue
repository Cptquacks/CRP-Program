<script setup>
import { onMounted, ref } from 'vue';
import axios from 'axios';

import ClientForm from '@/components/ClientForm.vue';
import ClientItem from '@/components/ClientItem.vue';
import ItemsList from '@/components/ItemsList.vue';
import { FontAwesomeIcon } from '@fortawesome/vue-fontawesome';
import { faSadCry } from '@fortawesome/free-solid-svg-icons';

const clientsArray = ref([])

const fetchClients = async () => {
    await axios.get('/clients')
        .then(res => clientsArray.value = res.data)
        .catch(error =>
            console.error('Error fetching clients:', error)
        )
}

onMounted(() => {
    fetchClients()
})

</script>

<template>
    <main class="flex flex-row justify-between w-max h-min!">
        <ItemsList class="flex-1 px-30! py-4">

            <div class="not-found
            flex flex-col items-center justify-center
            p-6 bg-(--vt-c-black-soft) rounded-2xl" v-if="clientsArray.length === 0">
                <FontAwesomeIcon :icon="faSadCry" size="2x" />
                <h3 class="text-2xl">Could not display items.</h3>
            </div>

            <ClientItem class="client-item flex lfex-row p-4!" v-for="client in clientsArray" :key="client.id"
                :name="client.name" :email="client.email" :phone="client.phone" />
        </ItemsList>
        <ClientForm @client-submited="fetchClients" />
    </main>
</template>
