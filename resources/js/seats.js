import { createApp } from 'vue'
import AvailableSeat from './components/AvailableSeat.vue'

const app = createApp({})
app.component('available-seat', AvailableSeat)
app.mount('#app')