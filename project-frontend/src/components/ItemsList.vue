<script setup>
import { faTrash } from '@fortawesome/free-solid-svg-icons';
import { FontAwesomeIcon } from '@fortawesome/vue-fontawesome';

const props = defineProps({
    title: { type: String, default: 'List' },
    trashCan: { type: Boolean, default: true }
})

const emits = defineEmits([
    'delete-clicked'
])

const handleDeletion = () => {
    emits('delete-clicked')
}

</script>

<template>
    <div class="flex flex-col gap-4 m-5">

        <div class="flex flex-row justify-between items-end!">

            <h3 class="font-bold! text-2xl">
                {{ props.title }}
            </h3>

            <button class="trash-button shadow-sm" @click="handleDeletion" v-if="trashCan">
                <font-awesome-icon :icon="faTrash" size="lg" />
            </button>

        </div>

        <slot></slot>
    </div>
</template>
