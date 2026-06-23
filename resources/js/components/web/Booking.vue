<template>
  <div>
	
    <Header />

    <Passengers />
    <Subscribe />
    <Footer />
  </div>
</template>

<script>
import Header from "./Header.vue";
import Passengers from "./Passengers.vue";
import Subscribe from "./Subscribe.vue";
import Footer from "./Footer.vue";
// , Hero, SearchForm, Deals, Subscribe, Footer
export default {
  name: "Booking",
  components: { Header, Passengers, Subscribe, Footer }
};
</script>
