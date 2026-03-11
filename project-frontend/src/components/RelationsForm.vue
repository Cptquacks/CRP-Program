<script setup>
import { useAlertStore } from '@/stores/alert';
import { faArrowRight } from '@fortawesome/free-solid-svg-icons';
import { FontAwesomeIcon } from '@fortawesome/vue-fontawesome';
import axios from 'axios';
import { onMounted, ref } from 'vue';


const alertStore = useAlertStore()

// default data
const formData = ref({
    providerKey: null,
    clientKey: null,
    startDate: new Date(),
    isActive: true,
})

// we should have this two data arrays
// to fetch the names and data to create a new relation
const clientsArray = ref([])
const providersArray = ref([])


const fetchData = async () => {

    /*
        as the function name intends
        this piece of code fetchs
        the backend data for the relation form
     */

    await axios.get('/clients')
        .then(res => clientsArray.value = res.data)
        .catch(error =>
            alertStore.showAlert(
                'An error has ocurred while fetching clients:',
                error,
                'error'
            )
        )

    await axios.get('/providers')
        .then(res => providersArray.value = res.data)
        .catch(error =>
            alertStore.showAlert(
                'An error has ocurred while fetching providers:',
                error,
                'error'
            )
        )
}

const submitForm = async () => {

    // we should check none of them is null or undefined
    // as JS docs say "a !variable instruction is the checking of at least 3 states [false, null, undefined]"
    if (!formData.value.providerKey || !formData.value.clientKey) return;

    // then we check if the relation alredy exists
    const clientData = await axios.get(`/providers/${formData.value.providerKey}`)
        .then(res => {
            return res.data.clients.filter(
                client => client.id === formData.value.clientKey
            )
        })

    // if the relation exists
    if (clientData.length !== 0) {

        // we patch the relation with the new data from the request
        await axios.patch(`/clients/${formData.value.clientKey}/providers`, {
            'providerID': formData.value.providerKey,
            'startDate': formData.value.startDate || new Date(),
            'isActive': formData.value.isActive
        })
            .then(res => {
                if (![200, 201].includes(res.status)) return

                // then set the defaults again
                fetchData()
                emits('form-submited')

                formData.value = {
                    clientKey: null,
                    providerKey: null,
                    startDate: new Date(),
                    isActive: true,
                }
            })
        return
    }



    // and then we can post to the api route for creating
    // as new relation where we get the client data with
    // an URL parameter and the provider with the request
    await axios.post(`/clients/${formData.value.clientKey}/providers`, {
        'providerID': formData.value.providerKey,
        'startDate': formData.value.startDate || new Date(),
        'isActive': formData.value.isActive
    })
        .then(res => {
            if (![200, 201].includes(res.status)) return;

            // if the response was 200 (OK) then we fetch
            // again the data to update the form, emit an
            // event and set the defaults as null on the form fields
            fetchData()
            emits('form-submited')

            formData.value = {
                clientKey: null,
                providerKey: null,
                startDate: new Date(),
                isActive: true,
            }
        })
        .catch(error => {
            if (error.status === 409) {
                alertStore.showAlert(
                    'This relation was alredy created:',
                    error,
                    'warn'
                )
                return
            }
            alertStore.showAlert(
                'An error has ocurred while creating client relations:',
                error,
                'error'
            )
        }
        )
}

onMounted(() => {
    fetchData()
})

const emits = defineEmits([
    'form-submited'
])

</script>

<template>
    <form @submit.prevent="submitForm" class="flex flex-col bg-(--vt-c-black-soft) gap-3! h-min items-center shadow-sm">

        <h1 class="font-bold! text-2xl mb-1.5!">Relations form</h1>

        <div class="flex flex-row justify-between items-center self-stretch">

            <!--
            See, those two option elements with a v-for statement are just
            loops that iterate over the request to create each option based
            on a real data piece
            -->

            <select v-model="formData.clientKey" name="relations" id="relations-panel">

                <option :value="null">None</option>
                <option v-for="client in clientsArray" :key="client.id" :value="client.id">
                    {{ client.name }}
                </option>

            </select>

            <FontAwesomeIcon :icon="faArrowRight" size="1x" />

            <select v-model="formData.providerKey" name="relations" id="relations-panel">

                <option :value="null">None</option>
                <option v-for="provider in providersArray" :key="provider.id" :value="provider.id">
                    {{ provider.name }}
                </option>

            </select>

        </div>

        <div class="flex w-full items-center justify-center">
            <input v-model="formData.startDate" type="date" placeholder="Starting date">
        </div>

        <div class="flex w-full items-center justify-center gap-2">
            <input v-model="formData.isActive" type="checkbox">
            <p class="font-bold!">Active relation</p>
        </div>

        <button class="normal rounded-full px-8 py-0.5 font-bold!">
            Create new relation
        </button>

    </form>
</template>
