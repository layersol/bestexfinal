<template>
  <div>
	
    <Header />
    <Hero>
      <SearchForm />
    </Hero>
    <Deals />
    <Subscribe />
    <Footer />
  </div>
</template>

<script>
import Header from "./Header.vue";
import Hero from "./Hero.vue";
import SearchForm from "./SearchForm.vue";
import Deals from "./Deals.vue";
import Subscribe from "./Subscribe.vue";
import Footer from "./Footer.vue";
// , Hero, SearchForm, Deals, Subscribe, Footer
export default {
  name: "home-page",
  components: { Header,Hero,SearchForm,Deals,Subscribe, Footer }
};
</script>
