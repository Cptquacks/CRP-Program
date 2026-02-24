<script setup>
import { ref } from 'vue';
import MenuButton from './components/MenuButton.vue';
import SideMenu from './components/SideMenu.vue';
import TopBar from './components/TopBar.vue';

const selectedOption = ref('Clients')
</script>

<template class="flex flex-col">
    <TopBar/>
    <div class="flex flex-row w-full h-full">

        <SideMenu 
            class="flex-[.23] flex flex-col! justify-start items-start bg-(--color-background-soft)"
            v-model="selectedOption"
        >
            <MenuButton icon="user" label="Clients" />
            <MenuButton icon="store" label="Providers" />
            <MenuButton icon="handshake-simple" label="Relations" />
        </SideMenu>

        <main class="flex-1">
            <p>aaa</p>
        </main>
    </div>

</template>
