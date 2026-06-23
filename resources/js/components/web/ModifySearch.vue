<template>
  <div class="flight-search">
    <!-- Trip Summary -->
    <div class="summary">
      <div class="trip-info">
        <h4 class="trip-type">{{ tripType }}</h4>
        <h3 class="route">
          {{ fromCity }} ({{ fromCode }}) to {{ toCity }} ({{ toCode }})
        </h3>
        <div class="dates">
          <div class="date-block">
            <span class="label">Departure</span>
            <span class="value">{{ departureDate }}</span>
          </div>
          <div class="date-block">
            <span class="label">Return</span>
            <span class="value">{{ returnDate }}</span>
          </div>
        </div>
      </div>
      <div class="pax-info">
        <div class="pax">
          <span class="label">Adult</span>
          <span class="value">{{ pax.adult }}</span>
        </div>
        <div class="pax">
          <span class="label">Child</span>
          <span class="value">{{ pax.child }}</span>
        </div>
        <div class="pax">
          <span class="label">Infant</span>
          <span class="value">{{ pax.infant }}</span>
        </div>
        <a href="#" class="modify-btn" @click.prevent="toggleForm">
          {{ showForm ? "Close" : "Modify" }}
        </a>
      </div>
    </div>

    <!-- Search Form (toggle with showForm) -->
    <div v-if="showForm" class="search-form">
      <form @submit.prevent="submitForm">
        <div class="field-group">
          <label>From</label>
          <input
            type="text"
            placeholder="Departure City"
            v-model="form.from"
          />
        </div>
        <div class="field-group">
          <label>To</label>
          <input
            type="text"
            placeholder="Destination City"
            v-model="form.to"
          />
        </div>
        <div class="field-group">
          <label>Departure Date</label>
          <input type="date" v-model="form.departureDate" />
        </div>
        <div class="field-group">
          <label>Return Date</label>
          <input type="date" v-model="form.returnDate" />
        </div>
        <div class="field-group">
          <label>Travellers</label>
          <input type="number" min="1" v-model.number="form.travellers" />
        </div>
        <div class="field-group">
          <label>Cabin Class</label>
          <select v-model="form.cabinClass">
            <option>Economy</option>
            <option>Premium Economy</option>
            <option>Business</option>
            <option>First</option>
          </select>
        </div>
        <button type="submit" class="btn-search">Find your flight</button>
      </form>
    </div>
  </div>
</template>

<script setup>
import { ref, reactive } from "vue";

// Toggle state
const showForm = ref(false);

// Trip info
const tripType = ref("Round Way Trip");
const fromCity = ref("Dammam");
const fromCode = ref("DMM");
const toCity = ref("Bangkok");
const toCode = ref("BKK");
const departureDate = ref("Wed, 17 Sep");
const returnDate = ref("Wed, 17 Sep");

// Pax info
const pax = reactive({
  adult: 1,
  child: 0,
  infant: 0,
});

// Form data
const form = reactive({
  from: "",
  to: "",
  departureDate: "",
  returnDate: "",
  travellers: 1,
  cabinClass: "Economy",
});

// Toggle function
function toggleForm() {
  showForm.value = !showForm.value;
}

// Submit function
function submitForm() {
  console.log("Form submitted:", form);
  showForm.value = false; // hide after submit if you want
}
</script>
