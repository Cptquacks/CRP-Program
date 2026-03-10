<script setup>
import axios from 'axios';

import { faEnvelope, faPhone, faUser } from '@fortawesome/free-solid-svg-icons';
import { FontAwesomeIcon } from '@fortawesome/vue-fontawesome';
import { ref } from 'vue';
import { useAlertStore } from '@/stores/alert';

const props = defineProps({
    title: { type: String, default: 'Not defined' },
    url: { type: String, default: null },
})

const alertStore = useAlertStore()
const formData = ref({
    name: '',
    phone: '',
    email: '',
})

const submitForm = async () => {
    await axios.post(`/${props.url}`, formData.value)
        .then(res => {
            console.table(res.data)
            emits('form-submited')

            formData.value = {
                name: '',
                phone: '',
                email: '',
            }
        })
        .catch(error =>
            alertStore.showAlert(
                'An error has ocurred when trying to post to target url:',
                error,
                'error'
            )
        )
}

const emits = defineEmits([
    'form-submited'
])

</script>
<template>
    <form @submit.prevent="submitForm" class="flex flex-col bg-(--vt-c-black-soft) gap-2! h-min items-center">
        <h1 class="font-bold! text-2xl mb-1.5!">{{ props.title }} form</h1>

        <div class="flex flex-row gap-1! items-center">
            <FontAwesomeIcon :icon="faUser" size="xl" />
            <input v-model="formData.name" type="text" :placeholder="props.title + ' name'" required>
        </div>

        <div class="flex flex-row gap-1! items-center">
            <FontAwesomeIcon :icon="faEnvelope" size="xl" />
            <input v-model="formData.email" type="email" :placeholder="props.title + ' email'" required>
        </div>

        <div class="flex flex-row gap-1! items-center">
            <FontAwesomeIcon :icon="faPhone" size="xl" />
            <input v-model="formData.phone" type="tel" :placeholder="props.title + ' phone'" required>
        </div>

        <button class="normal rounded-2xl w-max! mt-1.5! px-10 py-0.5 font-semibold!" type="submit">
            Add new {{ props.title.toLocaleLowerCase() }}
        </button>
    </form>
</template>
