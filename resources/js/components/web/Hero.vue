<template>
  <section
    class="hero"
    :style="{ backgroundImage: `url(${heroImages[currentHero]})` }"
  >
    <div class="hero-overlay">
      <div class="hero-grid">
        <div class="headline">
          <h1>Looking to save on your flight?</h1>
          <p>
            Search cheap flights, compare hundreds of airlines and secure the
            best air fares.
          </p>
        </div>

        <!-- Booking Card -->
        <div class="search-card" aria-label="Flight Search">
          <form @submit.prevent="handleSearch">
            
            <!-- Trip type radios -->
            <div class="trip-type">
              <label class="option">
                <input type="radio" value="oneway" v-model="tripType" />
                <span>One way</span>
              </label>
              <label class="option">
                <input type="radio" value="roundtrip" v-model="tripType" />
                <span>Roundtrip / Return</span>
              </label>
              <label class="option">
                <input type="radio" value="multicity" v-model="tripType" />
                <span>Multi-city</span>
              </label>
            </div>

            <div class="row">

              <!-- FROM -->
              <div class="field">
                <label>From</label>
                <input
                  type="text"
                  v-model="fromQuery"
                  placeholder="City or Airport"
                  @input="searchAirports('from')"
                  @focus="showFromList = true"
                />
                <ul v-if="showFromList && fromResults.length" class="suggestions">
                  <li
                    v-for="airport in fromResults"
                    :key="airport.iata"
                    @click="selectAirport('from', airport)"
                  >
                    {{ airport.city }} - {{ airport.name }} ({{ airport.iata }})
                  </li>
                </ul>
              </div>

              <!-- TO -->
              <div class="field">
                <label>To</label>
                <input
                  type="text"
                  v-model="toQuery"
                  placeholder="City or Airport"
                  @input="searchAirports('to')"
                  @focus="showToList = true"
                />
                <ul v-if="showToList && toResults.length" class="suggestions">
                  <li
                    v-for="airport in toResults"
                    :key="airport.iata"
                    @click="selectAirport('to', airport)"
                  >
                    {{ airport.city }} - {{ airport.name }} ({{ airport.iata }})
                  </li>
                </ul>
              </div>

              <!-- Travel Dates -->
              <div class="field">
                <label>Travel Dates</label>
                <input type="text" ref="daterange" placeholder="Select Date(s)" />
              </div>

              <!-- Travellers -->
              <div class="field">
                <label>Travellers & Cabin</label>
                <input
                  type="text"
                  readonly
                  :value="travellersLabel"
                  @click="toggleTravellers"
                />

                <div v-if="travellersPopup" class="travellers-popup">
                  <div class="popup-content">
                    <h4>Travellers</h4>

                    <div class="counter-row">
                      <span>Adults</span>
                      <div class="counter">
                        <button type="button" @click="decrement('adults')">-</button>
                        <span>{{ counts.adults }}</span>
                        <button type="button" @click="increment('adults')">+</button>
                      </div>
                    </div>

                    <div class="counter-row">
                      <span>Children</span>
                      <div class="counter">
                        <button type="button" @click="decrement('children')">-</button>
                        <span>{{ counts.children }}</span>
                        <button type="button" @click="increment('children')">+</button>
                      </div>
                    </div>

                    <div class="counter-row">
                      <span>Infants</span>
                      <div class="counter">
                        <button type="button" @click="decrement('infants')">-</button>
                        <span>{{ counts.infants }}</span>
                        <button type="button" @click="increment('infants')">+</button>
                      </div>
                    </div>

                    <h4>Cabin Class</h4>
                    <select v-model="cabin">
                      <option>Economy</option>
                      <option>Premium Economy</option>
                      <option>Business</option>
                      <option>First</option>
                    </select>

                    <div style="text-align:right;margin-top:16px">
                      <button type="button" @click="toggleTravellers" class="btn">
                        Done
                      </button>
                    </div>
                  </div>
                </div>
              </div>

              <!-- SEARCH BTN -->
              <div class="field" style="flex:0">
                <button class="btn" type="submit">Search Flights</button>
              </div>

            </div>
          </form>
        </div>
        <!-- END CARD -->

      </div>
    </div>
  </section>
</template>

<script>
import axios from "axios";
import flatpickr from "flatpickr";
import "flatpickr/dist/flatpickr.css";

export default {
  name: "Hero",
  data() {
    return {
      currentHero: 0,
      tripType: "oneway",

      from: "",
      to: "",
      fromQuery: "",
      toQuery: "",

      fromResults: [],
      toResults: [],

      showFromList: false,
      showToList: false,

      counts: { adults: 1, children: 0, infants: 0 },
      cabin: "Economy",
      travellersPopup: false,
      datepicker: null,

      heroImages: [
        "https://images.unsplash.com/photo-1542314831-068cd1dbfeeb?auto=format&fit=crop&w=1600&q=60",
        "https://images.unsplash.com/photo-1526778548025-fa2f459cd5c1?auto=format&fit=crop&w=1600&q=60",
        "https://images.unsplash.com/photo-1493558103817-58b2924bce98?auto=format&fit=crop&w=1600&q=60",
      ],
    };
  },

  computed: {
    travellersLabel() {
      return `${this.counts.adults} Adult · ${this.cabin}`;
    },
  },

  mounted() {
    // hero slideshow
    setInterval(() => {
      this.currentHero = (this.currentHero + 1) % this.heroImages.length;
    }, 5000);

    this.initDatepicker();

    // -----------------------------
    // LOAD RECENT SEARCH
    // -----------------------------
    const saved = localStorage.getItem("flightSearchParams");
    if (saved) {
      const data = JSON.parse(saved);

      // trip type
      this.tripType = data.tripType || "oneway";

      // travellers
      this.counts.adults = data.adults || 1;
      this.counts.children = data.children || 0;
      this.counts.infants = data.infants || 0;

      this.cabin = data.travel_class || "Economy";

      // date
      if (data.date) {
        this.$refs.daterange.value = data.date;
      }

      // FROM
      if (data.departure_code) {
        this.from = data.departure_code;
        this.fromQuery = data.departure_label || data.departure_code;
      }

      // TO
      if (data.arrival_code) {
        this.to = data.arrival_code;
        this.toQuery = data.arrival_label || data.arrival_code;
      }
    }
  },

  watch: {
    tripType() {
      this.initDatepicker();
    },
  },

  methods: {
    initDatepicker() {
      if (this.datepicker) this.datepicker.destroy();

      const today = new Date();

      this.datepicker = flatpickr(this.$refs.daterange, {
        mode: this.tripType === "roundtrip" ? "range" : "single",
        minDate: "today",
        dateFormat: "Y-m-d",
        defaultDate:
          this.tripType === "roundtrip"
            ? [today, new Date(today.getTime() + 3 * 24 * 60 * 60 * 1000)]
            : today,
      });
    },

    toggleTravellers() {
      this.travellersPopup = !this.travellersPopup;
    },

    increment(type) {
      this.counts[type]++;
    },

    decrement(type) {
      if (this.counts[type] > 0) this.counts[type]--;
    },

    // -----------------------------
    // SAVE SEARCH + REDIRECT
    // -----------------------------
    handleSearch() {
      const params = {
        tripType: this.tripType,

        departure_code: this.from,
        arrival_code: this.to,

        departure_label: this.fromQuery,
        arrival_label: this.toQuery,

        date: this.$refs.daterange.value,
        adults: this.counts.adults,
        children: this.counts.children,
        infants: this.counts.infants,
        travel_class: this.cabin,
      };

      localStorage.setItem("flightSearchParams", JSON.stringify(params));

      window.location.href =
        `/listing?${new URLSearchParams(params).toString()}`;
    },

    // -----------------------------
    // AIRPORT SEARCH (API AUTOCOMPLETE)
    // -----------------------------
    async searchAirports(type) {
      const query = type === "from" ? this.fromQuery : this.toQuery;
      if (!query || query.length < 2) return;

      try {
        const response = await axios.get("/api/airport-auto-complete", {
          params: { query },
        });

        if (type === "from") this.fromResults = response.data;
        else this.toResults = response.data;

      } catch (error) {
        console.error("Error fetching airports:", error);
      }
    },

    selectAirport(type, airport) {
      const label = `${airport.city} - ${airport.name} (${airport.iata})`;

      if (type === "from") {
        this.from = airport.iata;
        this.fromQuery = label;
        this.showFromList = false;
      } else {
        this.to = airport.iata;
        this.toQuery = label;
        this.showToList = false;
      }
    },
  },
};
</script>
