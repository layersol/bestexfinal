<template>
  <section class="listing-container">
    <div v-if="loading" class="loader">
      <div class="spinner"></div>
      <p>Fetching best flights for you...</p>
    </div>

    <div v-else>
      <h2>Available Flights</h2>
      <div v-if="flights.length === 0">
        <p>No flights found.</p>
      </div>

      <div v-for="(flight, index) in flights" :key="index" class="flight-card">
        <h3>{{ flight.itineraries[0].segments[0].carrierCode }} - {{ flight.price.total }} {{ flight.price.currency }}</h3>
        <p>
          From: {{ flight.itineraries[0].segments[0].departure.iataCode }}
          → To: {{ flight.itineraries[0].segments.at(-1).arrival.iataCode }}
        </p>
        <p>Duration: {{ flight.itineraries[0].duration }}</p>
      </div>
    </div>
  </section>
</template>

<script>
import axios from "axios";

export default {
  name: "Listing",
  data() {
    return {
      flights: [],
      loading: true,
    };
  },
  async mounted() {
    // Get from localStorage
    const params = JSON.parse(localStorage.getItem("flightSearchParams"));

    try {
      const response = await axios.get("/api/amadeus/search-flights", {
        params,
      });

      this.flights = response.data.data || [];

    } catch (error) {
      console.error("Error fetching flights:", error);
    } finally {
      this.loading = false;
    }
  },
};
</script>

<style>

.listing-container
{
  width: 1200px;
  margin: auto;
}

.loader {
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  min-height: 300px;
}
.spinner {
  width: 50px;
  height: 50px;
  border: 5px solid #ddd;
  border-top: 5px solid #0077ff;
  border-radius: 50%;
  animation: spin 1s linear infinite;
}
@keyframes spin {
  to {
    transform: rotate(360deg);
  }
}
.flight-card {
  border: 1px solid #eee;
  border-radius: 12px;
  padding: 16px;
  margin-bottom: 12px;
  box-shadow: 0 2px 6px rgba(0,0,0,0.1);
}
</style>
