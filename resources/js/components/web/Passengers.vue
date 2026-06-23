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
              <input type="text" v-model="personal.first_name" />
            </div>
            <div>
              <label>Last Name</label>
              <input type="text" v-model="personal.last_name" />
            </div>
            <div>
              <label>Email</label>
              <input type="email" v-model="personal.email" />
            </div>
            <div>
              <label>Phone</label>
              <input type="text" v-model="personal.phone" />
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
          <p>No Traveler Info selected yet. Please go back and choose a flight.</p>
        </div>

        <div v-else-if="selectedFlight.travelerPricings?.length > 0" class="card">
          <h3>Travellers Information</h3>

          <div v-for="(traveler, index) in selectedFlight.travelerPricings" :key="index" :class="['passenger-card', 'passenger-color-' + index]">
            <h4>
              {{
                traveler.travelerType === "ADULT"
                  ? "Adult"
                  : traveler.travelerType === "CHILD"
                    ? "Child"
                    : "Infant"
              }}
              Traveller {{ index + 1 }}
            </h4>

            <!-- Personal Info -->
            <div class="grid grid-3">
              <div>
                <label>Title</label>
                <select v-model="travelerData[index].title">
                  <option value="Mr">Mr</option>
                  <option value="Mrs">Mrs</option>
                  <option value="Ms">Ms</option>
                </select>
              </div>
              <div>
                <label>First Name</label>
                <input type="text" placeholder="First Name" v-model="travelerData[index].first_name"  required/>
              </div>
              <div>
                <label>Last Name</label>
                <input type="text" placeholder="Last Name" v-model="travelerData[index].last_name" />
              </div>
            </div>

            <!-- Nationality + DOB + Passport -->
            <div class="grid grid-3">
              <div>
                <label>Nationality</label>
                <select v-model="travelerData[index].nationality">
                  <option value="">Select</option>
                  <option>United States</option>
                  <option>Pakistan</option>
                  <option>India</option>
                </select>
              </div>

              <div class="dob-group">
                <label>Date of Birth</label>
                <div class="dob-selects">
                  <select v-model="travelerData[index].dob.day">
                    <option value="">Day</option>
                    <option v-for="d in 31" :key="d">{{ d }}</option>
                  </select>
                  <select v-model="travelerData[index].dob.month">
                    <option value="">Month</option>
                    <option v-for="(m, i) in months" :key="i" :value="i + 1">
                      {{ m }}
                    </option>
                  </select>
                  <select v-model="travelerData[index].dob.year">
                    <option value="">Year</option>
                    <option v-for="y in getYearsForTraveler(traveler.travelerType)" :key="y" :value="y">
                      {{ y }}
                    </option>
                  </select>
                </div>
              </div>

              <div>
                <label>Passport / ID Number</label>
                <input type="text" placeholder="6 - 15 Numbers" v-model="travelerData[index].passport" />
              </div>
            </div>




            <div class="grid grid-2">
              <div>
                <div class="dob-group">
                  <label>Issue Date</label>
                  <div class="dob-selects">
                    <select v-model="travelerData[index].issueDate.day" required>
                      <option value="">Day</option>
                      <option v-for="d in 31" :key="d">{{ d }}</option>
                    </select>
                    <select v-model="travelerData[index].issueDate.month" required>
                      <option value="">Month</option>
                      <option v-for="(m, i) in months" :key="i" :value="i + 1">
                        {{ m }}
                      </option>
                    </select>
                    <select v-model="travelerData[index].issueDate.year" required>
                      <option value="">Year</option>
                      <!-- Issue Year -->
                      <option v-for="y in getIssueYears()" :key="y" :value="y">{{ y }}</option>
                    </select>
                  </div>
                </div>
              </div>
              <div>
                <div class="dob-group">
                  <label>Expiry Date</label>
                  <div class="dob-selects">
                    <select v-model="travelerData[index].expiryDate.day" required>
                      <option value="">Day</option>
                      <option v-for="d in 31" :key="d">{{ d }}</option>
                    </select>
                    <select v-model="travelerData[index].expiryDate.month" required>
                      <option value="">Month</option>
                      <option v-for="(m, i) in months" :key="i" :value="i + 1">
                        {{ m }}
                      </option>
                    </select>
                    <select v-model="travelerData[index].expiryDate.year" required>
                      <option value="">Year</option>
                      <!-- Expiry Year -->
                      <option v-for="y in getExpiryYears()" :key="y" :value="y">{{ y }}</option>
                    </select>
                  </div>
                </div>
              </div>












            </div>



           
          </div>

           <!-- Contact Info -->
            <div class="grid grid-2">
              <div>
                <label>Email</label>
                <input type="text" name="email"  required />
              </div>
              <div>
                <label>Phone</label>
                <input type="text" name="number"  required />
              </div>
            </div>
        </div>



        <!-- Payment Methods -->
        <div class="payment-card">
          <h3>Payment Methods</h3>
          <div class="payment-methods">
            <label class="payment-option">
              <input type="radio" name="payment_gateway" value="pay_now" v-model="payment_method" />
              <div class="option-content">
                <div class="text-box">
                  <span class="label-text">Pay <strong>Now</strong></span>
                </div>
                <img src="https://cdn-icons-png.flaticon.com/512/2721/2721210.png" alt="Pay Now" />
              </div>
            </label>

            <label class="payment-option">
              <input type="radio" name="payment_gateway" value="pay_later" v-model="payment_method" />
              <div class="option-content">
                <div class="text-box">
                  <span class="label-text">Pay <strong>Later</strong></span>
                </div>
                <img src="https://cdn-icons-png.flaticon.com/512/2920/2920339.png" alt="Pay Later" />
              </div>
            </label>
          </div>
        </div>

        <!-- Extra Options -->
        <div class="card">
          <h3>Extra Options</h3>
          <div class="grid grid-2">
            <div class="radio-option">
              <input type="radio" id="chooseSeat" value="seat" v-model="selectedOption" />
              <label for="chooseSeat">
                <i class="fa-solid fa-chair"></i> Choose Seat
              </label>
            </div>

            <div class="radio-option">
              <input type="radio" id="extraBags" value="bags" v-model="selectedOption" />
              <label for="extraBags">
                <i class="fa-solid fa-suitcase-rolling"></i> Extra Bags
              </label>
            </div>
          </div>
        </div>

        <div class="btn-box mt-3">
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
                alt="Airline Logo" style="background:#fff;border-radius:5px;padding:7px;margin-bottom:13px;" />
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




            <hr class="top-line">

            <h4 class="mt-2">Travellers</h4>

            <div v-for="(group, type) in groupedTravelers" :key="type"
              class="route-flight-more-info traveler-item mb-2">
              <div class="airport">
                <h6>{{ type }} ×{{ group.count }}</h6>
              </div>
              <div class="airport text-end">
                <h6>
                  {{ totalPrice(group.travelers) }}
                  {{ selectedFlight?.price?.currency || "USD" }}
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

    <!-- === Seat Selection Popup === -->

  </section>
</template>

<script>
import axios from "axios";
// import { v4 as uuidv4 } from "uuid"; // optional if you use UUID locally (remove if not installed)

export default {
  name: "Passengers",

  data() {
    return {
      selectedFlight: null,
      selectedOption: null,
      seats: [],
      selectedSeats: [],
      travelerData: [],
      personal: {
        first_name: "",
        last_name: "",
        email: "",
        phone: "",
      },
      payment_method: "pay_now",
      months: [
        "Jan","Feb","Mar","Apr","May","Jun","Jul","Aug","Sep","Oct","Nov","Dec"
      ]
    };
  },

  computed: {
    // used by the right-side summary
    groupedTravelers() {
      if (!this.selectedFlight || !this.selectedFlight.travelerPricings) return {};

      const groups = {};
      this.selectedFlight.travelerPricings.forEach((t) => {
        const type =
          t.travelerType === "ADULT"
            ? "Adult"
            : t.travelerType === "CHILD"
            ? "Child"
            : "Infant";

        if (!groups[type]) groups[type] = { count: 0, travelers: [] };
        groups[type].count++;
        groups[type].travelers.push(t);
      });

      return groups;
    },

    // totalPrice used in template (call like totalPrice(group.travelers))
    totalPrice() {
      return (travs) => {
        if (!Array.isArray(travs)) return "0.00";
        const sum = travs.reduce((acc, t) => {
          const p = t?.price?.total ?? t?.price?.amount ?? 0;
          return acc + parseFloat(p || 0);
        }, 0);
        return sum.toFixed(2);
      };
    }
  },

  methods: {
    generateSeats() {
      this.seats = Array.from({ length: 30 }, (_, i) => ({
        number: i + 1,
        reserved: [5, 10, 15, 20].includes(i + 1),
        selected: false,
      }));
    },

    getYearsForTraveler(type) {
      const current = new Date().getFullYear();
      if (type === "ADULT") return this.range(current - 100, current - 12);
      if (type === "CHILD") return this.range(current - 11, current - 2);
      return this.range(current - 1, current);
    },

    getIssueYears() {
      const current = new Date().getFullYear();
      return this.range(current - 10, current);
    },

    getExpiryYears() {
      const current = new Date().getFullYear();
      return this.range(current, current + 15);
    },

    range(start, end) {
      // returns array from end -> start (descending)
      const arr = [];
      for (let y = end; y >= start; y--) arr.push(y);
      return arr;
    },

    pad(num) {
      return String(num).padStart(2, "0");
    },

    formatDateObj(dObj) {
      // dObj = { day, month, year } where month may be number (1-12)
      if (!dObj || !dObj.day || !dObj.month || !dObj.year) return null;
      const day = this.pad(dObj.day);
      const month = this.pad(dObj.month);
      const year = dObj.year;
      // return ISO date
      return `${year}-${month}-${day}`;
    },

    // SUBMIT - safe, no ReferenceError
    async submitBooking() {
      if (!this.selectedFlight) {
        alert("No flight selected.");
        return;
      }

      // Build passengers safely: never reference travelerData without this.
      const passengers = this.selectedFlight.travelerPricings.map((t, i) => {
        // default structure in case this.travelerData[i] is missing
        const defaults = {
          title: "Mr",
          first_name: "",
          last_name: "",
          nationality: "",
          passport: "",
          dob: { day: "", month: "", year: "" },
          issueDate: { day: "", month: "", year: "" },
          expiryDate: { day: "", month: "", year: "" },
          email: "",
          phone: ""
        };

        const userData = this.travelerData[i] || {};
        const merged = Object.assign({}, defaults, userData);

        return {
          // include traveler type from flight data (ADULT/CHILD/INFANT)
          type: t.travelerType || "ADULT",
          title: merged.title,
          first_name: merged.first_name,
          last_name: merged.last_name,
          nationality: merged.nationality,
          passport: merged.passport,
          dob: this.formatDateObj(merged.dob),
          issueDate: this.formatDateObj(merged.issueDate),
          expiryDate: this.formatDateObj(merged.expiryDate),
          // Include any extra contact fields if you want:
          email: merged.email || this.personal.email,
          phone: merged.phone || this.personal.phone
        };
      });

      const payload = {
        flight: this.selectedFlight,
        passengers,
        personal: this.personal,
        payment_method: this.payment_method,
        extra_option: this.selectedOption || null
      };

      try {
        const res = await axios.post("/booking/confirm", payload);

        if (res?.data?.success) {
          alert("Booking saved! Reference: " + (res.data.reference || ""));
          // clear local storage and redirect if desired
          localStorage.removeItem("selectedFlight");
          window.location.href = "/booking/view/tickets";
          return;
        }

        // handle validation errors or failure message
        console.error("Server response:", res.data);
        alert("Failed to save booking. Check console for details.");
      } catch (err) {
        // show errors that help debugging (but don't leak server internals in production)
        console.error("Submit booking error:", err);
        alert("Error saving booking. Open console for details.");
      }
    }
  },

  mounted() {
    const stored = localStorage.getItem("selectedFlight");
    if (stored) {
      try {
        this.selectedFlight = JSON.parse(stored);
      } catch (e) {
        console.error("Invalid selectedFlight in localStorage", e);
        this.selectedFlight = null;
      }

      // Create travelerData entries for each pricing entry (safe default)
      if (this.selectedFlight && Array.isArray(this.selectedFlight.travelerPricings)) {
        this.travelerData = this.selectedFlight.travelerPricings.map(() => ({
          title: "Mr",
          first_name: "",
          last_name: "",
          nationality: "",
          passport: "",
          dob: { day: "", month: "", year: "" },
          issueDate: { day: "", month: "", year: "" },
          expiryDate: { day: "", month: "", year: "" },
          email: "",
          phone: ""
        }));
      }
    }

    this.generateSeats();
  }
};
</script>




<style scoped>

.passenger-color-0 { background: #e3f2fd; border-left: 6px solid #2196f3; }
.passenger-color-1 { background: #e8f5e9; border-left: 6px solid #4caf50; }
.passenger-color-2 { background: #fff3e0; border-left: 6px solid #ff9800; }
.passenger-color-3 { background: #f3e5f5; border-left: 6px solid #9c27b0; }
.passenger-color-4 { background: #fce4ec; border-left: 6px solid #e91e63; }
.passenger-color-5 { background: #ede7f6; border-left: 6px solid #673ab7; }

.passenger-card {
  padding: 15px;
  border-radius: 10px;
  margin-bottom: 20px;
}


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
  padding-left: 35px;
  /* space for radio */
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
.payment-option input[type="radio"]:checked+.option-content {
  border-color: #2563eb;
}

.payment-option input[type="radio"]:checked~.option-content {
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

.summary_right {
  display: flex;
  flex-direction: column;
  gap: 20px;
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
  border-bottom: 1px solid #f1f1f1;
  border-radius: 0px;
  /* padding: 15px; */
  /* background: #fafafa; */
  margin-bottom: 5px;
}

/* === Right Sidebar === */


.timer-header {
  display: flex;
  align-items: center;
  justify-content: space-between;
  /* pushes time to the right */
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
  width: 90px !important;
  height: 90px !important;
  border: 1px solid;
}

.route {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 30px;
  border-bottom: 1px dotted silver;

  margin-bottom: 0px !important;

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

  margin-bottom: 0px !important;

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
  display: flex;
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

.payment-option input:checked+.option-content {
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
.row>div[class*="col-"] {
  display: flex;
}

.payment-option {
  flex: 1;
}

/* ✅ Popup Overlay */
.radio-option {
  display: flex;
  align-items: center;
  gap: 8px;
  padding: 10px 15px;
  border: 1px solid #ccc;
  border-radius: 8px;
  cursor: pointer;
  transition: all 0.3s ease;
  background: #fff;
}

.radio-option input[type="radio"] {
  accent-color: #007bff;
  width: 18px;
  height: 18px;
}

.radio-option label {
  cursor: pointer;
  font-weight: 500;
  color: #333;
  display: flex;
  align-items: center;
  gap: 6px;
}

.radio-option:hover {
  border-color: #007bff;
  background: #f8faff;
}

.radio-option input[type="radio"]:checked+label {
  color: #007bff;
}

.fw-bold {
  margin-bottom: 5px;
}

.top-line {
  border-top: 1px solid #e2e1e1;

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
