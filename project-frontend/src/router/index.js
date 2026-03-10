import App from '@/App.vue'
import ClientsView from '@/views/ClientsView.vue'
import ProvidersView from '@/views/ProvidersView.vue'
import RelationsView from '@/views/RelationsView.vue'
import { createRouter, createWebHistory } from 'vue-router'

const router = createRouter({
    history: createWebHistory(import.meta.env.BASE_URL),
    routes: [
        {
            path: '/clients',
            name: 'Clients',
            component: ClientsView,
        },
        {
            path: '/providers',
            name: 'Providers',
            component: ProvidersView,
        },
        {
            path: '/relations',
            name: 'Relations',
            component: RelationsView,
        },
    ],
})

export default router
