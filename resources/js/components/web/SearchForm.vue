<template>
<section class="hero">
  <div class="hero-overlay">
    <div class="hero-grid">
      <!-- Hero Left -->
  
      
      <!-- Booking Card -->
      <div class="search-card" aria-label="Flight Search">
        <form id="searchForm">
          <div class="row">
            <!-- Trip type radios -->
            <div class="trip-type">
              <label class="option">
                <input type="radio" name="trip" value="oneway" checked>
                <span>One way</span>
              </label>
              <label class="option">
                <input type="radio" name="trip" value="roundtrip" >
                <span>Roundtrip / Return</span>
              </label>
              <label class="option">
                <input type="radio" name="trip" value="multicity">
                <span>Multi-city</span>
              </label>
            </div>
          </div>

          <div class="row">
            <div class="field">
              <label>From</label>
              <input type="text" placeholder="City or airport (e.g. Melbourne - MEL)" name="from">
            </div>
            <div class="field">
              <label>To</label>
              <input type="text" placeholder="City or airport (e.g. Sydney - SYD)" name="to">
            </div>
          
            <div class="field">
              <label>Travel Dates</label>
             <input ref="daterange" type="text" placeholder="Select dates" readonly />

            </div>
         

          
            <div class="field">
              <label>Travellers & Cabin</label>
              <input type="text" id="travellersInput" readonly value="1 Adult · Economy" />
              
              <!-- Travellers Popup INSIDE form -->
              <div id="travellersPopup" class="travellers-popup hidden">
                <div class="popup-content">
                  <h4>Travellers</h4>
                  <div class="counter-row">
                    <span>Adults</span>
                    <div class="counter">
                      <button type="button" class="minus" data-target="adults">-</button>
                      <span id="adultsCount">1</span>
                      <button type="button" class="plus" data-target="adults">+</button>
                    </div>
                  </div>
                  <div class="counter-row">
                    <span>Children</span>
                    <div class="counter">
                      <button type="button" class="minus" data-target="children">-</button>
                      <span id="childrenCount">0</span>
                      <button type="button" class="plus" data-target="children">+</button>
                    </div>
                  </div>
                  <div class="counter-row">
                    <span>Infants</span>
                    <div class="counter">
                      <button type="button" class="minus" data-target="infants">-</button>
                      <span id="infantsCount">0</span>
                      <button type="button" class="plus" data-target="infants">+</button>
                    </div>
                  </div>
                  <h4>Cabin Class</h4>
                  <select id="cabinSelect">
                    <option>Economy</option>
                    <option>Premium Economy</option>
                    <option>Business</option>
                    <option>First</option>
                  </select>
                  <div style="text-align:right;margin-top:16px">
                    <button type="button" id="travellersDone" class="btn">Done</button>
                  </div>
                </div>
              </div>
              <!-- End travellers popup -->
            </div>
            <div class="field" style="flex:0">
              <button class="btn" type="submit">Search Flights</button>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>
</section>

</template>

<script>
import flatpickr from "flatpickr";
import "flatpickr/dist/flatpickr.css";

export default {
  name: "SearchForm",

  data() {
    return {
      tripType: "oneway", // default
      from: "",
      to: "",
      counts: { adults: 1, children: 0, infants: 0 },
      cabin: "Economy",
      travellersPopup: false,
      datepicker: null // store flatpickr instance
    };
  },

  computed: {
    travellersLabel() {
      return `${this.counts.adults} Adult · ${this.cabin}`;
    }
  },

  mounted() {
    this.initDatepicker();
  },

  watch: {
    tripType(newVal) {
      // re-init flatpickr when tripType changes
      this.initDatepicker();

      // auto-clear return date if switched to one-way
      if (newVal === "oneway" && this.datepicker) {
        this.datepicker.clear();
      }
    }
  },

  methods: {
    initDatepicker() {
      if (this.datepicker) {
        this.datepicker.destroy(); // remove old instance
      }

      this.datepicker = flatpickr(this.$refs.daterange, {
        mode: this.tripType === "roundtrip" ? "range" : "single",
        minDate: "tomorrow",
        showMonths: this.tripType === "roundtrip" ? 2 : 1,
        dateFormat: "Y-m-d"
      });
    },

    toggleTravellers() {
      this.travellersPopup = !this.travellersPopup;
    },

    increment(t) {
      this.counts[t]++;
    },

    decrement(t) {
      if (this.counts[t] > 0) this.counts[t]--;
    },

    // handleSearch() {
    //   alert(`Searching ${this.tripType} from ${this.from} to ${this.to}`);
    // }
  }
};
</script>

