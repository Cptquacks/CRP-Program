<script setup>
import { faArrowsDownToPeople, faEllipsisH, faMinus, faStore, faTrash } from '@fortawesome/free-solid-svg-icons';
import { FontAwesomeIcon } from '@fortawesome/vue-fontawesome';
import { ref } from 'vue';
import ListItem from './ListItem.vue';


const props = defineProps({
    data: {
        type: Object, default: () => { return { name: null, phone: null, email: null } }
    },
})

const relationsSelected = ref(new Set())
const relationsExpanded = ref(false)

const handleExpand = () => {
    relationsExpanded.value = !relationsExpanded.value
}

const handleSelection = (id) => {
    if (relationsSelected.value.has(id)) {
        relationsSelected.value.delete(id)
        return
    }
    relationsSelected.value.add(id)
}

const handleDeletion = () => {
    emits('delete-relations', props.data.id, relationsSelected.value)
}

const emits = defineEmits([
    'delete-relations'
])

</script>
<template>
    <div :class="'relation-item ' + 'flex flex-col items-start gap-2 self-stretch! px-4 py-2'">

        <div class="flex flex-row items-center gap-3">

            <FontAwesomeIcon :icon="faStore" size="2x" />

            <div class="flex flex-col">
                <h1 class="text-xl!">
                    {{ props.data.name }}
                </h1>
                <p class="opacity-50">
                    {{ props.data.email }}
                </p>
            </div>

        </div>
        <hr class="separator">
        <div class="flex flex-col self-stretch">
            <div class="flex flex-row items-center px-1 justify-between">

                <div class="flex flex-row items-center gap-1 justify-between">
                    <FontAwesomeIcon :icon="faArrowsDownToPeople" size="sm" />
                    <p class="opacity-50">Relations: {{ props.data.clients.length }}</p>
                </div>

                <button v-if="props.data.clients.length !== 0" class="normal rounded-full p-1" @click="handleExpand">
                    <FontAwesomeIcon :icon="(relationsExpanded ? faMinus : faEllipsisH)" size="lg" />
                </button>

            </div>

            <div v-if="relationsExpanded" class="flex flex-col self-stretch mt-4! gap-1">
                <ListItem class="listed-item flex flex-row p-4!" v-for="client in props.data.clients" :key="client.id"
                    :data="client" :selected="relationsSelected.has(client.id)" @selected="handleSelection" />

                <button class="trash-button self-end mt-4!" @click="handleDeletion">
                    <FontAwesomeIcon :icon="faTrash" size="xl" />
                </button>
            </div>
        </div>

    </div>
</template>
