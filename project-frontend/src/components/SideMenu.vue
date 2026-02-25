<script setup>
import router from '@/router';
import { provide, ref, watch } from 'vue';

    const props = defineProps({
        modelValue: { type: String, default: ''},
    })

    const emit = defineEmits(['update:modelValue'])

    const selected = ref(props.modelValue)

    watch(() => props.modelValue, (newValue) => {
        selected.value = newValue
    })

    const selectedOption = (option) => {
        selected.value = option,
        emit('update:modelValue', option)
        router.push(option.toLowerCase())
    }

    provide('sideMenu', {
        selected,
        selectedOption
    })

</script>

<template>
    <div class="side-menu">
        <slot :selected="selected" :selectedOption="selectedOption"></slot>
    </div>
</template>