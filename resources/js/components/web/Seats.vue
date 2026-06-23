<template>
  <section class="flight-container">
    <div class="row g-4">
      <!-- Left: Seat Map (smaller now) -->
      <div class="col-lg-8 col-md-7">
        <div class="seat-summary card shadow-sm p-3 sticky-top">
          <div class="flight-card">
            <!-- Summary -->
            <div class="flight-summary">
              <div class="flight-info">
                <img src="https://upload.wikimedia.org/wikipedia/commons/d/d2/Emirates_logo.svg" alt="Airline">
                <div class="flight-times">
                  <h3>04:15</h3>
                  <p>Dammam (DMM)</p>
                </div>
              </div>
              <div class="flight-info">
                <div class="flight-times">
                  <h4>11h 10m</h4>
                </div>
              </div>
              <div class="flight-info">



                <div class="flight-times">
                  <h3>19:25</h3>
                  <p>Bangkok (BKK)</p>

                </div>

              </div>
             
            </div>
          </div>
        <div class="selected-seat px-4 py-3">
  <h5 class="mb-2">Your Selection ( Choose up to <strong>{{ maxSeats }}</strong> seats.)</h5>
  
  <ul class="list-unstyled mb-3" style="margin-top: 10px; margin-bottom: 10px;text-align: center;">
    <li v-if="selectedSeats.length === 0" class="text-muted d-flex">
       
<div class="Noseats">

   <img :src="seaticon" alt="Seat" /> 
   <br/>
  <h4> 
        
        No seats selected</h4>
     
   </div>
       
    </li>
    <li v-for="seat in selectedSeats" :key="seat" class="fw-medium">
   <div class="contents">

   <img :src="seaticon" alt="Seat" /> 
   <br/>
   {{ seat }}
     
   </div>
    
    </li>
  </ul>

  

<div class="p-3 mb-3 shadow-sm rounded bg-light">

</div>


<div class="seatbutton align-items-center gap-2 mb-3">

  <button 
    @click="clearSelection" 
    class="btn btn-outline-secondary btn-sm flex-fill"
  >
    Clear  
    
      ${{ totalPrice }}
   
  </button>

  <button
    class="btn btn-primary fw-bold flex-fill"
    :disabled="selectedSeats.length === 0"
    @click="confirmSelection"
  >
    Confirm Selection  ${{ totalPrice }}+300
  </button>
</div>


</div>

         
        </div>
      </div>
      <!-- Right: Sidebar (larger now) -->
      <div class="col-lg-4 col-md-5">
        <div class="seat-map card shadow-sm p-3">
          <h5 class="fw-bold mb-3 text-primary">Select Your Seats</h5>
          <!-- Screen -->
          <div class="screen mb-3 text-center fw-semibold">
            ●●● Cabin Screen ●●●
          </div>
          <!-- Legend -->
          <div class="legend d-flex flex-wrap gap-3 mb-3">
            <span class="legend-item">
              <span class="box seat-available"></span> Available
            </span>
            <span class="legend-item">
              <span class="box seat-selected"></span> Selected
            </span>
            <span class="legend-item">
              <span class="box seat-occupied"></span> Occupied
            </span>
            <span class="legend-item">
              <span class="box seat-premium"></span> Premium
            </span>
          </div>

          <!-- Seat grid -->
          <div class="seat-grid">
            <div v-for="row in rows" :key="row" class="seats-row">
              <span class="row-label">{{ row }}</span>

              <!-- Left block (ABC) -->
              <div v-for="col in 3" :key="row + col" :class="['seat', seatClass(row + col)]"
                @click="toggleSeat(row + col)">
                {{ row + col }}
              </div>

              <!-- Aisle -->
              <div class="aisle"></div>

              <!-- Right block (DEF) -->
              <div v-for="col in [4, 5, 6]" :key="row + col" :class="['seat', seatClass(row + col)]"
                @click="toggleSeat(row + col)">
                {{ row + col }}
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="row g-4">
      <!-- Left: Seat Map (smaller now) -->



      <div class="col-lg-8 col-md-7">
        <div class="seat-summary card shadow-sm p-3 sticky-top">
          <div class="flight-card">
            <!-- Summary -->
            <div class="flight-summary">
              <div class="flight-info">
                <img src="https://upload.wikimedia.org/wikipedia/commons/d/d2/Emirates_logo.svg" alt="Airline">
                <div class="flight-times">
                  <h3>04:15</h3>
                  <p>Dammam (DMM)</p>
                </div>
              </div>
              <div class="flight-info">
                <div class="flight-times">
                  <h4>11h 10m</h4>
                </div>
              </div>
              <div class="flight-info">



                <div class="flight-times">
                  <h3>19:25</h3>
                  <p>Bangkok (BKK)</p>

                </div>

              </div>
              <div class="price-section">
                <h3>A$ 1192.14</h3>
                <button class="book-btn">Book Now</button>
              </div>
            </div>
          </div>
        <div class="selected-seat px-4 py-3">
  <h5 class="mb-2">Your Selection</h5>
  <p class="mb-1 text-muted small">
    Choose up to <strong>{{ maxSeats }}</strong> seats.
  </p>

  <ul class="list-unstyled mb-3">
    <li v-if="selectedSeats.length === 0" class="text-muted d-flex">
      No seats selected
    </li>
    <li v-for="seat in selectedSeats" :key="seat" class="fw-medium">
      {{ seat }}
    </li>
  </ul>

  <div class="d-flex justify-content-between align-items-center mb-3">
    <div>
      <div class="small text-muted">Total</div>
      <div class="fs-5 fw-bold text-success">${{ totalPrice }}</div>
    </div>
    <button @click="clearSelection" class="btn btn-outline-secondary btn-sm">
      Clear
    </button>
  </div>

  <button
    class="btn btn-primary w-100 fw-bold"
    :disabled="selectedSeats.length === 0"
    @click="confirmSelection"
  >
    Confirm Selection
  </button>
</div>

         
        </div>
      </div>


      <!-- Right: Sidebar (larger now) -->
      <div class="col-lg-4 col-md-5">
        <div class="seat-map card shadow-sm p-3">
          <h5 class="fw-bold mb-3 text-primary">Select Your Seats</h5>

          <!-- Screen -->
          <div class="screen mb-3 text-center fw-semibold">
            ●●● Cabin Screen ●●●
          </div>

          <!-- Legend -->
          <div class="legend d-flex flex-wrap gap-3 mb-3">
            <span class="legend-item">
              <span class="box seat-available"></span> Available
            </span>
            <span class="legend-item">
              <span class="box seat-selected"></span> Selected
            </span>
            <span class="legend-item">
              <span class="box seat-occupied"></span> Occupied
            </span>
            <span class="legend-item">
              <span class="box seat-premium"></span> Premium
            </span>
          </div>

          <!-- Seat grid -->
          <div class="seat-grid">
            <div v-for="row in rows" :key="row" class="seats-row">
              <span class="row-label">{{ row }}</span>

              <!-- Left block (ABC) -->
              <div v-for="col in 3" :key="row + col" :class="['seat', seatClass(row + col)]"
                @click="toggleSeat(row + col)">
                {{ row + col }}
              </div>

              <!-- Aisle -->
              <div class="aisle"></div>

              <!-- Right block (DEF) -->
              <div v-for="col in [4, 5, 6]" :key="row + col" :class="['seat', seatClass(row + col)]"
                @click="toggleSeat(row + col)">
                {{ row + col }}
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

</template>

<script>
import seaticon from "../../frontend/images/seat.png";
export default {
  name: "Seats",
  data() {
    return {
      rows: ["A", "B", "C", "D", "E", "F"],
      maxSeats: 6,
      selectedSeats: [],
      occupiedSeats: ["A1", "B3", "D5"],
      premiumSeats: ["C2", "E4"],
      seatPrice: 50,
      premiumPrice: 90,
      seaticon
    };
  },
  computed: {
    totalPrice() {
      return this.selectedSeats.reduce((sum, seat) => {
        return (
          sum + (this.premiumSeats.includes(seat) ? this.premiumPrice : this.seatPrice)
        );
      }, 0);
    },
  },
  methods: {
    seatClass(seat) {
      if (this.occupiedSeats.includes(seat)) return "seat-occupied";
      if (this.selectedSeats.includes(seat)) return "seat-selected";
      if (this.premiumSeats.includes(seat)) return "seat-premium";
      return "seat-available";
    },
    toggleSeat(seat) {
      if (this.occupiedSeats.includes(seat)) return;
      if (this.selectedSeats.includes(seat)) {
        this.selectedSeats = this.selectedSeats.filter((s) => s !== seat);
      } else {
        if (this.selectedSeats.length < this.maxSeats) {
          this.selectedSeats.push(seat);
        } else {
          alert(`You can only select up to ${this.maxSeats} seats.`);
        }
      }
    },
    clearSelection() {
      this.selectedSeats = [];
    },
    confirmSelection() {
      alert(
        `You selected: ${this.selectedSeats.join(", ")} (Total: $${this.totalPrice})`
      );
    },
  },
};
</script>

<style scoped>
.flight-container {
  max-width: 1200px;
  margin: auto;
  padding: 20px 0;
}

/* Seat map styling */
.seat-map {
  border-radius: 12px;
}

.screen {
  background: #f8f9fa;
  padding: 6px 10px;
  border-radius: 8px;
  font-size: 14px;
  color: #6c757d;
}

.seat-grid {
  display: flex;
  flex-direction: column;
  gap: 10px;
}

.seats-row {
  display: flex;
  align-items: center;
  gap: 12px;
}

.row-label {
  width: 20px;
  font-weight: 600;
  text-align: right;
  margin-right: 6px;
}

.aisle {
  width: 30px;
}

.seat {
  width: 40px;
  height: 40px;
  border-radius: 6px;
  font-size: 12px;
  line-height: 40px;
  text-align: center;
  cursor: pointer;
  transition: transform 0.2s ease, background 0.2s ease;
}

.seat:hover {
  transform: scale(1.1);
}

/* Seat states */
.seat-available {
  background: #e9f7ef;
  border: 1px solid #c3e6cb;
}

.seat-selected {
  background: #007bff;
  color: #fff;
  font-weight: bold;
}

.seat-occupied {
  background: #dee2e6;
  color: #6c757d;
  cursor: not-allowed;
}

.seat-premium {
  background: #fff3cd;
  border: 1px solid #ffeeba;
}

/* Legend */
.legend {
  font-size: 14px;
}

.legend-item {
  display: flex;
  align-items: center;
  gap: 6px;
}

.legend-item .box {
  width: 20px;
  height: 20px;
  border-radius: 4px;
  display: inline-block;
}

.legend-item .seat-available {
  background: #e9f7ef;
  border: 1px solid #c3e6cb;
}

.legend-item .seat-selected {
  background: #007bff;
}

.legend-item .seat-occupied {
  background: #dee2e6;
}

.legend-item .seat-premium {
  background: #fff3cd;
  border: 1px solid #ffeeba;
}

/* Sidebar */
.seat-summary {
  border-radius: 12px;
}

.flight-card {
  background: #fff;
  border-radius: 10px;
  box-shadow: 0 0px 0px rgba(0, 0, 0, 0.0) !important;
  margin-bottom: 20px;
  overflow: hidden;
}

/* --- Summary --- */
.flight-summary {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 16px;
  border-bottom: 1px solid #eee;
}

.flight-info {
  display: flex;
  align-items: center;
  gap: 16px;
}

.flight-info img {
  width: 50px;
  height: 50px;
}

.flight-times {
  text-align: center;
}

.flight-times h3 {
  margin: 0;
  font-size: 18px;
  font-weight: 600;
}

.flight-times p {
  margin: 4px 0;
  color: #555;
  font-size: 14px;
}

.price-section {
  text-align: center;
}

.price-section h3 {
  margin: 0;
  color: #e5562d;
}

.book-btn {
  background: #e5562d;
  color: #fff;
  border: none;
  padding: 8px 14px;
  border-radius: 5px;
  cursor: pointer;
  margin-top: 5px;
}
.selected-seat{
  padding: 0px 13px 13px 13px;
}
</style>
