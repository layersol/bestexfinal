<template>
  <section class="booking-container">
    <div class="layout">
      <!-- LEFT SIDE -->
      <div class="left-content">
        <!-- Personal Info -->
        <div class="card">
          <h3>Personal Information</h3>
          <div class="grid grid-2">
            <div>
              <label>First Name</label>
              <input type="text" value="Qaiser" />
            </div>
            <div>
              <label>Last Name</label>
              <input type="text" value="Developer" />
            </div>
            <div>
              <label>Email</label>
              <input type="email" value="compilerjit@gmail.com" />
            </div>
            <div>
              <label>Phone</label>
              <input type="text" value="+923007573909" />
            </div>
          </div>

          <div class="grid grid-2">
            <div>
              <label>Nationality</label>
              <div class="flag-box">🇺🇸 United States</div>
            </div>
            <div>
              <label>Current Country</label>
              <div class="flag-box">🇺🇸 United States</div>
            </div>
          </div>
        </div>

        <!-- Traveler Info -->
        <div v-if="!selectedFlight" class="no-flights">
          <p>No flight selected yet. Please go back and choose a flight.</p>
        </div>

        <div
          v-else-if="selectedFlight.travelerPricings?.length > 0"
          class="card"
        >
          <h3 >Travellers Information</h3>

          <div
            v-for="(traveler, index) in selectedFlight.travelerPricings"
            :key="index"
            class="traveller-card"
          >
            <h4>
              {{ traveler.travelerType === 'ADULT' ? 'Adult' : traveler.travelerType === 'CHILD' ? 'Child' : 'Infant' }}
              Traveller {{ index + 1 }}
            </h4>

            <div class="grid grid-3">
              <div>
                <label>Title</label>
                <select>
                  <option>Mr</option>
                  <option>Mrs</option>
                  <option>Ms</option>
                </select>
              </div>
              <div>
                <label>First Name</label>
                <input type="text" placeholder="First Name" />
              </div>
              <div>
                <label>Last Name</label>
                <input type="text" placeholder="Last Name" />
              </div>
            </div>

            <div class="grid grid-2">
              <div>
                <label>Nationality</label>
                <select>
                  <option>Select</option>
                  <option>United States</option>
                  <option>Pakistan</option>
                  <option>India</option>
                </select>
              </div>

              <div class="dob-group">
                <label>Date of Birth</label>
                <div class="dob-selects">
                  <select v-model="dob.day" required>
                    <option value="">Day</option>
                    <option v-for="d in 31" :key="d">{{ d }}</option>
                  </select>
                  <select v-model="dob.month" required>
                    <option value="">Month</option>
                    <option v-for="(m, i) in months" :key="i" :value="i + 1">
                      {{ m }}
                    </option>
                  </select>
                  <select v-model="dob.year" required>
                    <option value="">Year</option>
                    <option v-for="y in years" :key="y">{{ y }}</option>
                  </select>
                </div>
              </div>

             
            </div>


                <div class="grid grid-1">
              <div>
                <label>Passport / ID Number</label>
                <input type="text" placeholder="6 - 15 Numbers" />
              </div>








              
            </div>

            <div class="grid grid-2">
              <div>
                   <div class="dob-group">
                <label>Date of Birth</label>
                <div class="dob-selects">
                  <select v-model="dob.day" required>
                    <option value="">Day</option>
                    <option v-for="d in 31" :key="d">{{ d }}</option>
                  </select>
                  <select v-model="dob.month" required>
                    <option value="">Month</option>
                    <option v-for="(m, i) in months" :key="i" :value="i + 1">
                      {{ m }}
                    </option>
                  </select>
                  <select v-model="dob.year" required>
                    <option value="">Year</option>
                    <option v-for="y in years" :key="y">{{ y }}</option>
                  </select>
                </div>
              </div>
              </div>
              <div>
                   <div class="dob-group">
                <label>Date of Birth</label>
                <div class="dob-selects">
                  <select v-model="dob.day" required>
                    <option value="">Day</option>
                    <option v-for="d in 31" :key="d">{{ d }}</option>
                  </select>
                  <select v-model="dob.month" required>
                    <option value="">Month</option>
                    <option v-for="(m, i) in months" :key="i" :value="i + 1">
                      {{ m }}
                    </option>
                  </select>
                  <select v-model="dob.year" required>
                    <option value="">Year</option>
                    <option v-for="y in years" :key="y">{{ y }}</option>
                  </select>
                </div>
              </div>
              </div>
            








              
            </div>



                <div class="grid grid-2">
              <div>
                <label>Email</label>
                <input type="text" nam="email" required/>
              </div>
              <div>
                <label>Phone</label>
                <input type="text" name="number" required/>
              </div>
             
              








              
            </div>
          </div>
        </div>

        <div v-else class="no-flights">
          <p>No travelers found for this flight.</p>
        </div>

        <!-- Extra Options -->
       <div class="payment-card">
  <h3>Payment Methods</h3>

  <div class="payment-methods">
    <!-- Pay Now -->
    <label class="payment-option">
      <input
        type="radio"
        name="payment_gateway"
        value="pay_now"
        checked
      />
      <div class="option-content">
        <div class="text-box">
          <span class="label-text">Pay <strong>Now</strong></span>
        </div>
        <img
          src="https://cdn-icons-png.flaticon.com/512/2721/2721210.png"
          alt="Pay Now"
        />
      </div>
    </label>



    
    <!-- Pay Later -->
    <label class="payment-option">
      <input
        type="radio"
        name="payment_gateway"
        value="pay_later"
      />
      <div class="option-content">
        <div class="text-box">
          <span class="label-text">Pay <strong>Later</strong></span>
        </div>
        <img
          src="https://cdn-icons-png.flaticon.com/512/2920/2920339.png"
          alt="Pay Later"
        />
      </div>
    </label>
  </div>
</div>

           <div class="card">
          <h3>Extra Options</h3>
          <div class="grid grid-2">
            <div class="checkbox-option">
              <input
                type="checkbox"
                id="chooseSeat"
                v-model="options.chooseSeat"
                @change="toggleSeatPopup"
              />
              <label for="chooseSeat">
                <i class="fa-solid fa-chair"></i> Choose Seat
              </label>
            </div>

            <div class="checkbox-option">
              <input
                type="checkbox"
                id="extraBags"
                v-model="options.extraBags"
              />
              <label for="extraBags">
                <i class="fa-solid fa-suitcase-rolling"></i> Extra Bags
              </label>
            </div>
          </div>
        </div>

        <div class="btn-box mt-3">
          <!-- <button class="btn btn-primary w-100 btn-lg" id="booking" disabled>
            Booking
          </button> -->
          <button class="btn btn-primary w-100 btn-lg" @click="submitBooking">
            Confirm Booking
          </button>
        </div>
      </div>

      <!-- RIGHT SIDE -->
      <aside class="summary_right">
        <div class="card timer">
          <div class="timer-header">
            <i class="fa-regular fa-clock"></i>
            <span>Time Remaining</span>
            <strong>04:52</strong>
          </div>
        </div>

        <!-- Summary -->
        <div class="card flight-summary" v-if="selectedFlight">
          <h4>One Way</h4>
          <div class="flight-info">
            <div class="col-md-3">
              <img
                :src="`https://assets.duffel.com/img/airlines/for-light-background/full-color-logo/${selectedFlight?.itineraries?.[0]?.segments?.[0]?.carrierCode?.toUpperCase()}.svg`"
                alt="Airline Logo"
                style="background:#fff;border-radius:5px;padding:7px;margin-bottom:13px;"
              />
            </div>

            <div class="flight-container">
              <div class="route">
                <div class="airport">
                  <h6>{{ selectedFlight.itineraries[0].segments[0].departure.iataCode }}</h6>
                  <h6>
                    {{
                      new Date(
                        selectedFlight.itineraries[0].segments[0].departure.at
                      ).toLocaleTimeString([], { hour: "2-digit", minute: "2-digit" })
                    }}
                  </h6>
                </div>
                <div class="arrow"><i class="fa-solid fa-plane-departure"></i></div>
                <div class="airport">
                  <h6>
                    {{
                      selectedFlight.itineraries[0].segments.slice(-1)[0].arrival.iataCode
                    }}
                  </h6>
                  <h6>
                    {{
                      new Date(
                        selectedFlight.itineraries[0].segments.slice(-1)[0].arrival.at
                      ).toLocaleTimeString([], { hour: "2-digit", minute: "2-digit" })
                    }}
                  </h6>
                </div>              
              </div>
               <!-- Row 2 --> 
               <div class="row"> 
                    <div class="route-flight-info">
                     <div class="airport">
                       <h6>Flight</h6> 
                       <h6>Flight Class</h6> 
                       <h6>Airline</h6>
                       </div> 
                       <div class="airport">
                          <h6>{{ selectedFlight?.itineraries?.[0]?.segments?.[0]?.number }}</h6>
                          <h6>{{ selectedFlight?.travelerPricings[0].fareDetailsBySegment?.[0].class }}</h6> 
                          <h6>{{ selectedFlight?.itineraries?.[0]?.segments?.[0]?.carrierCode }}</h6> 
                        </div> 
                      </div>
                      </div>
            </div>
          </div>
          <div class="flight-info-section">
            <div class="route-flight-more-info mb-3">
              <div class="airport">
                <h6 class="fw-bold">Baggage</h6>
                <h6 class="fw-bold">Cabin Baggage</h6>
              </div>
              <div class="airport text-end">
                <h6>30 KG</h6>
                <h6>7 KG</h6>
              </div>
            </div>

            <h4 class="mt-2">Travellers</h4>
            <div v-for="(group, type) in groupedTravelers" :key="type" class="route-flight-more-info traveler-item mb-2">
              <div class="airport">
                <h6>{{ type }} x{{ group.count }}</h6>
              </div>
              <div class="airport text-end">
                <h6>
                  {{ totalPrice(group.travelers) }}
                  {{ selectedFlight.price?.currency || "USD" }}
                </h6>
              </div>
            </div>
          </div>
        </div>

        <div class="card price-card">
          <div class="price-header">
            <h4>BOOKING PRICE</h4>
            <p class="price">
              <span class="currency">{{ selectedFlight?.price?.currency }}</span>
              <strong>{{ selectedFlight?.price?.total }}</strong>
            </p>
          </div>
        </div>
      </aside>
    </div>


  </section>
</template>

<script>
export default {
  name: "Passengers",

  data() {
    return {
      selectedFlight: null,
      options: { chooseSeat: false, extraBags: false },
      dob: { day: "", month: "", year: "" },
      months: ["Jan","Feb","Mar","Apr","May","Jun","Jul","Aug","Sep","Oct","Nov","Dec"],
      years: Array.from({ length: 125 }, (_, i) => new Date().getFullYear() - i),
      showSeatPopup: false,
      seats: [],
      selectedSeats: [],
    };
  },

  mounted() {
    const storedFlight = localStorage.getItem("selectedFlight");
    if (storedFlight) {
      try {
        this.selectedFlight = JSON.parse(storedFlight);
        console.log("Loaded flight:", this.selectedFlight);
      } catch (e) {
        console.error("Invalid stored flight data", e);
      }
    }
    this.generateSeats();
  },

  computed: {
    groupedTravelers() {
      if (!this.selectedFlight?.travelerPricings) return {};
      const groups = {};
      this.selectedFlight.travelerPricings.forEach((traveler) => {
        const type =
          traveler.travelerType === "ADULT"
            ? "Adult"
            : traveler.travelerType === "CHILD"
            ? "Child"
            : "Infant";
        if (!groups[type]) groups[type] = { count: 0, travelers: [] };
        groups[type].count++;
        groups[type].travelers.push(traveler);
      });
      return groups;
    },
  },

  methods: {
    totalPrice(travelers) {
      return travelers
        .reduce((sum, t) => sum + parseFloat(t.price?.total || 0), 0)
        .toFixed(2);
    },


    confirmSeats() {
      this.selectedSeats = this.seats.filter((s) => s.selected);
      this.showSeatPopup = false;
      alert(
        `✅ ${this.selectedSeats.length} seat(s) selected: ${this.selectedSeats
          .map((s) => s.number)
          .join(", ")}`
      );
    },
  },

      async submitBooking() {
      try {
        const payload = {
          flight: this.selectedFlight,
          travelers: this.travelers,
          selectedSeats: this.selectedSeats,
          options: this.options,
          payment_method: document.querySelector(
            "input[name='payment_gateway']:checked"
          ).value,
        };

        const response = await axios.post("/api/bookings", payload);
        alert("✅ Booking saved successfully!");
        console.log(response.data);
      } catch (error) {
        console.error(error);
        alert("❌ Failed to save booking.");
      }
    },
  
};
</script>


<style scoped>

.payment-card {
  background: #fff;
  border-radius: 8px;
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
  padding: 20px;
  width: 100%;
  max-width: 900px;
  margin: 0 auto;
}

.payment-card h3 {
  font-size: 18px;
  font-weight: 600;
  margin-bottom: 20px;
}

/* Payment Methods - horizontal layout */
.payment-methods {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
  gap: 16px;
}

/* Payment Option */
.payment-option {
  display: flex;
  align-items: center;
  justify-content: space-between;
  border: 1px solid #e5e7eb;
  border-radius: 6px;
  /* padding: 14px 18px; */
  background: #fff;
  transition: all 0.25s ease;
  cursor: pointer;
  position: relative;
}

.payment-option:hover {
  border-color: #2563eb;
  box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.08);
}

.payment-option input[type="radio"] {
  accent-color: #2563eb;
  margin-right: 10px;
  transform: scale(1.2);
  position: absolute;
  top: 15px;
  left: 15px;
}

.option-content {
  display: flex;
  align-items: center;
  justify-content: space-between;
  width: 100%;
  padding-left: 35px; /* space for radio */
}

.label-text {
  font-size: 15px;
  color: #111827;
}

.option-content img {
  max-height: 36px;
  width: auto;
}

/* Active / Checked Styling */
.payment-option input[type="radio"]:checked + .option-content {
  border-color: #2563eb;
}

.payment-option input[type="radio"]:checked ~ .option-content {
  font-weight: 600;
}

/* === Layout === */
.booking-container {
  max-width: 1200px;
  margin: 0 auto;
      padding: 30px 10px;
    }
    
    .layout {
      display: grid;
      grid-template-columns: 2fr 1fr;
      gap: 25px;
    }
    
    .left-content {
      display: flex;
      flex-direction: column;
      gap: 20px;
    }
    
    .card {
      background: #fff;
      border-radius: 12px;
      padding: 20px;
      box-shadow: 0 3px 10px rgba(0, 0, 0, 0.08);
    }
    .summary_right
    {
      display: flex;
      flex-direction: column;
      gap: 20px;
    }
    
    
    
    .checkbox-option {
      position: relative;
      display: flex;
      align-items: center;
      justify-content: center;
      border: 2px solid #e1e1e1;
      border-radius: 8px;
      /* padding: 12px; */
      cursor: pointer;
      background: #fff;
      transition: all 0.2s ease;
    }
    
    .checkbox-option input[type="checkbox"] {
      display: none;
    }
    
    .checkbox-option label {
      display: flex;
      align-items: center;
          padding: 12px 120px 12px 120px;
      gap: 8px;
      font-weight: 500;
      font-size: 14px;
      color: #333;
      cursor: pointer;
    }
    
    .checkbox-option i {
      font-size: 16px;
      color: #007bff;
    }
    
    .checkbox-option input[type="checkbox"]:checked + label {
      color: #007bff;
      font-weight: 600;
    }
    
    .checkbox-option:has(input[type="checkbox"]:checked) {
      border-color: #007bff;
      background: #f0f8ff;
    }
    
    
    
    
    
    
    
    
    
    
    
    
    
    h3 {
      font-size: 18px;
      font-weight: 600;
      margin-bottom: 15px;
    }
    
    h4 {
      font-size: 16px;
     
    }
    
    label {
      font-weight: 500;
      font-size: 13px;
      color: #555;
      display: block;
      margin-bottom: 6px;
    }
    
    .price-header {
      display: flex;
      align-items: center;
      justify-content: space-between;
    }
    
    
    
    .price strong {
      font-size: 22px;
      font-weight: bold;
      margin-left: 5px;
    }
    
    .currency {
      opacity: 0.8;
    }
    
    
    input,
    select {
      width: 100%;
      padding: 10px 12px;
      border: 1px solid #ddd;
      border-radius: 8px;
      font-size: 14px;
      background: #fff;
      transition: 0.2s ease;
    }
    
    input:focus,
    select:focus {
      border-color: #007bff;
      outline: none;
    }
    
    .grid {
      display: grid;
      gap: 15px;
      margin-bottom: 15px;
    }
    
    .grid-2 {
      grid-template-columns: repeat(2, 1fr);
    }
    
    .grid-3 {
      grid-template-columns: repeat(3, 1fr);
    }
    
    /* === Flag Display === */
    .flag-box {
      border: 1px solid #e6e6e6;
      border-radius: 8px;
      padding: 10px 12px;
      font-size: 14px;
      background: #f9fafb;
    }
    
    /* === Traveller Card === */
    .traveller-card {
      /* border: 1px solid #f1f1f1; */
      border-radius: 0px;
      /* padding: 15px; */
      /* background: #fafafa; */
      margin-bottom: 5px;
    }
    
    /* === Right Sidebar === */
    
    
    .timer-header {
      display: flex;
      align-items: center;
      justify-content: space-between; /* pushes time to the right */
      color: #000000;
      border: 1px solid white;
      /* padding: 10px 15px; */
      border-radius: 8px;
    }
    
    .timer-header span {
      font-weight: 500;
      margin-left: 2px;
    }
    
    
    
    .timer-header i {
      margin-right: 8px;
    }
    
    .timer-header strong {
      margin-left: auto;
      font-weight: bold;
    }
    
    .flight-summary {
     background: #ffffff;
        color: #000000;
    }
    
    .flight-summary h4 {
      margin-bottom: 10px;
    }
    
    .flight-info {
      background: #ffffff;
        color: #333;
        /* border-radius: 10px; */
        padding: 10px;
        border: 1px 0px 1px 0px solid white;
        border-top: 1px solid #e2e1e1;
        border-bottom: 1px solid #e2e1e1;
    }
    
    .flight-info img {
        width: 90px!important;
        height: 90px!important;
        border: 1px solid;
    }
    
    .route {
      display: flex;
      align-items: center;
      justify-content: space-between;
          gap: 30px;
          border-bottom: 1px dotted silver;
          
      margin-bottom: 0px!important;
    
    }
    
    .route-flight-info {
      display: flex;
      align-items: center;
      justify-content: space-between;
          gap: 90px;
    }
    
      .route-flight-more-info {
      display: flex;
      align-items: center;
      justify-content: space-between;
          gap: 187px;
    }
    .airport h6 {
      font-size: 12px;
    }
    
    .arrow {
      font-size: 20px;
      font-weight: bold;
      margin: 0 10px;
    }
    
    /* === Price Card === */
    .price-card {
      background: #006981;
      color: #fff;
      text-align: center;
    }
    
    .price {
      font-size: 18px;
     
    }
    
    
    
    .dob-selects {
      display: flex;
      gap: 10px;
    }
    
    .dob-selects select {
      flex: 1;
      padding: 10px 7px;
    }
    
    
    .row {
       
         margin-bottom: 0px!important; 
       
    }
    
    
    .payment-option {
      display: block;
      position: relative;
      cursor: pointer;
      width: 100%;
    }
    
    .payment-option input[type="radio"] {
      display: none;
    }
    
    .option-content {
     display: flex
    ;
        align-items: center;
        justify-content: space-between;
        background: #ffffff;
        color: #fff;
        border: 1px solid transparent;
        border-radius: 6px;
        padding: 0px 20px;
        transition: all 0.25s ease-in-out;
        width: 100%;
    }
    
    .option-content:hover {
      border-color: var(--theme-bg, #0d6efd);
    }
    
    .payment-option input:checked + .option-content {
      background: #006981;
      color: var(--theme-bg, #006981);
      /* border: 2px solid var(--theme-bg, #006981); */
    }
    
    .option-info {
      display: flex;
      align-items: center;
      gap: 10px;
    }
    
    .option-info i {
      font-size: 20px;
    }
    
    .option-content img {
      max-height: 40px;
      background: transparent;
    }
    
    /* Make 2 columns full width */
    .row > div[class*="col-"] {
      display: flex;
    }
    
    .payment-option {
      flex: 1;
    }
    
    /* ✅ Popup Overlay */
.seat-popup-overlay {
  position: fixed;
  inset: 0;
  background: rgba(0, 0, 0, 0.6);
  display: flex;
  align-items: center;
  justify-content: center;
  z-index: 2000;
}

/* ✅ Popup Box */
.seat-popup {
  background: #fff;
  padding: 25px;
  border-radius: 12px;
  width: 400px;
  max-width: 90%;
  text-align: center;
  box-shadow: 0 6px 25px rgba(0, 0, 0, 0.2);
}

/* ✅ Seat Grid */
.seat-grid {
  display: grid;
  grid-template-columns: repeat(6, 1fr);
  gap: 10px;
  margin: 20px 0;
}

.seat {
  background: #e9ecef;
  border-radius: 6px;
  padding: 10px;
  cursor: pointer;
  transition: all 0.2s ease;
  font-weight: 600;
}

.seat:hover {
  background: #d0e7ff;
}

.seat.selected {
  background: #007bff;
  color: white;
}

.seat.reserved {
  background: #999;
  cursor: not-allowed;
  color: #fff;
}

.popup-actions {
  display: flex;
  justify-content: space-between;
  gap: 10px;
}

.btn {
  padding:20px;
  border-radius: 8px;
  cursor: pointer;
  font-weight: 600;
  border: none;
}

.btn-primary {
  background: #006981;
  color: #fff;
}

.btn-secondary {
  background: #ccc;
}
    
    
    
    /* === Responsive === */
    @media (max-width: 992px) {
      .layout {
        grid-template-columns: 1fr;
      }
    
      .summary {
        flex-direction: row;
        flex-wrap: wrap;
      }
    }

    
    </style>
    
