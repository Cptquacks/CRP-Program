<script setup>
import { faUser } from '@fortawesome/free-solid-svg-icons';
import { FontAwesomeIcon } from '@fortawesome/vue-fontawesome';

const props = defineProps({
    client: {
        type: Object, default: () => { return { name: null, phone: null, email: null } }
    },
    selected: { type: Boolean, default: false },
})

const emits = defineEmits([
    'selected'
])

const handleSelection = () => {
    emits('selected', props.client.id)
}

</script>

<template>
    <div :class="'client-item ' + (props.selected ? 'selected ' : '') +
        'flex flex-row items-center gap-2 self-stretch! px-8 py-2'
        " @click="handleSelection">

        <FontAwesomeIcon :icon="faUser" size="2x" />
        <div class="flex flex-col">
            <h1 class="text-xl!">
                {{ props.client.name }}
            </h1>
            <p class="opacity-50">
                {{ props.client.email }}
            </p>
        </div>

    </div>
</template>
