<template>
  <section class="booking-container">
gdgd
 
  </section>
</template>

<script>
import axios from "axios";

export default {
  name: "ViewTicket",
  data() {
    return {
      ticket: null,
    };
  },
  mounted() {
    this.fetchTicket();
  },
  methods: {
    async fetchTicket() {
      try {
        const response = await axios.get("/api/tickets/1");
        this.ticket = response.data;
      } catch (error) {
        console.error("Error fetching ticket:", error);
      }
    },
  },
};

</script>





};
</script>




