import { createApp } from "vue";
import Header from "./components/web/Header.vue"; // import component
import Home from "./components/web/Home.vue"; // import component
import Footer from "./components/web/Footer.vue"; // import component
import FlightList from "./components/web/Flight-List.vue"; // import component
const app = createApp({});

// register component globally flight-list-page

app.component("app-header", Header);
app.component("home-page", Home);
app.component("flight-list-page", FlightList);
app.component("app-footer", Footer);

// mount app
app.mount("#app");