<script setup>
import axios from 'axios';

import { faEnvelope, faPhone, faUser } from '@fortawesome/free-solid-svg-icons';
import { FontAwesomeIcon } from '@fortawesome/vue-fontawesome';
import { ref } from 'vue';

const formData = ref({
    name: '',
    phone: '',
    email: '',
})

const submitClient = async () => {
    await axios.post('/clients', formData.value)
        .then(res => {
            console.table(res.data)
            emits('client-submited')

            formData.value = {
                name: '',
                phone: '',
                email: '',
            }
        })
        .catch(error =>
            console.error('An error ocurred when POST to /clients:' + error)
        )
}

const emits = defineEmits([
    'client-submited'
])

</script>
<template>
    <form @submit.prevent="submitClient" class="
        client-form
        flex flex-col bg-(--vt-c-black-soft) gap-2! h-min items-center
        ">
        <p class="font-bold! text-2xl mb-1.5!">Client form</p>
        <div class="flex flex-row gap-1! items-center">
            <FontAwesomeIcon :icon="faUser" size="xl" />
            <input v-model="formData.name" type="text" placeholder="Client name" required>
        </div>

        <div class="flex flex-row gap-1! items-center">
            <FontAwesomeIcon :icon="faEnvelope" size="xl" />
            <input v-model="formData.email" type="email" placeholder="Client email" required>
        </div>

        <div class="flex flex-row gap-1! items-center">
            <FontAwesomeIcon :icon="faPhone" size="xl" />
            <input v-model="formData.phone" type="tel" placeholder="Client phone" required>
        </div>

        <button class="normal rounded-2xl w-max! mt-1.5! px-10 py-0.5 font-semibold!" type="submit">
            Add new client
        </button>
    </form>
</template>
