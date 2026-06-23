<template>
  <section class="flight-container">
    <div class="layout">
      <!-- Filters Sidebar -->
        <aside class="filters">
        <h3 class="filters-title">Filters</h3>

        <!-- Price Filter -->
        <div class="filter-group">
          <label class="filter-label">
            Price Range: {{ selectedMinPrice }} - {{ selectedMaxPrice }}
          </label>
          <input
            type="range"
            :min="minPrice"
            :max="maxPrice"
            v-model="selectedMaxPrice"
          />
        </div>

        <!-- Stops Filter -->
        <div class="filter-group">
          <label class="filter-label">Stops</label>
          <div v-for="option in stopOptions" :key="option.value">
            <input
              type="checkbox"
              :id="'stops-' + option.value"
              :value="option.value"
              v-model="selectedStops"
            />
            <label :for="'stops-' + option.value">{{ option.label }}</label>
          </div>
        </div>

        <!-- Arrival Time Filter -->
        <div class="filter-group">
          <label class="filter-label">Arrival Time</label>
          <div v-for="option in arrivalOptions" :key="option.value">
            <input
              type="checkbox"
              :id="'arrival-' + option.value"
              :value="option.value"
              v-model="selectedArrivalTimes"
            />
            <label :for="'arrival-' + option.value">{{ option.label }}</label>
          </div>
        </div>

        <!-- Airlines Filter -->
        <div class="filter-group">
          <label class="filter-label">Airlines</label>
          <div v-for="airline in allAirlines" :key="airline">
            <input
              type="checkbox"
              :id="'airline-' + airline"
              :value="airline"
              v-model="selectedAirlines"
            />
            <label :for="'airline-' + airline">{{ airline }}</label>
          </div>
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
                          itinerary.segments[itinerary.segments.length - 1].arrival.iataCode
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

            <!-- Extra Info Row -->
            <div class="extra-info-row">
              <div class="info-left">
                <span><strong>Seats:</strong> {{ flight.numberOfBookableSeats }}</span>
                <span><strong>Flight:</strong> {{ flight.itineraries[0].segments[0].carrierCode }} {{ flight.itineraries[0].segments[0].number }}</span>
                <span><strong>Total Duration:</strong> {{ formatDuration(flight.itineraries[0].duration) }}</span>
                <span><strong>Meal:</strong> {{ flight.itineraries[0].segments[0].meal || "Included" }}</span>
                <span><strong>Connecting Time:</strong> {{ getConnectingTime(flight.itineraries) }}</span>
                <span><strong>Baggage:</strong> {{ flight.travelerPricings?.[0]?.fareDetailsBySegment?.[0]?.includedCheckedBags?.quantity || "N/A" }} pcs</span>
              </div>

              <div class="info-right details-toggle" @click="toggleDetails(fIndex)">
                {{ expandedIndex === fIndex ? "▲ Hide Details" : "▼ View Details" }}
              </div>
            </div>

            <!-- Expanded Details -->
            <div
              class="flight-details"
              v-if="expandedIndex === fIndex"
              :key="'details-' + fIndex"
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
              <div class="tab-content" v-show="activeTab === 'itinerary'">
                <div
                  v-for="(itinerary, iIndex) in flight.itineraries"
                  :key="iIndex"
                >
                  <div class="trip-label">
                    {{ iIndex === 0 ? "Outbound" : "Return" }}:
                    {{ itinerary.segments[0].departure.iataCode }} →
                    {{ itinerary.segments[itinerary.segments.length - 1].arrival.iataCode }}
                  </div>

                  <!-- Loop segments -->
                  <div
                    v-for="(segment, sIndex) in itinerary.segments"
                    :key="sIndex"
                    class="segment"
                  >
                    <p>
                      <strong>
                        {{ segment.departure.iataCode }} → {{ segment.arrival.iataCode }}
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

              <!-- Fare Details Tab -->
              <div class="tab-content" v-show="activeTab === 'fare'">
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

      // filters
      minPrice: 0,
      maxPrice: 0,
      selectedMinPrice: 0,
      selectedMaxPrice: 0,

      selectedStops: [],
      selectedArrivalTimes: [],
      selectedAirlines: [],

      // filter options
      stopOptions: [
        { value: "0", label: "Non-stop" },
        { value: "1", label: "1 Stop" },
        { value: "2", label: "2+ Stops" },
      ],
      arrivalOptions: [
        { value: "morning", label: "Morning (5AM-12PM)" },
        { value: "afternoon", label: "Afternoon (12PM-5PM)" },
        { value: "evening", label: "Evening (5PM-9PM)" },
        { value: "night", label: "Night (9PM-5AM)" },
      ],
    };
  },

  computed: {
    allAirlines() {
      return [...new Set(this.flights.map((f) => f.airline))];
    },
    filteredFlights() {
      return this.flights.filter((f) => {
        // price filter
        const byPrice =
          f.price >= this.selectedMinPrice && f.price <= this.selectedMaxPrice;

        // stops filter
        let byStops = true;
        if (this.selectedStops.length > 0) {
          if (f.stops >= 2 && this.selectedStops.includes("2")) {
            byStops = true;
          } else {
            byStops = this.selectedStops.includes(f.stops.toString());
          }
        }

        // arrival time filter
        let byArrival = true;
        if (this.selectedArrivalTimes.length > 0) {
          byArrival = this.selectedArrivalTimes.includes(f.arrivalTime);
        }

        // airline filter
        let byAirline = true;
        if (this.selectedAirlines.length > 0) {
          byAirline = this.selectedAirlines.includes(f.airline);
        }

        return byPrice && byStops && byArrival && byAirline;
      });
    },
  },

  methods: {
    // API call to fetch flights
    async fetchFlights(params = {}) {
      try {
        const response = await axios.get("/api/amadeus/search-flights", {
          params,
        });
        this.flights = response.data?.data || [];

        // setup price range dynamically
        if (this.flights.length > 0) {
          const prices = this.flights.map((f) => f.price);
          this.minPrice = Math.min(...prices);
          this.maxPrice = Math.max(...prices);
          this.selectedMinPrice = this.minPrice;
          this.selectedMaxPrice = this.maxPrice;
        }
      } catch (error) {
        console.error("Error fetching flights:", error);
      } finally {
        this.loading = false;
      }
    },

    // UI Helpers
    toggleDetails(fIndex) {
      this.expandedIndex = this.expandedIndex === fIndex ? null : fIndex;
      this.activeTab = "itinerary"; // reset when opening
    },
    switchTab(tabName) {
      this.activeTab = tabName;
    },
    getAirlineLogo(code) {
      return `https://pics.avs.io/100/100/${code}.png`;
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
    getConnectingTime(itineraries) {
      if (!itineraries || itineraries.length === 0) return "N/A";
      let total = 0;
      itineraries.forEach((itinerary) => {
        for (let i = 0; i < itinerary.segments.length - 1; i++) {
          const arrival = new Date(itinerary.segments[i].arrival.at);
          const nextDeparture = new Date(
            itinerary.segments[i + 1].departure.at
          );
          total += (nextDeparture - arrival) / (1000 * 60);
        }
      });
      if (total === 0) return "Non-stop";
      return `${Math.floor(total / 60)}h ${total % 60}m`;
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

    await this.fetchFlights(params);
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
.flight-card:hover {
  transform: translateY(-5px); /* lift effect */
  box-shadow: 0 6px 18px rgba(0, 0, 0, 0.15); /* stronger shadow */
 
}
.flight-summary {
  border-bottom: 1px solid #eee;
}

.airline {
  display: flex;
  align-items: center;
  gap: 10px;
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
padding: 0px 6px 0px 0px;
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
  display: block;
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
.extra-info-row {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 8px 12px;
  background: #f9f9f9;
  border-top: 1px solid #eee;
  font-size: 10px;
  color: #444;
}

.info-left {
  display: flex;
  flex-wrap: wrap;
  gap: 15px;
 
}

.info-right {
  cursor: pointer;
  color: #0077ff;
  font-weight: bold;
}
</style>
