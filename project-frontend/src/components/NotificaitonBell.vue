<script setup>
import { faBell } from '@fortawesome/free-solid-svg-icons';
import { FontAwesomeIcon } from '@fortawesome/vue-fontawesome';
import { ref } from 'vue';

const notifications = ref(0)
const isSelected = ref(false)

const handleSelection = () => {
    isSelected.value = !isSelected.value.valueOf()
}

</script>

<template>
    <button :class="'notification-bell ' + (isSelected.valueOf() ? 'selected' : '')" @click="handleSelection">
        <FontAwesomeIcon :icon="faBell" id="icon"/>
        <p id="counter" v-if="notifications.valueOf() != 0">{{ notifications.valueOf() > 9 ? '+' : notifications.valueOf() }}</p>
    </button>
</template>