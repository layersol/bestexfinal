<style>
    .icon-menu-wrapper {
        margin-top: 10px;
    }

    /* ===============================
FLIGHT SEARCH FORM CONTAINER
=============================== */

    .flight-search-form {
        background: rgba(255, 255, 255, 0.9);
        backdrop-filter: blur(12px);
        border-radius: 14px;
        box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);
        border: 1px solid rgba(0, 0, 0, 0.05);
        transition: all .3s ease;
    }

    .flight-search-form:hover {
        box-shadow: 0 18px 45px rgba(0, 0, 0, 0.2);
    }

    /* ===============================
INPUTS
=============================== */

    .flight-search-form .form-control,
    .flight-search-form .form-select {
        border-radius: 10px;
        border: 1px solid #e2e8f0;
        padding: 10px 12px;
        font-size: 14px;
        transition: all .2s ease;
        background: #f8fafc;
    }

    .flight-search-form .form-control:focus,
    .flight-search-form .form-select:focus {
        border-color: #1ba3e2;
        box-shadow: 0 0 0 3px rgba(27, 163, 226, 0.15);
        background: #fff;
    }

    /* ===============================
SWAP BUTTON
=============================== */

    .swap-btn {
        width: 42px;
        height: 42px;
        border-radius: 50%;
        border: none;
        background: #f1f5f9;
        font-size: 18px;
        cursor: pointer;
        transition: all .3s ease;
        box-shadow: 0 5px 12px rgba(0, 0, 0, 0.12);
    }

    .swap-btn:hover {
        background: #1ba3e2;
        color: white;
        transform: rotate(180deg) scale(1.05);
    }

    /* ===============================
PASSENGER SELECT BUTTON
=============================== */

    #passengerBtn {
        /* border-radius: 8px; */
        border: 1px solid #e2e8f0;
        background: #f8fafc;
        transition: all .2s ease;
    }

    #passengerBtn:hover {
        background: #1ba3e2;
        color: white;
        border-color: #1ba3e2;
    }

    /* ===============================PASSENGER POPUP=============================== */
    .passenger-popup {
        border-radius: 12px;
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.18);
        background: white;
    }

    .passenger-popup button {
        border-radius: 6px;
    }

    /* ===============================
SEARCH BUTTON
=============================== */

    .btn-primary {
        background: linear-gradient(135deg, #1ba3e2, #4cc3ff);
        border: none;
        border-radius: 10px;
        font-weight: 600;
        font-size: 16px;
        transition: all .25s ease;
    }

    .btn-primary:hover {
        background: linear-gradient(135deg, #0f8cc9, #1ba3e2);
        transform: translateY(-1px);
        box-shadow: 0 8px 20px rgba(27, 163, 226, 0.35);
    }

    /* ===============================
AUTOCOMPLETE DROPDOWN
=============================== */

    .ui-autocomplete {
        border-radius: 10px;
        border: none;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
        font-size: 14px;
    }

    .ui-menu-item-wrapper {
        padding: 10px 14px;
    }

    .ui-menu-item-wrapper.ui-state-active {
        background: #1ba3e2;
        color: white;
    }

    /* ===============================
MOBILE IMPROVEMENTS
=============================== */

    @media (max-width:768px) {

        .flight-search-form {
            padding: 20px 15px;
            border-radius: 12px;
        }

        .swap-btn {
            width: 36px;
            height: 36px;
            font-size: 16px;
        }

        .btn-primary {
            font-size: 15px;
        }

    }

    /* ===============================
FLATPICKR CALENDAR (YOUR STYLE)
=============================== */

    .flatpickr-calendar {
        background: rgba(255, 255, 255, 0.9);
        backdrop-filter: blur(10px);
        border-radius: 16px;
        border: none;
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.18);
        font-family: Inter, system-ui;
    }

    .flatpickr-months {
        background: linear-gradient(135deg, #1ba3e2, #4cc3ff);
        border-radius: 16px 16px 0 0;
    }

    .flatpickr-current-month {
        color: white;
        font-weight: 600;
    }

    .flatpickr-prev-month svg,
    .flatpickr-next-month svg {
        fill: white;
    }

    .flatpickr-day {
        border-radius: 10px;
        transition: all .2s ease;
    }

    .flatpickr-day:hover {
        background: #e6f6ff;
        color: #1ba3e2;
    }

    .flatpickr-day.selected,
    .flatpickr-day.startRange,
    .flatpickr-day.endRange {
        background: #1ba3e2;
        border-color: #1ba3e2;
        color: white;
    }

    .flatpickr-day.inRange {
        background: #dff3ff;
        color: #1ba3e2;
    }

    .flatpickr-day:nth-child(7n+1) {
        color: #ff3b3b;
        font-weight: 600;
    }

    .flatpickr-day:nth-child(7n+1):hover {
        background: #ffeaea;
    }

    .flatpickr-day:nth-child(7n+1).selected {
        background: #ff3b3b;
        border-color: #ff3b3b;
        color: white;
    }

    .flatpickr-day.today {
        border: 2px solid #1ba3e2;
    }
</style>
<?php 

if(isset($searchParams)) {
print_r($searchParams);
}else
{

}


?>

<div class="flight-search-form mt-4 p-4 bg-white shadow rounded">
    <form method="GET" action="{{ route('flights.search') }}">
        <!-- ===== FIRST ROW: Trip Type + Class ===== -->
        <div class="row g-3 mb-3">
            <div class="col-md-2">
                <!-- ===========Trip Type=========== -->
                <select class="form-select" id="trip_type" name="trip_type">
                   <option value="oneway" <?= (isset($searchParams['trip_type']) && $searchParams['trip_type'] == 'oneway') ? 'selected' : '' ?>>One Way</option>
            <option value="round" <?= (isset($searchParams['trip_type']) && $searchParams['trip_type'] == 'round') ? 'selected' : '' ?>>Round Trip</option>
                </select>
            </div>

            <div class="col-md-2">
                <!-- ===========Trip class =========== -->
                <select class="form-select" id="travel_class" name="travel_class">
                   <option value="E" <?= (isset($searchParams['Cabin']) && $searchParams['Cabin'] == 'E') ? 'selected' : '' ?>>Economy</option>
            <option value="B" <?= (isset($searchParams['Cabin']) && $searchParams['Cabin'] == 'B') ? 'selected' : '' ?>>Business</option>
            <option value="F" <?= (isset($searchParams['Cabin']) && $searchParams['Cabin'] == 'F') ? 'selected' : '' ?>>First Class</option>
                </select>
            </div>

        </div>

        <!-- ===== SECOND ROW: From, To, Date, Passengers, Submit ===== -->
        <div class="row g-3 align-items-end">
            <!-- Departure -->
            <div class="col-md-3">
                <!-- <label for="from" class="form-label">From</label> -->
                <input type="text" class="form-control" id="from" name="from" value="<?= isset($searchParams['airportsfrom']) ? $searchParams['airportsfrom'] : '' ?>" placeholder="🛫 Flying From" required>
                <input type="hidden" id="from_code" name="from_code" value="<?= isset($searchParams['from']) ? $searchParams['from'] : '' ?>">
            </div>
            <!-- Swap -->
            <div class="col-md-1 d-flex align-items-center justify-content-center">
                <button type="button" id="swapAirports" class="swap-btn">⇄</button>
            </div>
            <!-- Arrival -->
            <div class="col-md-3">
                <!-- <label for="to" class="form-label">To</label> -->
                <input type="text" class="form-control" id="to" name="to" value="<?= isset($searchParams['airportsto']) ? $searchParams['airportsto'] : '' ?>" placeholder="🛬 Destination To" required>
                <input type="hidden" id="to_code" name="to_code" value="<?= isset($searchParams['to']) ? $searchParams['to'] : '' ?>">
            </div>

            <!-- Trip Date -->
            <div class="col-md-2">
                <!-- <label for="trip_date" class="form-label">Select Date</label> -->
               
              <input type="text" 
           class="form-control" 
           id="trip_date" 
           name="trip_date" 
           value="<?= htmlspecialchars($searchParams['onward_date'] ?? date('Y-m-d')) ?><?= isset($searchParams['return_date']) && $searchParams['trip_type'] == 'round' ? ' - ' . $searchParams['return_date'] : '' ?>" 
           placeholder="📅 Select Date(s)">
           
            </div>

            <!-- Passengers -->
            <div class="col-md-2 position-relative">
                <div class="input-group">
                    <input type="text" class="form-control" id="passengers" readonly value="<?= isset($searchParams['ADT']) ? $searchParams['ADT'] : '1' ?> Adults <?= isset($searchParams['CHD']) ? $searchParams['CHD'] : '0' ?> Children <?= isset($searchParams['INF']) ? $searchParams['INF'] : '0' ?> Infants">
                    <input type="hidden" name="passengers[ADT]" id="passenger_adt" value="<?= isset($searchParams['ADT']) ? $searchParams['ADT'] : '1' ?>">
                    <input type="hidden" name="passengers[CHD]" id="passenger_chd" value="<?= isset($searchParams['CHD']) ? $searchParams['CHD'] : '0' ?>">
                    <input type="hidden" name="passengers[INF]" id="passenger_inf" value="<?= isset($searchParams['INF']) ? $searchParams['INF'] : '0' ?>">
                    <button class="btn btn-outline-secondary" type="button" id="passengerBtn">Select</button>
                </div>

                <div class="passenger-popup p-3 bg-light border rounded shadow d-none position-absolute w-100" style="z-index: 1000; top: 60px;">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span>Adults</span>
                        <div>
                            <button type="button" class="btn btn-sm btn-outline-secondary decrement" data-type="adult">-</button>
                            <span class="" id="adult-count">1</span>
                            <button type="button" class="btn btn-sm btn-outline-secondary increment" data-type="adult">+</button>
                        </div>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span>Children</span>
                        <div>
                            <button type="button" class="btn btn-sm btn-outline-secondary decrement" data-type="child">-</button>
                            <span class="" id="child-count">0</span>
                            <button type="button" class="btn btn-sm btn-outline-secondary increment" data-type="child">+</button>
                        </div>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span>Infants</span>
                        <div>
                            <button type="button" class="btn btn-sm btn-outline-secondary decrement" data-type="infant">-</button>
                            <span class="" id="infant-count">0</span>
                            <button type="button" class="btn btn-sm btn-outline-secondary increment" data-type="infant">+</button>
                        </div>
                    </div>
                    <button type="button" class="btn btn-primary w-100 mt-2" id="passengerDone">Done</button>
                </div>
            </div>

            <!-- Submit -->
            <div class="col-md-1">
                <button type="submit" class="btn btn-primary w-100">🔍</button>
            </div>
        </div>
        <div class="row g-3 mb-3">



            <div class="col-md-2 pt-2">
                <!-- ===========Add Direct flight=========== -->
                <input type="checkbox" class="form-check-input" id="direct_flight" name="direct_flight">
                <label class="form-check-label" for="direct_flight">Direct Only</label>
            </div>
        </div>
    </form>
</div>

<link href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<link rel="stylesheet" href="https://code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/themes/material_blue.css">
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://code.jquery.com/ui/1.13.2/jquery-ui.min.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", function() {

        /* =========================================================
         * AIRPORT AUTOCOMPLETE (Reusable)
         * ========================================================= */
        function initAirportAutocomplete(input, hiddenCode) {
            $(input).autocomplete({
                minLength: 2,
                delay: 300,
                source: function(request, response) {
                    $.getJSON("{{ route('airports.autocomplete') }}", {
                        q: request.term
                    }).done(function(data) {
                        response($.map(data, function(item) {
                            return {
                                label: item.city + " (" + item.iata + ") - " + item.name,
                                value: item.city + " (" + item.iata + ")",
                                code: item.iata
                            };
                        }));
                    }).fail(function() {
                        response([]);
                    });
                },
                select: function(event, ui) {
                    $(input).val(ui.item.value);
                    $(hiddenCode).val(ui.item.code);
                    return false;
                }
            });
        }

        initAirportAutocomplete("#from", "#from_code");
        initAirportAutocomplete("#to", "#to_code");

        /* =========================================================
         * PASSENGER POPUP - FIXED & OPTIMIZED
         * ========================================================= */
        /* === 2. PASSENGER POPUP LOGIC === */
        const MAX_PASSENGERS = 9;
        const MAX_INFANTS = 2;
        const passengerBtn = document.getElementById("passengerBtn");
        const passengerPopup = document.querySelector(".passenger-popup");
        const passengerInput = document.getElementById("passengers");

        const counters = {
            adult: {
                value: 1,
                el: document.getElementById("adult-count")
            },
            child: {
                value: 0,
                el: document.getElementById("child-count")
            },
            infant: {
                value: 0,
                el: document.getElementById("infant-count")
            }
        };

        function updatePassengerUI() {
            // Sync Hidden Inputs for Form Submission
            document.getElementById("passenger_adt").value = counters.adult.value;
            document.getElementById("passenger_chd").value = counters.child.value;
            document.getElementById("passenger_inf").value = counters.infant.value;

            // Sync Popup Text
            counters.adult.el.textContent = counters.adult.value;
            counters.child.el.textContent = counters.child.value;
            counters.infant.el.textContent = counters.infant.value;

            // Sync Main Input Display
            let parts = [];
            parts.push(`${counters.adult.value} Adult${counters.adult.value > 1 ? 's' : ''}`);
            if (counters.child.value > 0) parts.push(`${counters.child.value} Child${counters.child.value > 1 ? 'ren' : ''}`);
            if (counters.infant.value > 0) parts.push(`${counters.infant.value} Infant${counters.infant.value > 1 ? 's' : ''}`);
            passengerInput.value = parts.join(", ");
        }

        // Toggle logic
        passengerBtn.addEventListener("click", function(e) {
            e.preventDefault();
            e.stopPropagation();
            passengerPopup.classList.toggle("d-none");
        });

        // Close logic
        document.getElementById("passengerDone").addEventListener("click", () => passengerPopup.classList.add("d-none"));
        document.addEventListener("click", (e) => {
            if (!passengerPopup.contains(e.target) && e.target !== passengerBtn) {
                passengerPopup.classList.add("d-none");
            }
        });
        passengerPopup.addEventListener("click", (e) => e.stopPropagation());

        // Plus / Minus Buttons
        document.querySelectorAll(".increment, .decrement").forEach(btn => {
            btn.addEventListener("click", function(e) {
                e.preventDefault();
                const type = this.dataset.type;
                const isPlus = this.classList.contains("increment");

                if (isPlus) {
                    const total = counters.adult.value + counters.child.value + counters.infant.value;
                    if (total >= MAX_PASSENGERS) return;
                    if (type === "infant") {
                        if (counters.infant.value >= MAX_INFANTS || counters.infant.value >= counters.adult.value) return;
                    }
                    counters[type].value++;
                } else {
                    if (type === "adult" && counters.adult.value <= 1) return;
                    if (type !== "adult" && counters[type].value <= 0) return;
                    counters[type].value--;

                    // Infant safety rule: Infants cannot exceed adults
                    if (type === "adult" && counters.infant.value > counters.adult.value) {
                        counters.infant.value = counters.adult.value;
                    }
                }
                updatePassengerUI();
            });
        });
        /* =========================================================
         * TRIP TYPE & DATE PICKER
         * ========================================================= */

        const tripType = document.getElementById("trip_type");
      
        const tripDate = document.getElementById("trip_date");
        let datePicker;

        function initDatePicker() {
            if (datePicker) {
                datePicker.destroy();
            }

            datePicker = flatpickr(tripDate, {
                dateFormat: "Y-m-d",
                minDate: "today",
                mode: tripType.value === "round" ? "range" : "single"
            });

            tripDate.value = "";
        }

        initDatePicker();

        tripType.addEventListener("change", initDatePicker);

    });

    /* ======================================   SWAP AIRPORTS   ====================================== */

    document.getElementById("swapAirports").addEventListener("click", function() {

        let from = document.getElementById("from");
        let to = document.getElementById("to");

        let fromCode = document.getElementById("from_code");
        let toCode = document.getElementById("to_code");

        let tempValue = from.value;
        from.value = to.value;
        to.value = tempValue;

        let tempCode = fromCode.value;
        fromCode.value = toCode.value;
        toCode.value = tempCode;

    });
</script>