<template>
  <section class="flight-container">
    <div class="layout">
      <!-- Filters Sidebar -->
      <aside class="filters">
        <h3 class="filters-title">Filters</h3>

        <!-- Stops Filter -->
        <div class="filter-group">
          <label class="filter-label">Stops</label>
          <div><input type="checkbox" id="nonstop" /> <label for="nonstop">Non-stop</label></div>
          <div><input type="checkbox" id="oneStop" /> <label for="oneStop">1 Stop</label></div>
          <div><input type="checkbox" id="twoStops" /> <label for="twoStops">2+ Stops</label></div>
        </div>

        <!-- Airlines Filter -->
        <div class="filter-group">
          <label class="filter-label">Airlines</label>
          <div><input type="checkbox" id="emirates" /> <label for="emirates">Emirates</label></div>
          <div><input type="checkbox" id="qatar" /> <label for="qatar">Qatar Airways</label></div>
          <div><input type="checkbox" id="turkish" /> <label for="turkish">Turkish Airlines</label></div>
        </div>

        <!-- Price Range Filter -->
        <div class="filter-group">
          <label class="filter-label">Price Range</label>
          <input type="range" min="100" max="2000" step="50" value="800" class="range-slider" />
          <span class="range-text">$100 - $2000</span>
        </div>
      </aside>

      <!-- Flight List -->
      <section class="flight-list">
        <!-- Loader -->
        <div v-if="loading" class="loader">
          <div class="spinner"></div>
          <p>Fetching best flights for you...</p>
        </div>

        <!-- Flights found -->
        <div v-else-if="flights.length > 0">
          <div
            v-for="(flight, fIndex) in flights"
            :key="fIndex"
            class="flight-card"
          >
            <div class="flight-summary">
              <div class="flight-rows">
                <div class="rows-left">
                  <!-- Loop itineraries -->
                  <div
                    v-for="(itinerary, iIndex) in flight.itineraries"
                    :key="iIndex"
                    class="flight-row"
                  >
                    <div class="airline">
                      <img
                        :src="getAirlineLogo(itinerary.segments[0].carrierCode)"
                        alt="Airline"
                      />
                      <span>{{ itinerary.segments[0].carrierCode }}</span>
                    </div>

                    <div class="departure">
                      <h3>{{ formatTime(itinerary.segments[0].departure.at) }}</h3>
                      <p>{{ itinerary.segments[0].departure.iataCode }}</p>
                    </div>

                    <div class="duration">
                      <p>{{ formatDuration(itinerary.duration) }}</p>
                      <small v-if="itinerary.segments.length > 1">
                        {{ itinerary.segments.length - 1 }} Stop(s)
                      </small>
                      <small v-else>Non-stop</small>
                    </div>

                    <div class="arrival">
                      <h3>
                        {{
                          formatTime(
                            itinerary.segments[itinerary.segments.length - 1].arrival.at
                          )
                        }}
                      </h3>
                      <p>
                        {{
                          itinerary.segments[itinerary.segments.length - 1].arrival
                            .iataCode
                        }}
                      </p>
                    </div>
                  </div>
                </div>

                <!-- Price -->
                <div class="price-section">
                  <h3>{{ flight.price.total }} {{ flight.price.currency }}</h3>
                  <button class="book-btn">Book Now</button>
                </div>
              </div>
            </div>

            <!-- Toggle -->
            <div
              class="details-toggle"
              @click="toggleDetails(fIndex)"
            >
              {{ expandedIndex === fIndex ? "▲ Hide Details" : "▼ View Details" }}
            </div>

            <!-- Expanded Details -->
            <transition name="fade">
              <div
                class="flight-details"
                v-if="expandedIndex === fIndex"
              >
                <!-- Tabs -->
                <div class="tabs">
                  <div
                    class="tab"
                    :class="{ active: activeTab === 'itinerary' }"
                    @click="switchTab('itinerary')"
                  >
                    Itinerary
                  </div>
                  <div
                    class="tab"
                    :class="{ active: activeTab === 'fare' }"
                    @click="switchTab('fare')"
                  >
                    Fare Details
                  </div>
                </div>

                <!-- Itinerary Tab -->
                <div
                  class="tab-content"
                  v-show="activeTab === 'itinerary'"
                >
                  <div
                    v-for="(itinerary, iIndex) in flight.itineraries"
                    :key="iIndex"
                  >
                    <div class="trip-label">
                      {{ iIndex === 0 ? "Outbound" : "Return" }}:
                      {{ itinerary.segments[0].departure.iataCode }} →
                      {{
                        itinerary.segments[itinerary.segments.length - 1].arrival
                          .iataCode
                      }}
                    </div>

                    <!-- Loop segments -->
                    <div
                      v-for="(segment, sIndex) in itinerary.segments"
                      :key="sIndex"
                      class="segment"
                    >
                      <p>
                        <strong>
                          {{ segment.departure.iataCode }} →
                          {{ segment.arrival.iataCode }}
                        </strong>
                        | {{ formatDate(segment.departure.at) }} |
                        {{ formatDuration(segment.duration) }}
                      </p>
                      <small>
                        {{ segment.carrierCode }} {{ segment.number }} |
                        Aircraft: {{ segment.aircraft.code }} |
                        {{ segment.cabin }}
                      </small>
                    </div>
                  </div>
                </div>

                <!-- Fare Details -->
                <div
                  class="tab-content"
                  v-show="activeTab === 'fare'"
                >
                  <div class="fare-breakup">
                    <p>Base Fare: {{ flight.price.base }}</p>
                    <p>
                      Taxes & Fees:
                      {{ (parseFloat(flight.price.total) - parseFloat(flight.price.base)).toFixed(2) }}
                    </p>
                    <hr />
                    <p>
                      <strong>
                        Total: {{ flight.price.total }} {{ flight.price.currency }}
                      </strong>
                    </p>
                  </div>
                </div>
              </div>
            </transition>
          </div>
        </div>

        <!-- No flights -->
        <div v-else class="no-flights">
          <p>No flights found for your search. Try different dates or routes.</p>
        </div>
      </section>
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
      expandedIndex: null,
      activeTab: "itinerary",
    };
  },
  methods: {
    getAirlineLogo(code) {
      return `https://content.airhex.com/content/logos/airlines_${code}_50_50_r.png`;
    },
    formatDate(dateStr) {
      const date = new Date(dateStr);
      return date.toLocaleDateString("en-US", {
        weekday: "short",
        month: "short",
        day: "numeric",
        hour: "2-digit",
        minute: "2-digit",
      });
    },
    formatTime(dateStr) {
      const date = new Date(dateStr);
      return date.toLocaleTimeString([], {
        hour: "2-digit",
        minute: "2-digit",
      });
    },
    formatDuration(isoDuration) {
      return isoDuration.replace("PT", "").toLowerCase();
    },
    toggleDetails(e) {
      const el = e.currentTarget;
      const details = el.nextElementSibling;
      if (details.style.display === "block") {
        details.style.display = "none";
        el.innerHTML = "▼ View Details";
      } else {
        details.style.display = "block";
        el.innerHTML = "▲ Hide Details";
      }
    },
    switchTab(e, tabId) {
      const tabs = e.currentTarget.parentElement.querySelectorAll(".tab");
      tabs.forEach(t => t.classList.remove("active"));
      e.currentTarget.classList.add("active");

      const contents = e.currentTarget.parentElement.parentElement.querySelectorAll(".tab-content");
      contents.forEach(c => c.classList.remove("active"));
      e.currentTarget.parentElement.parentElement.querySelector("#" + tabId).classList.add("active");
    },
  },
  async mounted() {
    let params = {};
    try {
      const stored = localStorage.getItem("flightSearchParams");
      if (stored) params = JSON.parse(stored);
    } catch (e) {
      console.warn("Invalid search params in localStorage");
    }

    try {
      const response = await axios.get("/api/amadeus/search-flights", {
        params,
      });
      this.flights = response.data?.data || [];
    } catch (error) {
      console.error("Error fetching flights:", error);
    } finally {
      this.loading = false;
    }
  },
};
</script>


<style scoped>
.flight-container {
  max-width: 1200px;
  margin: auto;
  padding: 20px 0;
}

.layout {
  display: grid;
  grid-template-columns: 280px 1fr;
  gap: 20px;
}

/* Filters */
.filters {
  background: #fff;
  padding: 15px;
  border-radius: 12px;
  box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
  height: fit-content;
}

.filters-title {
  margin: 0 0 15px;
  font-size: 18px;
  font-weight: bold;
  color: #333;
}

.filter-group {
  margin-bottom: 20px;
}

.filter-label {
  display: block;
  margin-bottom: 8px;
  font-weight: bold;
  font-size: 14px;
  color: #444;
}

.range-slider {
  width: 100%;
  margin: 5px 0;
}

.range-text {
  font-size: 13px;
  color: #555;
}

/* Flight Card */
.flight-card {
  background: #fff;
  border-radius: 12px;
  margin-bottom: 20px;
  box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
  overflow: hidden;
}

.flight-summary {
  border-bottom: 1px solid #eee;
}

.airline {
  display: flex;
  align-items: center;
  gap: 10px;
}

.airline img {
  height: 28px;
}

.departure, .arrival {
  text-align: center;
}

.duration {
  text-align: center;
  font-size: 14px;
}

/* Details */
.details-toggle {
  padding: 10px;
  text-align: center;
  cursor: pointer;
  background: #f7f7f7;
  font-size: 14px;
}

.flight-details {
  padding: 15px;
}

/* Tabs */
.tabs {
  display: flex;
  gap: 15px;
  margin-bottom: 10px;
}

.tab {
  padding: 6px 12px;
  cursor: pointer;
  border-bottom: 2px solid transparent;
}

.tab.active {
  border-color: #0077ff;
  font-weight: bold;
}

.trip-label {
  margin-top: 10px;
  font-weight: bold;
}

.segment {
  padding: 6px 0;
  border-bottom: 1px dashed #ddd;
}

.fare-breakup {
  font-size: 14px;
}

.flight-rows {
  display: flex;
  justify-content: space-between;
  align-items: stretch;
}

.rows-left {
  flex: 1;
}

.flight-row {
  display: flex;
  align-items: center;
  justify-content: space-between;
padding: 0px 5px 0px 0px;
  border-bottom: 1px solid #eee;
}

.flight-row:last-child {
  border-bottom: none;
  padding-right: 5px;
}

.price-section {
  display: flex;
  flex-direction: column;
  justify-content: center;
  text-align: right;
  min-width: 150px;
  padding-left: 20px;
  border-left: 1px solid #ddd;
}

.loader {
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  min-height: 300px;
  text-align: center;
}

.spinner {
  width: 50px;
  height: 50px;
  border: 5px solid #ddd;
  border-top: 5px solid #0077ff;
  border-radius: 50%;
  animation: spin 1s linear infinite;
  margin-bottom: 12px;
}
@keyframes spin {
  to {
    transform: rotate(360deg);
  }
}

/* Fade animation */
.fade-enter-active, .fade-leave-active {
  transition: opacity 0.3s ease;
}
.fade-enter-from, .fade-leave-to {
  opacity: 0;
}


/* Details */
.details-toggle {
  padding: 10px;
  text-align: center;
  cursor: pointer;
  background: #f7f7f7;
  font-size: 14px;
}

.flight-details {
  display: none;
  padding: 15px;
}

/* Tabs */
.tabs {
  display: flex;
  gap: 15px;
  margin-bottom: 10px;
}

.tab {
  padding: 6px 12px;
  cursor: pointer;
  border-bottom: 2px solid transparent;
}

.tab.active {
  border-color: #0077ff;
  font-weight: bold;
}

.tab-content {
  display: none;
}

.tab-content.active {
  display: block;
}

.trip-label {
  margin-top: 10px;
  font-weight: bold;
}

.segment {
  padding: 6px 0;
  border-bottom: 1px dashed #ddd;
}

.fare-breakup {
  font-size: 14px;
}
.flight-rows {
  display: flex;
  justify-content: space-between;
  align-items: stretch;
}

.rows-left {
  flex: 1;
}

</style>
