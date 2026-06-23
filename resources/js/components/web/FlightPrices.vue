<template>

  <section class="flight-container">

    <!-- Progress Bar -->
    <div v-if="loading" class="progress-wrapper">
      <div class="progress">
        <div class="progress-bar progress-bar-striped progress-bar-animated" :style="{ width: progress + '%' }">
          {{ progress }}%
        </div>
      </div>
    </div>


    <div class="layout">
      <!-- Filters Sidebar -->
      <aside class="filters">
        <h3>Filters</h3>
        <hr />
        <!-- Price Filter -->
        <div class="filter-group">
          <h4>Price</h4>
          <!-- Dynamic range slider -->
          <input type="range" :min="minPrice" :max="maxPrice" v-model.number="selectedMaxPrice" step="10" />

          <div class="range-values">
            <span>${{ minPrice.toFixed(0) }}</span>
            <span id="priceValue">${{ selectedMaxPrice.toFixed(0) }}</span>
            <span>${{ maxPrice.toFixed(0) }}</span>
          </div>
        </div>

        <!-- Stops -->
        <div class="filter-group">
          <h4>Stops</h4>
          <label v-for="stop in stopOptions" :key="stop.value">
            <input type="checkbox" :value="stop.value" v-model="selectedStops" />
            {{ stop.label }}
          </label>
        </div>

        <!-- Baggage -->
        <!-- <div class="filter-group">
      <h4>Baggage</h4>
      <label v-for="bag in baggageOptions" :key="bag.value">
    <input
      type="checkbox"
      :value="bag.value"
      v-model="selectedBaggage"
    />
    {{ bag.label }}
  </label>
    </div> -->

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
          <div v-for="(flight, fIndex) in paginatedFlights" :key="fIndex" class="flight-card">
            <div class="flight-summary">
              <div class="flight-rows">
                <div class="rows-left">
                  <!-- Loop itineraries -->
                  <div v-for="(itinerary, iIndex) in flight.itineraries" :key="iIndex" class="flight-row">
                    <div class="airline">
                      <img
                        :src="`https://assets.duffel.com/img/airlines/for-light-background/full-color-logo/${itinerary.segments[0].carrierCode}.svg`"
                        alt="Airline" />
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


                  <button class="book-btn" @click="selectFlight(flight)">
                    Book Now
                  </button>
                </div>
              </div>
            </div>

            <!-- Extra Info Row -->
            <div class="extra-info-row">
              <div class="info-left">
                <span><strong>Seats:</strong> {{ flight.numberOfBookableSeats }}</span>
                <span><strong>Flight:</strong> {{ flight.itineraries[0].segments[0].carrierCode }} {{
                  flight.itineraries[0].segments[0].number }}</span>
                <span><strong>Total Duration:</strong> {{ formatDuration(flight.itineraries[0].duration) }}</span>
                <span><strong>Meal:</strong> {{ flight.itineraries[0].segments[0].meal || "Included" }}</span>
                <span><strong>Connecting Time:</strong> {{ getConnectingTime(flight.itineraries) }}</span>
                <span><strong>Baggage:</strong> {{
                  flight.travelerPricings?.[0]?.fareDetailsBySegment?.[0]?.includedCheckedBags?.quantity || "N/A" }}
                  pcs</span>
              </div>

              <div class="info-right details-toggle" @click="toggleDetails(fIndex)">
                {{ expandedIndex === fIndex ? "▲ Hide Details" : "▼ View Details" }}
              </div>
            </div>

            <!-- Expanded Details -->
            <div class="flight-details" v-if="expandedIndex === fIndex" :key="'details-' + fIndex">
              <!-- Tabs -->
              <div class="tabs">
                <div class="tab" :class="{ active: activeTab === 'itinerary' }" @click="switchTab('itinerary')">
                  Itinerary
                </div>
                <div class="tab" :class="{ active: activeTab === 'fare' }" @click="switchTab('fare')">
                  Fare Details
                </div>
              </div>

              <!-- Itinerary Tab -->
              <div class="tab-content" v-show="activeTab === 'itinerary'">
                <div v-for="(itinerary, iIndex) in flight.itineraries" :key="iIndex">


                  <!-- Loop segments -->
                  <div v-for="(segment, sIndex) in itinerary.segments" :key="sIndex" class="segment">
                    <div class="details-summary">
                      <div class="airline">
                        <img
                          :src="`https://assets.duffel.com/img/airlines/for-light-background/full-color-logo/${itinerary.segments[0].carrierCode}.svg`"
                          alt="Airline" />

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
                          {{ flight.travelerPricings?.[0]?.fareDetailsBySegment?.[0]?.includedCheckedBags?.quantity ||
                            "N/A" }} pcs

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
          <!-- Pagination -->
          <div v-if="flights.length > pageSize" class="pagination">
            <button :disabled="currentPage === 1" @click="currentPage--">
              ◀ Prev
            </button>

            <button :disabled="currentPage === totalPages" @click="currentPage++">
              Next ▶
            </button>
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
import loader from "../../frontend/images/loader.gif";

export default {
  name: "Listing",
  data() {
    return {
      loader,
      flights: [],
      loading: true,
      progress: 0,
      progressTimer: null,
      expandedIndex: null,
      activeTab: "itinerary",

      // 🔹 Pagination
      currentPage: 1,
      pageSize: 10,

      // 🔹 Filters
      minPrice: 0,
      maxPrice: 0,
      selectedMinPrice: 0,
      selectedMaxPrice: 0,
      selectedStops: [],
      selectedArrivalTimes: [],
      selectedAirlines: [],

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
    // ✅ Accurate Filter Logic
    filteredFlights() {
      return this.flights.filter((f) => {
        // 1️⃣ Price Filter
        const totalPrice = parseFloat(f.price?.total || 0);
        const byPrice =
          totalPrice >= this.selectedMinPrice &&
          totalPrice <= this.selectedMaxPrice;

        // 2️⃣ Stops Filter
        const stopsCount =
          f.itineraries?.[0]?.segments?.length > 0
            ? f.itineraries[0].segments.length - 1
            : 0;
        let byStops =
          this.selectedStops.length === 0 ||
          (stopsCount >= 2 && this.selectedStops.includes("2")) ||
          this.selectedStops.includes(stopsCount.toString());

        // 3️⃣ Arrival Time Filter
        const arrivalTimeStr =
          f.itineraries?.[0]?.segments?.slice(-1)[0]?.arrival?.at || null;
        let byArrival = true;
        if (this.selectedArrivalTimes.length > 0 && arrivalTimeStr) {
          const hour = new Date(arrivalTimeStr).getHours();
          const timeCategory =
            hour >= 5 && hour < 12
              ? "morning"
              : hour >= 12 && hour < 17
                ? "afternoon"
                : hour >= 17 && hour < 21
                  ? "evening"
                  : "night";
          byArrival = this.selectedArrivalTimes.includes(timeCategory);
        }



        // 4️⃣ Airline Filter
        const airlineCode = f.itineraries?.[0]?.segments?.[0]?.carrierCode || "";
        const byAirline =
          this.selectedAirlines.length === 0 ||
          this.selectedAirlines.includes(airlineCode);

        return byPrice && byStops && byArrival && byAirline;
      });
    },

    // ✅ Pagination
    paginatedFlights() {
      const start = (this.currentPage - 1) * this.pageSize;
      const end = start + this.pageSize;
      return this.filteredFlights.slice(start, end);
    },

    // ✅ Total Pages
    totalPages() {
      return Math.ceil(this.filteredFlights.length / this.pageSize);
    },
  },

  methods: {
    async fetchFlights(page = 1) {
      this.loading = true;
      this.progress = 0;
      this.currentPage = page;

      // Animate fake progress bar
      this.progressTimer = setInterval(() => {
        if (this.progress < 90) this.progress += 10;
      }, 400);

      try {
        const response = await axios.get("/api/amadeus/search-flights", {
          params: { page },
        });

        this.flights = response.data?.data || [];

        // ✅ Extract unique airline names
        this.airlines = [
          ...new Set(this.flights.map(f => f.airlineName || f.carrierCode))
        ];
        // Dynamically set price range
        if (this.flights.length > 0) {
          const prices = this.flights.map((f) => parseFloat(f.price?.total || 0));
          this.minPrice = Math.min(...prices);
          this.maxPrice = Math.max(...prices);
          this.selectedMinPrice = this.minPrice;
          this.selectedMaxPrice = this.maxPrice;
        }

        this.progress = 100;
      } catch (error) {
        console.error("Error fetching flights:", error);
      } finally {
        clearInterval(this.progressTimer);
        setTimeout(() => {
          this.loading = false;
          this.progress = 0;
        }, 500);
      }
    },

    toggleDetails(fIndex) {
      this.expandedIndex = this.expandedIndex === fIndex ? null : fIndex;
      this.activeTab = "itinerary";
    },

    switchTab(tabName) {
      this.activeTab = tabName;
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
      return total === 0
        ? "Non-stop"
        : `${Math.floor(total / 60)}h ${Math.round(total % 60)}m`;
    },

    selectFlight(flight) {

      try {
        const plainFlight = JSON.parse(JSON.stringify(flight)); // remove proxies
        localStorage.setItem("selectedFlight", JSON.stringify(plainFlight));

        setTimeout(() => {
          window.location.href = "/flight/booking";
        }, 200);
      } catch (error) {
        console.error("Error saving selected flight:", error);
        alert("Something went wrong. Please try again.");
      }


    },
  },

  async mounted() {
    await this.fetchFlights();
  },
};
</script>


<style scoped>
.no-flights {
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
  top: 20px;
  /* distance from the top */
  height: fit-content;

  overflow-y: auto;
  /* scroll inside if content is taller than viewport */
  background: #fff;
  /* so it doesn’t overlap with content */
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
  transform: translateY(-5px);
  /* lift effect */
  box-shadow: 0 6px 18px rgba(0, 0, 0, 0.15);
  /* stronger shadow */
}

.flight-summary {
  border-bottom: 1px solid #eee;
}

.segment {
  padding: 6px 0;
  border-bottom: 1px dashed #ddd;

}

.details-summary {
  display: inline-flex;
  gap: 60px;
  /* padding: 12px;  */
}

.airline-info {
  position: relative;
  margin-top: 59px;
}

.airline {
  display: flex;
  align-items: center;
  gap: 10px;
}

.airline img {
  width: 50px;
}




.departure,
.arrival {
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
  0% {
    content: '';
  }

  33% {
    content: '.';
  }

  66% {
    content: '..';
  }

  100% {
    content: '...';
  }
}

.loading-text {
  font-size: 16px;
  font-weight: bold;
  color: #333;
}

/* Fade animation */
.fade-enter-active,
.fade-leave-active {
  transition: opacity 0.3s ease;
}

.fade-enter-from,
.fade-leave-to {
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
  content: '\25BC';
  /* ▼ */
  float: right;
  font-size: 12px;
  transition: transform 0.3s;
}

.accordion.active:after {
  transform: rotate(180deg);
  /* ▲ */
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

input,
select {
  /* width: 100%; */
  padding: 17px 14px;
  border: none;
  /* remove border */
  border-radius: 10px;
  font-size: 14px;
  background: #fff;
  box-shadow: 0 0px 0px rgba(0, 0, 0, 0.00) !important;
  transition: box-shadow 0.2s ease;
}

input:focus,
select:focus {
  outline: none;
  box-shadow: 0 0px 0px rgba(0, 0, 0, 0.00) !important;
}

.progress-wrapper {
  width: 100%;
  background: #f1f1f1;
  border-radius: 10px;
  margin-bottom: 15px;
  overflow: hidden;
  height: 20px;
}

.progress {
  width: 100%;
  background: transparent;
}

.progress-bar {
  background: linear-gradient(90deg, #0077ff, #00bfff);
  height: 100%;
  color: #fff;
  text-align: center;
  font-size: 12px;
  line-height: 20px;
  border-radius: 10px;
  transition: width 0.3s ease-in-out;
}

.pagination {
  display: flex;
  justify-content: center;
  align-items: center;
  gap: 10px;
  margin-top: 20px;
}

.page-btn {
  background-color: #0077ff;
  color: #fff;
  border: none;
  padding: 8px 16px;
  border-radius: 8px;
  cursor: pointer;
  transition: all 0.3s ease;
}

.page-btn:disabled {
  background-color: #ccc;
  cursor: not-allowed;
}

.page-btn:hover:not(:disabled) {
  background-color: #005fcc;
}

.page-info {
  font-weight: bold;
  color: #333;
}
</style>
