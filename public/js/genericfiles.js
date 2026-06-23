
document.addEventListener("DOMContentLoaded", function () {
  // ==============================
  // Date range picker (Flatpickr)
  // ==============================
  flatpickr("#daterange", {
    mode: "range",
    dateFormat: "Y-m-d",
    minDate: "today",
    altInput: true,
    altFormat: "D, M j, Y",
    showMonths: 2 // Show two months side by side
  });

  // ==============================
  // Travellers popup logic
  // ==============================
  const travellersInput = document.getElementById("travellersInput");
  const travellersPopup = document.getElementById("travellersPopup");
  const cabinSelect = document.getElementById("cabinSelect");
  const doneBtn = document.getElementById("travellersDone");
  let counts = { adults: 1, children: 0, infants: 0 };

  travellersInput.addEventListener("click", () => {
    travellersPopup.classList.toggle("hidden");
    const rect = travellersInput.getBoundingClientRect();
    travellersPopup.style.top = rect.bottom + window.scrollY + "px";
    travellersPopup.style.left = rect.left + window.scrollX + "px";
  });

  document.querySelectorAll(".counter button").forEach(btn => {
    btn.addEventListener("click", () => {
      const type = btn.dataset.target;
      if (btn.classList.contains("plus")) counts[type]++;
      else if (btn.classList.contains("minus") && counts[type] > 0) counts[type]--;
      document.getElementById(type + "Count").textContent = counts[type];
    });
  });

  doneBtn.addEventListener("click", () => {
    const label = `${counts.adults} Adult${counts.adults > 1 ? "s" : ""}`
      + (counts.children > 0 ? `, ${counts.children} Child${counts.children > 1 ? "ren" : ""}` : "")
      + (counts.infants > 0 ? `, ${counts.infants} Infant${counts.infants > 1 ? "s" : ""}` : "")
      + ` · ${cabinSelect.value}`;
    travellersInput.value = label;
    travellersPopup.classList.add("hidden");
  });

  // ==============================
  // Footer year
  // ==============================
  const yearEl = document.getElementById("year");
  if (yearEl) yearEl.textContent = new Date().getFullYear();

  // ==============================
  // Demo search form
  // ==============================
  const searchForm = document.getElementById("searchForm");
  if (searchForm) {
    searchForm.addEventListener("submit", function (e) {
      e.preventDefault();
      const data = new FormData(e.target);
      alert(
        `Searching flights:\nFrom: ${data.get("from")}\nTo: ${data.get("to")}\n(This is a static clone — integrate real API to make functional)`
      );
    });
  }

  // ==============================
  // Hero background slideshow
  // ==============================
  const hero = document.querySelector(".hero");
  if (hero) {
    const images = [
      "https://images.unsplash.com/photo-1542314831-068cd1dbfeeb?auto=format&fit=crop&w=1600&q=60",
      "https://images.unsplash.com/photo-1526778548025-fa2f459cd5c1?auto=format&fit=crop&w=1600&q=60",
      "https://images.unsplash.com/photo-1493558103817-58b2924bce98?auto=format&fit=crop&w=1600&q=60",
      "https://images.unsplash.com/photo-1529070538774-1843cb3265df?auto=format&fit=crop&w=1600&q=60"
    ];
    let current = 0;

    function changeHero() {
      current = (current + 1) % images.length;
      hero.style.backgroundImage = `url('${images[current]}')`;
    }

    // Initial image
    hero.style.backgroundImage = `url('${images[0]}')`;

    // Change every 5 seconds
    setInterval(changeHero, 5000);
  }

  // ==============================
  // Newsletter subscription
  // ==============================
  const subscribeBtn = document.getElementById("subscribeBtn");
  if (subscribeBtn) {
    subscribeBtn.addEventListener("click", function () {
      const email = document.getElementById("newsletterEmail").value;
      const msg = document.getElementById("newsletterMsg");

      const valid = /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);

      if (!valid) {
        msg.textContent = "❌ Please enter a valid email.";
        msg.style.color = "red";
        return;
      }

      msg.textContent = "✅ Thank you for subscribing!";
      msg.style.color = "#00cc66";
      document.getElementById("newsletterEmail").value = "";
    });
  }
});

