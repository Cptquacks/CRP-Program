<script setup>
import { useAlertStore } from '@/stores/alert';
import { faCheck, faCopy } from '@fortawesome/free-solid-svg-icons';
import { FontAwesomeIcon } from '@fortawesome/vue-fontawesome';
import { ref, watch } from 'vue';


const props = defineProps({
    visible: { type: Boolean, default: false },

    type: { type: String, default: null },
    title: { type: String, default: 'Dialog title' },
    body: { type: String, default: 'Empty' },
})

const alertStore = useAlertStore()

const dialogType = ref({
    icon: 'fa-ban',
    style: 'error'
})

const isCopied = ref(false)

const setType = (value) => {
    switch (value || props.type) {
        case 'error':
            dialogType.value = {
                icon: 'fa-ban',
                style: 'error'
            }
            break;

        case 'warn':
            dialogType.value = {
                icon: 'fa-exclamation-triangle',
                style: 'warn'
            }
            break;

        case 'info':
            dialogType.value = {
                icon: 'fa-exclamation',
                style: 'info'
            }
            break;


        default:
            dialogType.value = {
                icon: 'fa-ban',
                style: 'error'
            }
            break;
    }
}

const closeDialog = () => { alertStore.hideAlert() }

const handleCopy = async () => {
    await navigator.clipboard.writeText(props.body)
    isCopied.value = true
    setTimeout(() => { isCopied.value = false }, 1000)
}

watch(() => props.type, (newtype) => {
    if (!props.visible) return
    setType(newtype)
})

</script>

<template>
    <Teleport to="body">
        <section v-if="props.visible"
            class="fixed inset-0 flex bg-black/50 backdrop-blur-sm items-center justify-center">

            <dialog :class="'popup ' + dialogType.style +
                ' relative w-1/2 min-h-1/3 flex flex-col self-center' +
                ' gap-4 p-4 px-6 text-white rounded-lg'">

                <div class="flex flex-row items-center gap-1">
                    <FontAwesomeIcon :icon="dialogType.icon" size="2x" />
                    <h1 class="text-2xl font-bold!">{{ props.title }}</h1>
                </div>

                <p>
                    {{ props.body }}
                </p>

                <div class="absolute flex flex-row self-end bottom-0 my-2! gap-2">
                    <button class="px-1 rounded-sm">
                        <FontAwesomeIcon :icon="(isCopied ? faCheck : faCopy)" size="lg" @click="handleCopy" />
                    </button>
                    <button class="px-4 py-1 rounded-sm font-bold!" @click="closeDialog">Accept</button>
                </div>
            </dialog>

        </section>
    </Teleport>
</template>
