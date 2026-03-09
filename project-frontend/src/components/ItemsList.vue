<script setup>
import { faTrash } from '@fortawesome/free-solid-svg-icons';
import { FontAwesomeIcon } from '@fortawesome/vue-fontawesome';

const props = defineProps({
    title: { type: String, default: 'List' }
})

const emits = defineEmits([
    'delete-clicked'
])

const handleDeletion = () => {
    emits('delete-clicked')
}

</script>

<template>
    <div class="flex flex-col gap-4 m-5!">
        <div class="flex flex-row justify-between items-end!">
            <h3 class="font-bold! text-2xl">
                {{ props.title }}
            </h3>
            <button class="trash-button" @click="handleDeletion">
                <font-awesome-icon :icon="faTrash" size="lg" />
            </button>
        </div>
        <slot></slot>
    </div>
</template>
