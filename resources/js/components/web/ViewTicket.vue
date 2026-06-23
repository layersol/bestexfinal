<template>
  <div class="wrapper">

    <!-- TOP BUTTON (NOT PRINTED) -->
    <div class="no-print top-buttons">
      <a href="/" class="btn btn-blue">Back to Home</a>
    </div>

    <!-- PDF CONTENT -->
    <main id="ticket-content" class="pdf-area">

      <!-- HEADER -->
      <div class="header">
        <div class="logo-box">
          <div class="logo-title">LOGO</div>
          <small>Your Company Name</small>
        </div>

        <div class="contact-box">
          <strong>Email:</strong> support@example.com <br />
          <strong>Phone:</strong> 000-0000000
        </div>
      </div>

      <!-- PAYMENT -->
      
      <table>
        <tr>
          <th>Pay With</th>
          <th>Method</th>
          <th>Action</th>
          <th>Currency</th>
        </tr>
        <tr>
          <td>Wallet</td>
          <td>
            <img src="https://cdn-icons-png.flaticon.com/512/891/891462.png" width="18" />
            Wallet Balance
          </td>
          <td class="no-print">
            <a href="#" class="btn btn-green small-btn">Proceed</a>
          </td>
          <td>INR</td>
        </tr>
      </table>

      <!-- BOOKING DETAILS -->
      <div class="section-title">Booking Details</div>
      <table>
        <tr>
          <th>Booking ID</th>
          <th>Reference</th>
          <th>Date</th>
        </tr>
        <tr>
          <td>8</td>
          <td>20251029020703</td>
          <td>2025-10-29</td>
        </tr>
      </table>

      <!-- TRAVELLERS -->
      <div class="section-title">Travellers</div>
      <table>
        <tr>
          <th>No</th>
          <th>SR</th>
          <th>Name</th>
          <th>Passport</th>
          <th>Issue – Expiry</th>
          <th>DOB</th>
        </tr>
        <tr>
          <td>1</td>
          <td>Mr</td>
          <td>QAISER ABBAS<br /><small>email | phone</small></td>
          <td>ABC12345</td>
          <td>01/01/2020 – 01/01/2027</td>
          <td>01/01/1984</td>
        </tr>
      </table>

      <!-- FLIGHTS -->
      <div class="section-title">Flight Details</div>
      <table>
        <tr>
          <th>Type</th>
          <th>Airline</th>
          <th>Departure</th>
          <th>Arrival</th>
          <th>Duration</th>
          <th>Baggage</th>
        </tr>

        <tr>
          <td>Oneway</td>
          <td>AI</td>
          <td>2025-11-01 01:30 PM<br />LHR Airport</td>
          <td>2025-11-02 10:15 AM<br />DXB Airport</td>
          <td>14h 40m</td>
          <td>Cabin: 7KG<br />Check-in: 1PC</td>
        </tr>

        <tr>
          <td>Return</td>
          <td>AI</td>
          <td>2025-11-02 08:25 PM<br />LHR Airport</td>
          <td>2025-11-02 10:15 AM<br />DXB Airport</td>
          <td>1h 50m</td>
          <td>Cabin: 7KG<br />Check-in: 1PC</td>
        </tr>
      </table>

      <!-- FARE -->
      <div class="section-title">Fare</div>
      <table>
        <tr>
          <th>Tax</th>
          <th>Total</th>
        </tr>
        <tr>
          <td>0%</td>
          <td>INR</td>
        </tr>
      </table>

      <!-- FOOTER -->
      <div class="footer">
        © {{ new Date().getFullYear() }} Your Travel Company – All Rights Reserved.
      </div>
    </main>

    <!-- BOTTOM BUTTONS (NOT PRINTED) -->
  <!-- ONE ROW BUTTONS (no Bootstrap required) -->
<div class="no-print bottom-buttons">
  <div class="btn-row">
    <button @click="downloadPDF" class="btn btn-blue">⬇ Download PDF</button>
    <a href="#" class="btn btn-red">Request Cancellation</a>
  </div>
</div>


  </div>
</template>

<script>
import html2pdf from "html2pdf.js";

export default {
  name: "ViewTicket",

  methods: {
    downloadPDF() {
      const element = document.getElementById("ticket-content");
      const options = {
        margin: 5,
        filename: "ticket.pdf",
        html2canvas: { scale: 1.5 },
        jsPDF: { unit: "mm", format: "a4", orientation: "portrait" }
      };
      html2pdf().set(options).from(element).save();
    }
  }
};
</script>

<style scoped>
/* -------- PRINT HIDE -------- */
@media print {
  .no-print {
    display: none !important;
  }
}

/* -------- LAYOUT -------- */
.wrapper {
  width: 100%;
  display: flex;
  flex-direction: column;
  align-items: center;
}

.pdf-area {
  width: 100%;
  max-width: 800px; /* A4 safe width */
  background: white;
  padding: 10px;
  border: 1px solid #ddd;
}

/* -------- HEADER -------- */
.header {
  display: flex;
  justify-content: space-between;
  margin-bottom: 10px;
}
.logo-box {
  font-size: 20px;
  font-weight: bold;
}
.contact-box {
  text-align: right;
  font-size: 14px;
}

/* -------- TABLES -------- */
table {
  width: 100%;
  border-collapse: collapse;
  margin-bottom: 10px;
}
th, td {
  border: 1px solid #ccc;
  padding: 6px;
  font-size: 12px;
}
th {
  background: #f0f0f0;
}

/* -------- BUTTONS -------- */
.btn {
  padding: 8px 14px;
  color: white;
  text-decoration: none;
  border-radius: 4px;
  /* display: inline-block; */
}
.btn-blue { background: #e5562d; }
.btn-green { background: #28a745; }
.btn-red { background: #dc3545; }

.small-btn {
  padding: 5px 10px !important;
}

/* -------- TITLES -------- */
.section-title {
  background: #dce9ff;
  padding: 6px;
  font-weight: bold;
  border: 1px solid #ccc;
  margin: 10px 0 5px 0;
}

/* -------- FOOTER -------- */
.footer {
  text-align: center;
  margin-top: 15px;
  font-size: 12px;
  color: #666;
}

/* BUTTON AREAS */
.top-buttons, .bottom-buttons {
  width: 100%;
  max-width: 700px;
  text-align: center;
  margin: 10px 0;
}

.bottom-buttons {
  width: 100%;
  display: flex;
  justify-content: center; /* center the row */
  margin-top: 12px;
}

/* Row container holds the two buttons side-by-side */
.btn-row {
  display: flex;
  gap: 12px;            /* space between buttons */
  width: 100%;
  max-width: 700px;     /* match main ticket width; adjust if needed */
}

/* Make both buttons share available space equally */
.btn-row .btn {
  flex: 1 1 0;
  text-align: center;
  padding: 10px 14px;
  border-radius: 6px;
  color: #fff;
  text-decoration: none;
  border: none;
  cursor: pointer;
  display: inline-block;
}

/* Individual color styles */
.btn-blue { background: #e5562d; }
.btn-red  { background: #dc3545; }

/* Full-width on small screens (stack vertically) */
@media (max-width: 480px) {
  .btn-row {
    flex-direction: column;
  }
}
</style>
