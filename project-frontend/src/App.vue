<script setup>

import { onMounted, ref } from 'vue';
import { useAlertStore } from './stores/alert';
import axios from 'axios';

import MenuButton from './components/MenuButton.vue';
import SideMenu from './components/SideMenu.vue';
import TopBar from './components/TopBar.vue';
import PopUpDialog from './components/PopUpDialog.vue';
import { useMenuStore } from './stores/menu';

axios.defaults.baseURL = import.meta.env.VITE_API_URL;

const alertStore = useAlertStore()
const menuStore = useMenuStore()

const menuButtons = [
    { label: 'clients', icon: 'user' },
    { label: 'providers', icon: 'store' },
    { label: 'relations', icon: 'handshake-simple' },
]
const selectedOption = ref('clients')

onMounted(() => {
    menuStore.selected = selectedOption.value
})
</script>

<template class="flex flex-col">

    <TopBar />

    <div class="flex flex-row w-full h-full">

        <SideMenu class="flex-[.23] flex flex-col! justify-start items-start bg-(--color-background-soft)"
            v-model="selectedOption">

            <MenuButton v-for="button in menuButtons" :key="button.label" :icon="button.icon" :label="button.label" />

        </SideMenu>

        <RouterView class="flex-1" />
    </div>

    <PopUpDialog :visible="alertStore.visible" :type="alertStore.type" :title="alertStore.title"
        :body="alertStore.message" />
</template>
