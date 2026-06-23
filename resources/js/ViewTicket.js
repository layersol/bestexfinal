import { createApp } from "vue";
// import SearchForm from "./components/web/SearchForm.vue"; // import component
import PrintTicket from "./components/web/PrintTicket.vue"; // import component
// ------------------------------
// Vue App Initialization
// ------------------------------
const app = createApp({});
// register component globally
// app.component("app-header", Header);
app.component("PrintTicket", PrintTicket);
// app.component("app-footer", Footer);
// mount app
app.mount("#app");
