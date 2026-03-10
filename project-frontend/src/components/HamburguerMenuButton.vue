<script setup>
import { faBars } from '@fortawesome/free-solid-svg-icons';
import { FontAwesomeIcon } from '@fortawesome/vue-fontawesome';
import { ref } from 'vue';

const isSelected = ref(false)

const handleSelection = () => {
    isSelected.value = !isSelected.value
}

</script>

<template>
    <button
        :class="'navbar-item px-1.5 py-2 items-center justify-center rounded-full shadow-sm ' + (isSelected ? 'selected' : '')"
        @click="handleSelection">
        <FontAwesomeIcon :icon="faBars" id="icon" />
    </button>
</template>
