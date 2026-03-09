<script setup>
import { faStore, faUser } from '@fortawesome/free-solid-svg-icons';
import { FontAwesomeIcon } from '@fortawesome/vue-fontawesome';

const props = defineProps({
    data: {
        type: Object, default: () => { return { name: null, phone: null, email: null } }
    },
    provider: { type: Boolean, default: false },
    selected: { type: Boolean, default: false },
})

const emits = defineEmits([
    'selected'
])

const handleSelection = () => {
    emits('selected', props.data.id)
}

</script>

<template>
    <div :class="'listed-item ' + (props.selected ? 'selected ' : '') +
        'flex flex-row items-center gap-2 self-stretch! px-8 py-2'
        " @click="handleSelection">

        <FontAwesomeIcon :icon="(props.provider ? faStore : faUser)" size="2x" />
        <div class="flex flex-col">
            <h1 class="text-xl!">
                {{ props.data.name }}
            </h1>
            <p class="opacity-50">
                {{ props.data.email }}
            </p>
        </div>

    </div>
</template>
