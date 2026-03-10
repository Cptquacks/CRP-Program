<script setup>
import router from '@/router';
import { useMenuStore } from '@/stores/menu';
import { capitalize } from '@/utils/stringUtils';
import { FontAwesomeIcon } from '@fortawesome/vue-fontawesome';
import { storeToRefs } from 'pinia';
import { onMounted, ref, watch } from 'vue';

const props = defineProps({
    label: { type: String, default: '' },
    icon: { type: String, default: null }, // you can dynamically asign the icon
})

const menuStore = useMenuStore()
const { selected } = storeToRefs(menuStore)

const isSelected = ref(false)

const handleSelection = () => {
    menuStore.selected = props.label
}

watch(selected, (newSelection) => {
    isSelected.value = (newSelection === props.label)
    router.push(newSelection)
})

onMounted(() => {
    isSelected.value = (menuStore.selected === props.label)
})

</script>

<template v-if="label.length != 0">

    <button :class="`side-menu ${isSelected ? 'selected' : ''}`" @click="handleSelection">

        <FontAwesomeIcon v-if="icon" :icon="['fas', props.icon]" size="lg" />

        {{ capitalize(props.label) }}
    </button>
</template>
