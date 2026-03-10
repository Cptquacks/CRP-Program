import { defineStore } from "pinia";

export const useAlertStore = defineStore('alertStore', {
    state: () => ({
        visible: false,
        title: '',
        message: '',
        type: 'error',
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
