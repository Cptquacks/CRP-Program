<script setup>
import { faTrash } from '@fortawesome/free-solid-svg-icons';
import { FontAwesomeIcon } from '@fortawesome/vue-fontawesome';

const emits = defineEmits([
    'delete-clicked'
])

const handleDeletion = () => {
    emits('delete-clicked')
}

</script>

<template>
    <div class="flex flex-col gap-4 m-5!">
        <button class="trash-button self-end" @click="handleDeletion">
            <font-awesome-icon :icon="faTrash" size="lg" />
        </button>
        <slot></slot>
    </div>
</template>
