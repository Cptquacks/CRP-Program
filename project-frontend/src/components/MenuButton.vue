<script setup>
import { inject, computed } from 'vue';

const props = defineProps({
    label      : {type: String , default: ''},
    icon       : {type: String , default: null},
})

const sideMenu = inject('sideMenu', null)
const isSelected = computed(() => {
    return sideMenu ? sideMenu.selected.value === props.label : false
})

const handleSelection = () => {
    if (sideMenu) 
        sideMenu.selectedOption(props.label)
    else
        emit('onSelect', props.label)
}

const emit = defineEmits([
    'onSelect'
])

</script>

<template v-if="label.length != 0">
    <button 
        :class="`side-menu ${isSelected ? 'selected' : ''}`" 
        @click="handleSelection"
    >
        <FontAwesomeIcon 
            v-if="icon" 
            :icon="['fas', props.icon]" 
            size="lg" 
        />

        {{ props.label }}
    </button>
</template>