<script setup>
import { faCheck, faStore, faTimes, faUser } from '@fortawesome/free-solid-svg-icons';
import { FontAwesomeIcon } from '@fortawesome/vue-fontawesome';
import { computed } from 'vue';

const props = defineProps({
    data: {
        type: Object, default: () => { return { name: null, phone: null, email: null } }
    },
    providerID: { type: Number, default: null },

    provider: { type: Boolean, default: false },
    selected: { type: Boolean, default: false },
})

const relations = computed(() => props.data.pivot)

const emits = defineEmits([
    'item-selected'
])

const handleSelection = () => {
    emits('item-selected', props.data.id)
}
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

        <div v-if="props.providerID" class="flex flex-col gap-2">
            <p class="flex flex-row items-center opacity-50">
                Active
                <FontAwesomeIcon class="px-1" :icon="(relations.isActive ? faCheck : faTimes)" size="sm" />
            </p>

            <p class="flex flex-col items-center justify-center text-xs opacity-30">
                Started at
                {{ relations.startDate.split('T')[0].split('-').join(' - ') }}
            </p>

        </div>

    </div>
</template>
