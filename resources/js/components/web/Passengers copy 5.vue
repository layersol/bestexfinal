<template>
  <section class="booking-container">
    <div class="layout">

      <!-- LEFT SIDE CONTENT -->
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
        </div>

        <!-- Traveler Info -->
        <div v-if="!selectedFlight" class="no-flights">
          <p>No Traveler Info selected yet. Please go back and choose a flight.</p>
        </div>

        <div v-else-if="selectedFlight.travelerPricings?.length > 0" class="card">
          <h3>Travellers Information</h3>

          <div
            v-for="(traveler, index) in selectedFlight.travelerPricings"
            :key="index"
            class="traveller-card"
          >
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
                <input type="text" v-model="travelerData[index].first_name" />
              </div>
              <div>
                <label>Last Name</label>
                <input type="text" v-model="travelerData[index].last_name" />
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
                    <option
                      v-for="y in getYearsForTraveler(traveler.travelerType)"
                      :key="y"
                      :value="y"
                    >
                      {{ y }}
                    </option>
                  </select>
                </div>
              </div>

              <div>
                <label>Passport / ID Number</label>
                <input type="text" v-model="travelerData[index].passport" />
              </div>
            </div>

            <!-- Issue & Expiry -->
            <div class="grid grid-2">
              <div>
                <label>Issue Date</label>
                <div class="dob-selects">
                  <select v-model="travelerData[index].issueDate.day">
                    <option value="">Day</option>
                    <option v-for="d in 31" :key="d">{{ d }}</option>
                  </select>
                  <select v-model="travelerData[index].issueDate.month">
                    <option value="">Month</option>
                    <option v-for="(m, i) in months" :key="i" :value="i + 1">
                      {{ m }}
                    </option>
                  </select>
                  <select v-model="travelerData[index].issueDate.year">
                    <option value="">Year</option>
                    <option v-for="y in getIssueYears()" :key="y">{{ y }}</option>
                  </select>
                </div>
              </div>

              <div>
                <label>Expiry Date</label>
                <div class="dob-selects">
                  <select v-model="travelerData[index].expiryDate.day">
                    <option value="">Day</option>
                    <option v-for="d in 31" :key="d">{{ d }}</option>
                  </select>
                  <select v-model="travelerData[index].expiryDate.month">
                    <option value="">Month</option>
                    <option v-for="(m, i) in months" :key="i" :value="i + 1">
                      {{ m }}
                    </option>
                  </select>
                  <select v-model="travelerData[index].expiryDate.year">
                    <option value="">Year</option>
                    <option v-for="y in getExpiryYears()" :key="y">{{ y }}</option>
                  </select>
                </div>
              </div>
            </div>

            <!-- Contact Info -->
            <div class="grid grid-2">
              <div>
                <label>Email</label>
                <input type="text" v-model="travelerData[index].email" />
              </div>
              <div>
                <label>Phone</label>
                <input type="text" v-model="travelerData[index].phone" />
              </div>
            </div>
          </div>
        </div>

        <!-- Payment -->
        <div class="payment-card">
          <h3>Payment Methods</h3>
          <label>
            <input type="radio" value="pay_now" v-model="payment_method" />
            Pay Now
          </label>
          <label>
            <input type="radio" value="pay_later" v-model="payment_method" />
            Pay Later
          </label>
        </div>

      </div>

      <!-- RIGHT SIDE SUMMARY -->
      <aside class="summary_right">
        <div class="card flight-summary" v-if="selectedFlight">
          <h4>One Way</h4>
          <div class="flight-info">
            {{ selectedFlight.itineraries[0].segments[0].carrierCode }}
          </div>
        </div>

        <div class="card price-card" v-if="selectedFlight">
          <h4>BOOKING PRICE</h4>
          <strong>{{ selectedFlight.price.total }}</strong>
        </div>
      </aside>
    </div>
  </section>
</template>

<script>
import axios from "axios";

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
        "Jan", "Feb", "Mar", "Apr", "May", "Jun",
        "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"
      ]
    };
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
      return Array.from({ length: end - start + 1 }, (_, i) => start + i).reverse();
    },

    async submitBooking() {
      const data = {
        flight: this.selectedFlight,
        selectedOption: this.selectedOption,
      };

      localStorage.setItem("currentBooking", JSON.stringify(data));

      if (this.selectedOption === "seat") return window.location.href = "/seat-selection";
      if (this.selectedOption === "bags") return window.location.href = "/extra-bags";

      try {
        let res = await axios.post("/booking/confirm", data);
        if (res.data.success) {
          window.location.href = "/booking/view/tickets";
        }
      } catch (e) {
        console.error(e);
      }
    }
  },

  mounted() {
    const stored = localStorage.getItem("selectedFlight");

    if (stored) {
      this.selectedFlight = JSON.parse(stored);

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
        phone: "",
      }));
    }

    this.generateSeats();
  }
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

.radio-option input[type="radio"]:checked + label {
  color: #007bff;
}
.fw-bold
{
  margin-bottom: 5px;
}
.top-line
{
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
    
