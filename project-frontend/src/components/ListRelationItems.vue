<script setup>
import { faArrowsDownToPeople, faEllipsisH, faStore } from '@fortawesome/free-solid-svg-icons';
import { FontAwesomeIcon } from '@fortawesome/vue-fontawesome';


const props = defineProps({
    data: {
        type: Object, default: () => { return { name: null, phone: null, email: null } }
    },
})

</script>
<template>
    <div :class="'listed-item ' + 'flex flex-col items-start gap-2 self-stretch! px-4 py-2'">

        <div class="flex flex-row items-center gap-3">

            <FontAwesomeIcon :icon="faStore" size="2x" />

            <div class="flex flex-col">
                <h1 class="text-xl!">
                    {{ props.data.name }}
                </h1>
                <p class="opacity-50">
                    {{ props.data.email }}
                </p>
            </div>

        </div>
        <hr class="separator">
        <div class="flex flex-col self-stretch">
            <div class="flex flex-row items-center px-1 justify-between">
                <div class="flex flex-row items-center gap-1 justify-between">
                    <FontAwesomeIcon :icon="faArrowsDownToPeople" size="sm" />
                    <p class="opacity-50">Relations: {{ props.data.clients.length }}</p>
                </div>

                <button class="normal rounded-full p-1">
                    <FontAwesomeIcon :icon="faEllipsisH" size="lg" />
                </button>
            </div>
        </div>

    </div>
</template>
