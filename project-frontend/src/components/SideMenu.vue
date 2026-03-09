<script setup>
import router from '@/router';
import { capitalize } from '@/utils/stringUtils';
import { onMounted, provide, ref, watch } from 'vue';


// Defining the base for the component
const props = defineProps({
    modelValue: { type: String, default: '' },
})
const emit = defineEmits(['update:modelValue'])


const selected = ref(props.modelValue.toLowerCase())

// Here we push the default selected route at the parent component
// So we can start at /clients
onMounted(() => {
    router.push(selected.value)
})

// when the model value changes we set the new model value into the component
// local scope
watch(() => props.modelValue, (newValue) => {
    selected.value = newValue
})


const selectedOption = (option) => {
    selected.value = option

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
        <slot :selected="capitalize(selected)" :selectedOption="selectedOption"></slot>
    </div>
</template>
