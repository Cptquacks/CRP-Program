<script setup>
import { faArrowsDownToPeople, faEllipsisH, faMinus, faStore, faTrash } from '@fortawesome/free-solid-svg-icons';
import { FontAwesomeIcon } from '@fortawesome/vue-fontawesome';
import { computed, ref } from 'vue';
import ListItem from './ListItem.vue';


const props = defineProps({
    data: {
        type: Object, default: () => {
            return {
                // This default data is intended
                // to previsualize the backend response

                name: null,
                phone: null,
                email: null,
                clients: []
            }
        }
    },
})

const relations = computed(() => props.data.clients)
// This is a set of client ids
// which we store for later deletion
// request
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

    // else we can
    relationsSelected.value.add(id)
}

const handleDeletion = () => {
    if (relations.value.size === 0 && relationsExpanded)
        handleExpand()


    emits(
        'delete-relations',     // Event name
        props.data.id,          // Selected object id
        relationsSelected.value // Relations list
    )
}

const emits = defineEmits([
    'delete-relations'
])

</script>
<template>
    <div class="relation-item
    flex flex-col items-start gap-2 self-stretch! px-4 py-2 shadow-sm">

        <div class="flex flex-row items-center w-full! gap-3">

            <FontAwesomeIcon class="px-1" :icon="faStore" size="2x" />

            <div class="flex w-full flex-col">

                <div class="flex flex-row justify-between self-stretch items-start">

                    <h1 class="text-xl!">
                        {{ props.data.name }}
                    </h1>

                    <p class="opacity-50">
                        {{ props.data.area || 'No area designed' }}
                    </p>
                </div>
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
                    <p class="opacity-50">Relations: {{ relations.length }}</p>

                </div>

                <button v-if="relations.length !== 0" class="normal rounded-full p-1" @click="handleExpand">
                    <FontAwesomeIcon :icon="(relationsExpanded ? faMinus : faEllipsisH)" size="lg" />
                </button>

            </div>

            <div v-if="relationsExpanded && relations.length !== 0" class="flex flex-col self-stretch mt-4! gap-1">

                <ListItem class="listed-item flex flex-row p-4!" v-for="client in relations" :key="client.id"
                    :data="client" :selected="relationsSelected.has(client.id)" :providerID="props.data.id"
                    @item-selected="handleSelection" />

                <button class="trash-button self-end mt-4!" @click="handleDeletion">
                    <FontAwesomeIcon :icon="faTrash" size="xl" />
                </button>

            </div>

        </div>

    </div>
</template>
