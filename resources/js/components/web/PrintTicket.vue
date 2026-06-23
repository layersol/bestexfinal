<template>
  <div>
	
    <Header />

    <ViewTicket />
    <Subscribe />
    <Footer />
  </div>
</template>

<script>
import Header from "./Header.vue";
import ViewTicket from "./ViewTicket.vue";
import Subscribe from "./Subscribe.vue";
import Footer from "./Footer.vue";
// , Hero, SearchForm, Deals, Subscribe, Footer
export default {
  name: "PrintTicket",
  components: { Header, ViewTicket, Subscribe, Footer }
};
</script>
