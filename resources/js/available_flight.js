import { createApp } from "vue";
// import SearchForm from "./components/web/SearchForm.vue"; // import component
import Availablepage from "./components/web/FlightPage.vue"; // import component
// ------------------------------
// Vue App Initialization
// ------------------------------
const app = createApp({});
// register component globally
// app.component("app-header", Header);
app.component("available-flight", Availablepage);
// app.component("app-footer", Footer);
// mount app
app.mount("#app");
