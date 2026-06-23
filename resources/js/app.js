import { createApp } from "vue";
import Home from "./components/web/Home.vue"; // import component
import Availablepage from "./components/web/FlightPage.vue"; // import component
import Booking from "./components/web/Booking.vue"; // import component
import ViewTicket from "./components/web/ViewTicket.vue";
import AvailableSeat from './components/web/AvailableSeat.vue'
// ------------------------------
// Vue App Initialization
// ------------------------------
const app = createApp({});
// register component globally
// app.component("app-header", Header);
    app.component("home-page", Home);
    app.component("available-flight", Availablepage);
    app.component("Booking", Booking);
    app.component("view-ticket", ViewTicket);
    app.component('available-seat', AvailableSeat);
// app.component("app-footer", Footer);
// mount app
app.mount("#app");
