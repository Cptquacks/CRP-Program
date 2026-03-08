<script setup>
import { faUser } from '@fortawesome/free-solid-svg-icons';
import { FontAwesomeIcon } from '@fortawesome/vue-fontawesome';

const props = defineProps({
    name: { type: String, default: 'Client' },
    phone: { type: Number, default: null },
    email: { type: String, default: null },
})

</script>

<template>
    <div :class="'client-item' +
        'flex flex-row items-center gap-2 self-stretch! px-8 py-2'
        " @click="handleSelection">

        <FontAwesomeIcon :icon="faUser" size="2x" />
        <h1 class="text-xl!">
            {{ props.name }}
        </h1>

    </div>
</template>
