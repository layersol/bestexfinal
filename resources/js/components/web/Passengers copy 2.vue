
    <template>
      <section class="booking-container">

        <pre>{{ selectedFlight.itineraries[0].segments[0] }}</pre>
        <div class="layout">
          <!-- LEFT SIDE: Passenger Information -->
          <div class="left-content">
            <!-- Personal Information -->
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
                  <div class="flag-box">
                    🇺🇸 United States
                  </div>
                </div>
                <div>
                  <label>Current Country</label>
                  <div class="flag-box">
                    🇺🇸 United States
                  </div>
                </div>
              </div>
            </div>
    
            <!-- Travellers Information -->
            <div class="card">
              <h3>Travellers Information</h3>
    
              <div class="traveller-card">
                <h4>Adult Traveller 1</h4>
    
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
    
                <div class="grid grid-3">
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
      <label class="form-label mb-2">Date of Birth</label>
      <div class="dob-selects">
        <!-- Day -->
        <select v-model="dob.day" class="form-select" required>
                        <option value="">Day</option>
                        <option v-for="d in 31" :key="d" :value="d">{{ d }}</option>
                      </select>
    
        <select v-model="dob.month" class="form-select" required>
                        <option value="">Month</option>
                        <option v-for="(m, i) in months" :key="i" :value="i + 1">{{ m }}</option>
                      </select>
    
                      <select v-model="dob.year" class="form-select" required>
                        <option value="">Year</option>
                        <option v-for="y in years" :key="y" :value="y">{{ y }}</option>
                      </select>
      </div>
    </div>
    
                  <div>
                    <label>Passport or ID Number</label>
                    <input type="text" placeholder="6 - 15 Numbers" />
                  </div>
                </div>
    
                <div class="grid grid-3">
                 
    
     <div>
                    <label>Issuance Date</label>
                    <input type="date" />
                  </div>
                  <div>
                    <label>Expiry Date</label>
                    <input type="date" />
                  </div>
                  <div>
                    <label>Country of Issue</label>
                    <select>
                      <option>Select</option>
                      <option>United States</option>
                      <option>Pakistan</option>
                      <option>India</option>
                    </select>
                  </div>
                </div>
              </div>
            </div>
    
             <div class="card">
              <h3>Extra Options</h3>
    
      <div class="grid grid-2">
        <div class="checkbox-option">
          <input type="checkbox" id="chooseSeat" v-model="options.chooseSeat" />
          <label for="chooseSeat">
            <i class="fa-solid fa-chair"></i>
            Choose Seat
          </label>
        </div>
    
        <div class="checkbox-option">
          <input type="checkbox" id="extraBags" v-model="options.extraBags" />
          <label for="extraBags">
            <i class="fa-solid fa-suitcase-rolling"></i>
            Extra Bags
          </label>
        </div>
      </div>
    
    
    
              </div>
        
            <div class="col-lg-12 mb-5">
                         <div class="btn-box mt-3">
                            <button style="height:50px" class="btn btn-primary w-100 btn-lg book waves-effect" type="submit" id="booking" disabled="">Booking</button>
                         </div>
                      </div>
          </div>
    
          <!-- RIGHT SIDE: Summary -->
          <aside class="summary_right">
            <div class="card timer">
              <div class="timer-header">
                <i class="fa-regular fa-clock"></i>
    
                <span>Time Remaining</span>
                <strong>04:52</strong>
              </div>
            </div>
    
            <div class="card flight-summary">
              <h4>One Way</h4>
              <div class="flight-info">
                 <div class="col-md-3">
                  <img
  :src="`https://assets.duffel.com/img/airlines/for-light-background/full-color-logo/${selectedFlight.itineraries[0].segments[0].carrier.code.toUpperCase()}.svg`"
  alt="Airline Logo"
 style="background: #fff; border-radius: 5px; padding: 7px; margin-bottom: 13px;"/>

                                        <img class="w-100" src="https://assets.duffel.com/img/airlines/for-light-background/full-color-logo/${selectedFlight.itineraries[0].segments[0].carrier.code.toUpperCase()}.svg" style="background: #fff; border-radius: 5px; padding: 7px; margin-bottom: 13px;">
                                    
                                      </div>
                                    <div class="flight-container">
      <!-- Row 1 -->
      <div class="row">
        <div class="route">
          <div class="airport">
            <h6>{{ selectedFlight.itineraries[0].segments[0].departure.iataCode }}</h6>
            <h6>{{ new Date(selectedFlight.itineraries[0].segments[0].departure.at).toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' }) }}
</h6>
          </div>
          <div class="arrow">
            <i class="fa-solid fa-plane-departure"></i>
          </div>
          <div class="airport">
            <h6>{{ selectedFlight.itineraries[0].segments[1].arrival.iataCode }}</h6>
            <h6>{{ new Date(selectedFlight.itineraries[0].segments[1].arrival.at).toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' }) }}</h6>
         
          </div>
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
            <h6>{{ selectedFlight.itineraries[0].segments[0].number }}</h6>
            <h6>{{ selectedFlight.itineraries[0].segments[0].class }}</h6>
            <h6>{{ selectedFlight.itineraries[0].segments[0].number }}</h6>
          </div>
        </div>
      </div>
    </div>
    
              
              </div>
              <div class="row">
        <div class="route-flight-info">
          <div class="airport">
            <h6>Baggage</h6>
            <h6>Cabin Baggage</h6>
            
          </div>
          
          <div class="airport">
            <h6>30KG</h6>
            <h6>7 KG</h6>
           
          </div>
        </div>
      </div>
            </div>
    
          <div class="card price-card">
      <div class="price-header">
        <h4>BOOKING PRICE</h4>
        <p class="price">
          <span class="currency">INR</span>
          <strong>75,163.68</strong>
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
    
    
    options: {
            chooseSeat: false,
            extraBags: false,
          },
    
    
          dob: { day: "", month: "", year: "" },
          months: [
            "Jan",
            "Feb",
            "Mar",
            "Apr",
            "May",
            "Jun",
            "Jul",
            "Aug",
            "Sep",
            "Oct",
            "Nov",
            "Dec",
          ],
          years: Array.from({ length: 125 }, (_, i) => new Date().getFullYear() - i),
        };
      },
     mounted() {
    const storedFlight = localStorage.getItem("selectedFlight");
    if (storedFlight) {
      try {
        this.selectedFlight = JSON.parse(storedFlight);
        console.log("Loaded flight:", this.selectedFlight);
      } catch (error) {
        console.error("Invalid flight data in localStorage", error);
      }
    }
  },
};
    </script>
    
    <style scoped>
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
      padding: 12px;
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
      border: 1px solid #f1f1f1;
      border-radius: 10px;
      padding: 15px;
      background: #fafafa;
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
      padding: 8px 10px;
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
        background: #006981;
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
      background: #fff;
      color: var(--theme-bg, #0d6efd);
      border: 2px solid var(--theme-bg, #0d6efd);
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
    
