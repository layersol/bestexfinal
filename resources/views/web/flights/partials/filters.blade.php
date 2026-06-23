<style>
@media(max-width:768px){
    .btn-apply-mobile {
        display: block; /* Show only on mobile */
    }
    
    /* Hide the floating blue bar when the filter panel is open */
    body.filter-open .floating-bottom-bar {
        display: none !important;
    }
}

    .filters{
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 3px 10px rgba(0, 0, 0, 0.08);
    padding: 8px;
    height: 780px;
}

.filter-title{
  font-weight:700;
  margin-bottom:15px;
}

.filter-block{
  margin-bottom:18px;
}

.filter-block label{
  font-weight:600;
  display:block;
  margin-bottom:6px;
  text-align: left;
}

.filter-value{
  text-align:right;
  font-weight:600;
  color:#007bff;
}

.check{
  display:flex;
  align-items:center;
  gap:8px;
  margin:6px 0;
  cursor:pointer;
  font-size:14px;
}

.check input{
  accent-color:#007bff;
}

.airline img{
  width:26px;
}

input[type=range]{
  width:100%;
  accent-color:#007bff;
}

#clearFilters{
  width:100%;
  padding:10px;
  border-radius:8px;
  border:1px solid #ccc;
  background:orange;
  font-weight:600;
}

@media(max-width:768px){
  .filter-panel{
    position:fixed;
    bottom:0;
    left:0;
    right:0;
    top:auto;
    height:85vh;
    overflow:auto;
    z-index:3000;
    display:none;
  }
  .filter-panel.show{display:block}
}

</style>
<!-- ===== LEFT FILTER PANEL ===== -->

  <h5 class="filter-title">Filters</h5>

  <!-- PRICE -->
  <div class="filter-block">
    <label>Max Price</label>
    <input type="range" id="priceFilter" min="0" max="500000" step="500" value="500000">
    <div class="filter-value">₹ <span id="priceVal">500000</span></div>
  </div>

  <!-- DURATION -->
  <div class="filter-block">
    <label>Max Duration</label>
    <input type="range" id="durationFilter" min="60" max="1800" step="30" value="1800">
    <div class="filter-value">Up To <span id="durationVal">30h</span></div>
  </div>

  <!-- DEPARTURE TIME -->
  <div class="filter-block">
    <label>Departure Time</label>
    <div class="check"><input type="checkbox" class="dep" value="0-6"> Night (00–06)</div>
    <div class="check"><input type="checkbox" class="dep" value="6-12"> Morning (06–12)</div>
    <div class="check"><input type="checkbox" class="dep" value="12-18"> Afternoon (12–18)</div>
    <div class="check"><input type="checkbox" class="dep" value="18-24"> Evening (18–24)</div>
  </div>

  <!-- STOPS -->
  <div class="filter-block">
    <label>Stops</label>
    <div class="check"><input type="checkbox" class="stop" value="0"> Non-stop</div>
    <div class="check"><input type="checkbox" class="stop" value="1"> 1 Stop</div>
    <div class="check"><input type="checkbox" class="stop" value="2"> 2+ Stops</div>
  </div>

  <!-- AIRLINES -->
  <div class="filter-block">
    <label>Airlines</label>

    <!-- Example -->
    <div class="check airline">
      <input type="checkbox" class="air" value="EK">
      <img src="https://assets.duffel.com/img/airlines/for-light-background/full-color-logo/EK.svg">
      Emirates
    </div>

    <div class="check airline">
      <input type="checkbox" class="air" value="QR">
      <img src="https://assets.duffel.com/img/airlines/for-light-background/full-color-logo/QR.svg">
      Qatar
    </div>
  </div>

  
    <button id="clearFilters">Clear All</button>

<script>
const cards = document.querySelectorAll('.flight-card');

function h(m){return Math.floor(m/60)+'h'}

priceFilter.oninput=()=>priceVal.textContent=priceFilter.value;
durationFilter.oninput=()=>durationVal.textContent=h(durationFilter.value);

function applyFilters(){
  const maxP=+priceFilter.value;
  const maxD=+durationFilter.value;
  const air=[...document.querySelectorAll('.air:checked')].map(e=>e.value);
  const stop=[...document.querySelectorAll('.stop:checked')].map(e=>e.value);
  const dep=[...document.querySelectorAll('.dep:checked')].map(e=>e.value);

  cards.forEach(c=>{
    let show=true;
    if(+c.dataset.price>maxP)show=false;
    if(+c.dataset.duration>maxD)show=false;
    if(air.length&&!air.includes(c.dataset.airline))show=false;
    if(stop.length&&!stop.includes(c.dataset.stops))show=false;

    if(dep.length){
      const h=+c.dataset.deptime;
      show=dep.some(r=>{
        const[a,b]=r.split('-').map(Number);
        return h>=a&&h<b;
      });
    }

    c.style.display=show?'':'none';
  });
}

document.querySelectorAll(
  'input[type=range],input[type=checkbox]'
).forEach(e=>e.addEventListener('input',applyFilters));

clearFilters.onclick=()=>{
  document.querySelectorAll('input[type=checkbox]').forEach(c=>c.checked=false);
  applyFilters();
};

// Function to close the panel and restore the blue bar
function closeFilters() {
    const panel = document.querySelector('.filter-panel');
    if (panel) panel.classList.remove('show');
    document.body.classList.remove('filter-open');
}

// Logic for the Apply button
document.getElementById('applyFiltersBtn').onclick = () => {
    applyFilters(); // Runs your existing filter logic
    closeFilters(); // Closes the panel and shows the blue bar again
};

// CRITICAL: Update your code that opens the filter to include this:
// document.body.classList.add('filter-open');
</script>

