<script setup>
import axios from 'axios';

import { faBriefcase, faEnvelope, faPhone, faUser } from '@fortawesome/free-solid-svg-icons';
import { FontAwesomeIcon } from '@fortawesome/vue-fontawesome';
import { ref } from 'vue';
import { useAlertStore } from '@/stores/alert';

const props = defineProps({
    title: { type: String, default: 'Not defined' },

    // to make a reusable component we can
    // pass the base URL to the form component
    url: { type: String, default: null },
})

const alertStore = useAlertStore()
const formData = ref({

    // and we can set some default values to reset later
    name: '',
    phone: '',
    email: '',
    area: '',
})

const submitForm = async () => {

    // We check for the existence of an entry with the same email key
    const clientData = await axios.get(`/${props.url}`).then(res => {
        return res.data.find(client => client.email === formData.value.email)
    })

    // Then if it exists we update the data on it
    if (clientData) {

        await axios.patch(`/${props.url}/${clientData.id}`, { ...formData.value, ...clientData })
            .then(res => {
                if (![200, 201].includes(res.status)) return

                // then if the response is OK (status code 200)
                // we emit an event for the frontend to update and
                // we reset the fields
                emits('form-submited')

                formData.value = {
                    name: '',
                    phone: '',
                    email: '',
                    area: '',
                }
            })
            .catch(error =>
                alertStore.showAlert(
                    'An error has ocurred when trying to post to target url:',
                    error,
                    'error'
                )
            )

        return
    }

    // We can post then, to the target url
    // the form data as JSON data
    await axios.post(`/${props.url}`, formData.value)
        .then(res => {
            if (![200, 201].includes(res.status)) return

            // then if the response is OK (status code 200)
            // we emit an event for the frontend to update and
            // we reset the fields
            emits('form-submited')

            formData.value = {
                name: '',
                phone: '',
                email: '',
                area: '',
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
    <form @submit.prevent="submitForm" class="flex flex-col bg-(--vt-c-black-soft) gap-2! h-min items-center shadow-sm">

        <h1 class="font-bold! text-2xl mb-1.5!">{{ props.title }} form</h1>

        <!--
        As the input fields are not reused in anywhere else
        i did not hessitated to create a new component for them
        YAGNI
        -->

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

        <div v-if="props.title.toLocaleLowerCase() === 'provider'" class="flex flex-row gap-1! items-center">

            <FontAwesomeIcon :icon="faBriefcase" size="xl" />
            <input v-model="formData.area" type="text" :placeholder="props.title + ' work field'" required>

        </div>

        <button class="normal rounded-2xl w-max! mt-1.5! px-10 py-0.5 font-semibold!" type="submit">
            Add new {{ props.title.toLocaleLowerCase() }}
        </button>
    </form>
</template>
