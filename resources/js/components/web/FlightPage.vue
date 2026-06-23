<template>
  <div>
	
    <Header />
  <ModifySearch />
    <FlightPrices />
    <Subscribe />
    <Footer />
  </div>
</template>

<script>
import Header from "./Header.vue";
import FlightPrices from "./FlightPrices.vue";
import ModifySearch from "./ModifySearch.vue";
import Subscribe from "./Subscribe.vue";
import Footer from "./Footer.vue";
// , Hero, SearchForm, Deals, Subscribe, Footer
export default {
  name: "FlightPage",
  components: { Header,FlightPrices,Subscribe,ModifySearch,Footer }
};
</script>
