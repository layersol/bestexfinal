<template>
  <header>
    <div class="topbar">
      <div class="logo">
        <a href="/"> <img :src="logo" alt="SabreTrips Logo" /></a>
      </div>
      <nav>
        <ul>
          <li><a href="#">Flights</a></li>
          <li><a href="#">Destinations</a></li>
          <li><a href="#">Top Deals</a></li>
          <li><a href="#">Experiences</a></li>
        </ul>
      </nav>
      <div class="topbar-right">
        <!-- language, currency, login -->
       
      <select id="currencySelect" onchange="changeCurrency(this.value)">
      <option value="AUD">AUD - Australian Dollar</option>
      <option value="USD">USD - US Dollar</option>
      <option value="EUR">EUR - Euro</option>
      <option value="GBP">GBP - British Pound</option>
      <option value="PKR">PKR - Pakistani Rupee</option>
    </select>
        <div class="login-btn"><a href="/login">Login</a></div>
      </div>
    </div>
  </header>
</template>

<script>
import logo from "../../frontend/images/sabretrips-logo.jpg";

export default {
  name: "Header",
  data() {
    return {
      logo,
      selectedCurrency: localStorage.getItem("selectedCurrency") || "AUD",
      currencies: ["AUD", "USD", "EUR", "GBP", "PKR"]
    };
  },
  methods: {
    changeCurrency(currency) {
      this.selectedCurrency = currency;
      localStorage.setItem("selectedCurrency", currency);
      alert("Currency changed to: " + currency);
      // You can trigger a re-render or API update here if needed
    }
  }
};
</script>

<style>

.topbar-right {
  display: flex;
  align-items: center;
  gap: 15px;
}

.currency-selector select {
  padding: 6px 12px;
  border: 1px solid #ddd;
  border-radius: 4px;
  font-size: 14px;
  background: white;
  cursor: pointer;
}

.login-btn a {
  color: #007bff;
  text-decoration: none;
  font-weight: 500;
}
</style>
