<script setup>
import { ref } from 'vue';
import axios from 'axios';

import MenuButton from './components/MenuButton.vue';
import SideMenu from './components/SideMenu.vue';
import TopBar from './components/TopBar.vue';

axios.defaults.baseURL = import.meta.env.VITE_API_URL;
const selectedOption = ref('Clients')

</script>

<template class="flex flex-col">
    <TopBar />
    <div class="flex flex-row w-full h-full">

        <SideMenu class="flex-[.23] flex flex-col! justify-start items-start bg-(--color-background-soft)"
            v-model="selectedOption">
            <MenuButton icon="user" label="Clients" />
            <MenuButton icon="store" label="Providers" />
            <MenuButton icon="handshake-simple" label="Relations" />
        </SideMenu>

        <RouterView class="flex-1" />
    </div>

</template>
