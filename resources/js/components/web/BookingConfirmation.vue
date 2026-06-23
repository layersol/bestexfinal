<template>
  <div class="confirmation-container">
    <h2 class="text-center mb-3">Booking Confirmation</h2>

    <div v-if="!bookingData">
      <p>No booking data found. Please fill the form first.</p>
      <a href="/booking-form" class="btn">Go Back to Form</a>
    </div>

    <div v-else>
      <div class="card mb-3">
        <h3>Customer Information</h3>
        <ul>
          <li><strong>Name:</strong> {{ bookingData.customer.first_name }} {{ bookingData.customer.last_name }}</li>
          <li><strong>Email:</strong> {{ bookingData.customer.email }}</li>
          <li><strong>Phone:</strong> {{ bookingData.customer.phone }}</li>
          <li><strong>Payment:</strong> {{ formatPayment(bookingData.customer.payment_method) }}</li>
        </ul>
      </div>

      <div class="card mb-3">
        <h3>Flight Information</h3>
        <ul>
          <li><strong>Airline:</strong> {{ bookingData.selectedFlight.airline }}</li>
          <li><strong>From:</strong> {{ bookingData.selectedFlight.from }}</li>
          <li><strong>To:</strong> {{ bookingData.selectedFlight.to }}</li>
          <li><strong>Date:</strong> {{ bookingData.selectedFlight.date }}</li>
          <li><strong>Price:</strong> ${{ bookingData.selectedFlight.price }}</li>
        </ul>
      </div>

      <div class="card mb-3">
        <h3>Extra Options</h3>
        <ul>
          <li>Seat Selection: {{ bookingData.options.chooseSeat ? "Yes" : "No" }}</li>
          <li>Extra Baggage: {{ bookingData.options.extraBags ? "Yes" : "No" }}</li>
        </ul>
      </div>

      <div class="text-center">
        <button class="btn" @click="clearBooking">Clear Data & Start Over</button>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  name: "BookingConfirmation",
  data() {
    return {
      bookingData: null,
    };
  },
  mounted() {
    const stored = localStorage.getItem("bookingData");
    if (stored) {
      this.bookingData = JSON.parse(stored);
    }
  },
  methods: {
    formatPayment(method) {
      return method === "pay_now" ? "Pay Now" : "Pay Later";
    },
    clearBooking() {
      localStorage.removeItem("bookingData");
      alert("Booking cleared!");
      window.location.href = "/booking-form";
    },
  },
};
</script>

<style scoped>
.confirmation-container {
  max-width: 800px;
  margin: 0 auto;
  padding: 20px;
  font-family: system-ui, sans-serif;
}

.card {
  background: #fff;
  border-radius: 10px;
  padding: 20px;
  margin-bottom: 20px;
  box-shadow: 0 2px 5px rgba(0,0,0,0.1);
}

ul {
  list-style: none;
  padding: 0;
  margin: 0;
}

li {
  margin-bottom: 6px;
}

.btn {
  background: #007bff;
  color: white;
  border: none;
  padding: 10px 25px;
  border-radius: 8px;
  cursor: pointer;
}

.btn:hover {
  background: #0056b3;
}
</style>
