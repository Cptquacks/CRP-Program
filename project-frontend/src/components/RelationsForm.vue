<script setup>
import { useAlertStore } from '@/stores/alert';
import { faArrowRight } from '@fortawesome/free-solid-svg-icons';
import { FontAwesomeIcon } from '@fortawesome/vue-fontawesome';
import axios from 'axios';
import { onMounted, ref } from 'vue';


const alertStore = useAlertStore()
const formData = ref({
    providerKey: null,
    clientKey: null,
})

const clientsArray = ref([])
const providersArray = ref([])


const fetchData = async () => {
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

const submitForm = () => {
    if (!formData.value.providerKey || !formData.value.clientKey) return;

    axios.post(`/clients/${formData.value.clientKey}/providers`, {
        'providerID': formData.value.providerKey,
        'startDate': new Date(),
        'isActive': true
    })
        .then(res => {
            if (res.status !== 200) {
                console.error(res)
            }
            fetchData()
            emits('form-submited')
            formData.value = {
                clientKey: null,
                providerKey: null,
            }
        })
        .catch(error =>
            alertStore.showAlert(
                'An error has ocurred while creating client relations:',
                error,
                'error'
            )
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
    <form @submit.prevent="submitForm" class="flex flex-col bg-(--vt-c-black-soft) gap-3! h-min items-center">
        <h1 class="font-bold! text-2xl mb-1.5!">Relations form</h1>

        <div class="flex flex-row justify-between items-center self-stretch">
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

        <button class="normal rounded-full px-8 py-0.5 font-bold!">Create new relation</button>
    </form>
</template>
