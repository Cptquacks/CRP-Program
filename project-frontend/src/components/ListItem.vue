<script setup>
import { faCheck, faStore, faTimes, faUser } from '@fortawesome/free-solid-svg-icons';
import { FontAwesomeIcon } from '@fortawesome/vue-fontawesome';
import { ref } from 'vue';

const props = defineProps({
    data: {
        type: Object, default: () => { return { name: null, phone: null, email: null } }
    },
    providerID: { type: Number, default: null },

    provider: { type: Boolean, default: false },
    selected: { type: Boolean, default: false },
})

const relations = ref(props.data.pivot)

const emits = defineEmits([
    'item-selected'
])

const handleSelection = () => {
    emits('item-selected', props.data.id)
}
console.table(relations.value)
</script>

<template>
    <div :class="'listed-item ' + (props.selected ? 'selected ' : '') +
        'flex flex-row items-center gap-2 self-stretch! px-8 py-2 shadow-sm'
        " @click="handleSelection">

        <FontAwesomeIcon class="px-2" :icon="(props.provider ? faStore : faUser)" size="3x" />

        <div class="flex flex-col w-full!">

            <div class="flex flex-row justify-between items-end">
                <h1 class="text-xl! font-semibold!">
                    {{ props.data.name }}
                </h1>

                <p v-if="props.provider" class="opacity-50">
                    {{ props.data.area || 'No area designed' }}
                </p>
            </div>

            <div class="flex flex-col gap-0!">
                <p class="opacity-50">
                    {{ props.data.email }}
                </p>

                <p class="opacity-30 text-xs">
                    {{ props.data.phone }}
                </p>
            </div>

        </div>

        <FontAwesomeIcon v-if="props.providerID" class="px-2" :icon="(relations.isActive ? faCheck : faTimes)"
            size="2x" />

    </div>
</template>
