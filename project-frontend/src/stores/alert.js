import { defineStore } from "pinia";

/*
    This store is used for triggering globally the PopUpDialogComponent
*/

export const useAlertStore = defineStore('alertStore', {
    state: () => ({
        visible: false,
        title: '',
        message: '',
        type: 'error', // Available types [error, warn, info]
    }),

    actions: {

        showAlert(title, message, type = 'error') {
            this.title = title
            this.message = message

            this.type = type
            this.visible = true
        },

        hideAlert() {
            this.visible = false
        }
    }
})
