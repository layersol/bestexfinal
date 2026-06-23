<template>
  
  <section class="flight-container">

    <div class="layout">
      <!-- Filters Sidebar -->
  <aside class="filters">
    <h3>Filters</h3>
<hr/>
    <!-- Price Filter -->
    <div class="filter-group">
      <h4>Price</h4>
      <input type="range" min="50" max="2000" value="500" id="priceRange">
      <div class="range-values">
        <span>$50</span>
        <span id="priceValue">$500</span>
        <span>$2000</span>
      </div>
    </div>

    <!-- Stops -->
    <div class="filter-group">
      <h4>Stops</h4>
      <label><input type="checkbox"> Non-stop</label>
      <label><input type="checkbox"> 1 Stop</label>
      <label><input type="checkbox"> 2+ Stops</label>
    </div>

    <!-- Baggage -->
    <div class="filter-group">
      <h4>Baggage</h4>
      <label><input type="checkbox"> Cabin bag only</label>
      <label><input type="checkbox"> 1 Checked bag</label>
      <label><input type="checkbox"> 2+ Checked bags</label>
    </div>

    <!-- Departure Times -->
    <div class="filter-group">
      <h4>Departure Times</h4>
      <div class="time-range">
        <input type="time"> 
        <input type="time">
      </div>
    </div>

    <!-- Journey Duration -->
    <div class="filter-group">
      <h4>Journey Duration</h4>
      <input type="range" min="1" max="24" value="8" id="durationRange">
      <div class="range-values">
        <span>1h</span>
        <span id="durationValue">8h</span>
        <span>24h</span>
      </div>
    </div>

    <!-- Airlines -->
    <div class="filter-group">
      <h4>Airlines</h4>
      <label><input type="checkbox"> Qatar Airways</label>
      <label><input type="checkbox"> Emirates</label>
      <label><input type="checkbox"> Turkish Airlines</label>
      <label><input type="checkbox"> Etihad Airways</label>
    </div>

    <!-- Flight Emissions -->
    <div class="filter-group">
      <h4>Flight Emissions</h4>
      <label><input type="checkbox"> Lowest CO₂</label>
      <label><input type="checkbox"> Moderate</label>
      <label><input type="checkbox"> Higher</label>
    </div>
  </aside>
      <!-- Flight List -->
      <section class="flight-list">
        <!-- Loader -->
       <div v-if="loading" class="loader">
  <!-- Static loader image -->
  <img :src="loader" alt="Seat" class="loader-img" />

  <!-- Text with animated dots -->
  <p class="loading-text">
    Fetching best flights for you<span class="dots"></span>
  </p>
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
  :src="`https://assets.duffel.com/img/airlines/for-light-background/full-color-logo/${itinerary.segments[0].carrierCode}.svg`"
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
                 
                
                    <button class="book-btn" @click="goToSeatSelection(flight)">
    Book Now
  </button>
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
               

                  <!-- Loop segments -->
                  <div
                    v-for="(segment, sIndex) in itinerary.segments"
                    :key="sIndex"
                    class="segment"
                  >
            <div class="details-summary">     
  <div class="airline">
                      <img
  :src="`https://assets.duffel.com/img/airlines/for-light-background/full-color-logo/${itinerary.segments[0].carrierCode}.svg`"
  alt="Airline"
/>

<span>
  {{ segment.carrierCode }} {{ segment.number }} 
                      Aircraft: {{ segment.aircraft.code }} 
                      {{ segment.cabin }}
</span>
 
                

                    </div>

                    <div class="departure">
                      <h6>{{ formatDate(segment.departure.at) }}</h6>
                      <p> {{ segment.departure.iataCode }}</p>
                    </div>

                    <div class="duration">
                      <h6>Duration</h6>
                      <p>{{ formatDuration(segment.duration) }}</p>
                    
                    </div>

                    <div class="arrival">
                      <h6>
                    
                        {{ formatDate(segment.arrival.at) }}
                      </h6>
                      <p>
                        {{ segment.arrival.iataCode }}
                      </p>
                    </div>

                      <div class="baggage">
                             <p>
                        {{ flight.travelerPricings?.[0]?.fareDetailsBySegment?.[0]?.includedCheckedBags?.quantity || "N/A" }} pcs
                       
                      </p>
                      <p>
                     
                        Meal: {{ segment.meal || "Included" }}
                      </p>
                    </div>
</div>   





                   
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
import FlightPrices from "./FlightFilters.vue";
import loader from "../../frontend/images/loader.gif";
// import airline_logo from "../../frontend/airlines/";
export default {
  name: "Listing",
  data() {
    return {
      loader,
      // airline_logo,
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
        this.loading = false;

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

    goToSeatSelection(flight) {
    // Save flight details temporarily (can use Vuex, Pinia, or API too)
    localStorage.setItem("selectedFlight", JSON.stringify(flight));

    // Redirect to seat selection page (Vue route or Laravel route)
    window.location.href = "/available-seats";
  }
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


.no-flights
{
    text-align: center;
    border: 1px solid #fffcfc;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
    background-color: #fff;
    padding: 17px;
    border-radius: 10px;
}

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
    position: sticky;
  top: 20px;       /* distance from the top */
  height: fit-content;
 
  overflow-y: auto;  /* scroll inside if content is taller than viewport */
  background: #fff;  /* so it doesn’t overlap with content */
  padding: 15px;
  border: 1px solid #ddd;
  border-radius: 10px;
 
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

.segment {
  padding: 6px 0;
  border-bottom: 1px dashed #ddd;
  
}
.details-summary
{
     display: inline-flex;
    gap: 60px;
    /* padding: 12px;  */
}
.airline-info
{
    position: relative;
    margin-top: 59px;
}

.airline {
  display: flex;
  align-items: center;
  gap: 10px;
}
.airline img {
 width: 70px;
}




.departure, .arrival {
  text-align: center;
}

.baggage {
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
  border-radius: 10px;
  align-items: center;
  justify-content: center;
  min-height: 300px;
  text-align: center;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
    background-color: #fff;

}





.loader-img {
  
  margin-bottom: 15px;
}

/* Animated dots (…) */
.dots::after {
  content: '';
  animation: dots 1.5s steps(3, end) infinite;
}

@keyframes dots {
  0%   { content: ''; }
  33%  { content: '.'; }
  66%  { content: '..'; }
  100% { content: '...'; }
}

.loading-text {
  font-size: 16px;
  font-weight: bold;
  color: #333;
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


    .filters h3 {
      font-size: 18px;
      margin-bottom: 10px;
      color: #333;
    }

    /* Accordion button */
    .accordion {
      background: #f1f1f1;
      cursor: pointer;
      padding: 12px;
      width: 100%;
      text-align: left;
      border: none;
      outline: none;
      font-size: 15px;
      font-weight: bold;
      border-radius: 6px;
      margin-bottom: 8px;
      transition: background 0.3s;
    }

    .accordion:hover {
      background: #e2e6ea;
    }

    .accordion:after {
      content: '\25BC'; /* ▼ */
      float: right;
      font-size: 12px;
      transition: transform 0.3s;
    }

    .accordion.active:after {
      transform: rotate(180deg); /* ▲ */
    }

    .panel {
      max-height: 0;
      overflow: hidden;
      transition: max-height 0.3s ease-out;
      background: #fff;
      margin-bottom: 10px;
      padding: 0 10px;
      border-left: 2px solid #eee;
    }

    .filter-group {
      margin: 12px 0;
    }

    .filter-group label {
      display: block;
      margin: 6px 0;
      cursor: pointer;
      font-size: 14px;
      color: #444;
    }

    .filter-group input[type="checkbox"] {
      margin-right: 8px;
    }

    .filter-group input[type="range"] {
      width: 100%;
    }

    .range-values {
      display: flex;
      justify-content: space-between;
      font-size: 13px;
      margin-top: 5px;
      color: #666;
    }

    .time-range {
      display: flex;
      justify-content: space-between;
      margin-top: 5px;
    }

    .time-range input {
      width: 48%;
      padding: 5px;
      border: 1px solid #ccc;
      border-radius: 6px;
    }
        input, select {
      /* width: 100%; */
  padding: 17px 14px;
  border: none;                 /* remove border */
  border-radius: 10px;
  font-size: 14px;
  background: #fff;
      box-shadow: 0 0px 0px rgba(0, 0, 0, 0.00) !important;
  transition: box-shadow 0.2s ease;
    }
input:focus, select:focus {
  outline: none;
     box-shadow: 0 0px 0px rgba(0, 0, 0, 0.00) !important;
}
</style>
