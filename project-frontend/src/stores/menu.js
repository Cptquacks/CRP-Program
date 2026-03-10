import { defineStore } from "pinia";

/*
    This should be used with side menu buttons and using
    the referenced routes as keys like /clients /providers and /relations

    Im sure there is a better way of doing this :/
*/

export const useMenuStore = defineStore('menuStore', {
    state: () => ({
        selected: '', // The selected menu referenced route
    })
})
