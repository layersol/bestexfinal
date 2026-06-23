<template>
  <div>
    <Header />
    <!-- <ModifySearch /> -->
    <FlightSeats />
    <Subscribe />
    <Footer />
  </div>
</template>

<script>
import Header from "./Header.vue";
import FlightSeats from "./Seats.vue";
import Subscribe from "./Subscribe.vue";
import Footer from "./Footer.vue";

export default {
  name: "FlightPage",
  components: { Header, FlightSeats, Subscribe, Footer },
};
</script>
