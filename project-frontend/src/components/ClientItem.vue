<script setup>
import { faUser } from '@fortawesome/free-solid-svg-icons';
import { FontAwesomeIcon } from '@fortawesome/vue-fontawesome';
import { ref } from 'vue';


const isSelected = ref(false);

const handleSelection = () => {
    isSelected.value = !isSelected.value.valueOf()
}

</script>

<template>
    <div 
        :class="
        'client-item ' + (isSelected.valueOf() ? 'selected' : '' ) +
        ' flex flex-row items-center gap-2 self-stretch! px-8 py-2'
        "
        @click="handleSelection"
    >
        <FontAwesomeIcon :icon="faUser" size="2x"/>
        <h1 class="text-xl!">
            Client
        </h1>
    </div>
</template>