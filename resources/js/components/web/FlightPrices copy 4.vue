<template>
  <section class="listing-container">
  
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
              <!-- Loop itineraries (outbound, return, etc.) -->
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

            <!-- Price on the right -->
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
    // Airline logo (can use your own CDN / static images)
    getAirlineLogo(code) {
      return `https://content.airhex.com/content/logos/airlines_${code}_50_50_r.png`;
    },

    // Format ISO date string to readable date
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

    // Format ISO date string to time
    formatTime(dateStr) {
      const date = new Date(dateStr);
      return date.toLocaleTimeString([], {
        hour: "2-digit",
        minute: "2-digit",
      });
    },

    // Format PTxxHxxM duration
    formatDuration(isoDuration) {
      return isoDuration.replace("PT", "").toLowerCase();
    },

    // Toggle details panel
    toggleDetails(index) {
      this.expandedIndex = this.expandedIndex === index ? null : index;
      this.activeTab = "itinerary"; // reset tab when toggling
    },

    // Switch between tabs
    switchTab(tab) {
      this.activeTab = tab;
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
.flight-list {
  max-width: 1200px;
  margin: auto;
  padding: 20px;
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

.flight-card {
  border: 1px solid #eee;
  border-radius: 12px;
  padding: 16px;
  margin-bottom: 20px;
  box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
}

.flight-rows {
  display: flex;
  justify-content: space-between;
  align-items: center;
}

.flight-row {
  display: flex;
  align-items: center;
  margin-bottom: 8px;
}

.airline img {
  width: 32px;
  height: 32px;
  margin-right: 6px;
}

.departure,
.arrival,
.duration {
  margin: 0 12px;
}

.price-section {
  text-align: right;
}

.book-btn {
  background: #0077ff;
  color: #fff;
  border: none;
  padding: 8px 14px;
  border-radius: 8px;
  cursor: pointer;
  margin-top: 6px;
}

.details-toggle {
  margin-top: 10px;
  font-size: 14px;
  cursor: pointer;
  color: #0077ff;
}

.flight-details {
  margin-top: 10px;
  border-top: 1px solid #ddd;
  padding-top: 10px;
}

.tabs {
  display: flex;
  gap: 12px;
  margin-bottom: 10px;
}

.tab {
  padding: 6px 12px;
  border-radius: 6px;
  cursor: pointer;
  background: #f3f3f3;
}

.tab.active {
  background: #0077ff;
  color: #fff;
}

.tab-content {
  margin-top: 10px;
}

.segment {
  margin-bottom: 6px;
}

.trip-label {
  font-weight: bold;
  margin: 10px 0 6px;
}
</style>