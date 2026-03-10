<script setup>
import { faBell } from '@fortawesome/free-solid-svg-icons';
import { FontAwesomeIcon } from '@fortawesome/vue-fontawesome';
import { ref } from 'vue';

/*
    I swear i was going to do something with this component
    but it does nothing XDDDDDDDDDDDDDDDD
*/

const notifications = ref(0)
const isSelected = ref(false)

const handleSelection = () => {
    isSelected.value = !isSelected.value
}

</script>

<template>
    <button :class="'notification-bell ' + (isSelected ? 'selected' : '')" @click="handleSelection">
        <FontAwesomeIcon :icon="faBell" id="icon" />
        <p id="counter" v-if="notifications.valueOf() != 0">{{ notifications > 9 ? '+' :
            notifications }}</p>
    </button>
</template>
