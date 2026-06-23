<!-- Styles stay as you provided -->
<style>
    .icon-menu-wrapper { margin-top: 10px; }
    .flight-search-form {
        background: rgba(255, 255, 255, 0.9);
        backdrop-filter: blur(12px);
        border-radius: 14px;
        box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);
        border: 1px solid rgba(0, 0, 0, 0.05);
        transition: all .3s ease;
    }
    .flight-search-form .form-control, .flight-search-form .form-select {
        border-radius: 10px; border: 1px solid #e2e8f0; padding: 10px 12px; font-size: 14px; background: #f8fafc;
    }
    .swap-btn {
        width: 42px; height: 42px; border-radius: 50%; border: none; background: #f1f5f9; font-size: 18px; cursor: pointer; transition: all .3s ease;
    }
    .swap-btn:hover { background: #1ba3e2; color: white; transform: rotate(180deg); }
    /* ===============================PASSENGER POPUP=============================== */
    .passenger-popup {
        border-radius: 12px;
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.18);
        background: white;
    }

    .passenger-popup button {
        border-radius: 6px;
    }



    .btn-primary { background: linear-gradient(135deg, #1ba3e2, #4cc3ff); border: none; border-radius: 10px; font-weight: 600; }
    /* Ensure popup is hidden by default and uses d-block when active */
    .d-none { display: none !important; }
</style>

<div class="flight-search-form mt-4 p-4">
    <form method="GET" action="{{ route('flights.search') }}">
        <!-- FIRST ROW: Trip Type + Class -->
        <div class="row g-3 mb-3">
            <div class="col-md-2">
                <select class="form-select" id="trip_type" name="trip_type">
                    <option value="oneway" <?= (isset($searchParams['trip_type']) && $searchParams['trip_type'] == 'oneway') ? 'selected' : '' ?>>One Way</option>
                    <option value="round" <?= (isset($searchParams['trip_type']) && $searchParams['trip_type'] == 'round') ? 'selected' : '' ?>>Round Trip</option>
                </select>
            </div>
            <div class="col-md-2">
                <select class="form-select" id="travel_class" name="travel_class">
                    <option value="E" <?= (isset($searchParams['Cabin']) && $searchParams['Cabin'] == 'E') ? 'selected' : '' ?>>Economy</option>
                    <option value="B" <?= (isset($searchParams['Cabin']) && $searchParams['Cabin'] == 'B') ? 'selected' : '' ?>>Business</option>
                    <option value="F" <?= (isset($searchParams['Cabin']) && $searchParams['Cabin'] == 'F') ? 'selected' : '' ?>>First Class</option>
                </select>
            </div>
        </div>

        <!-- SECOND ROW: Inputs -->
        <div class="row g-3 align-items-end">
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
          
            <div class="col-md-2">
                <input type="text" class="form-control" id="trip_date" name="trip_date"  placeholder="Select Date(s)" readonly required>
            </div>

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
                            <span class="" id="adult-count"><?= isset($searchParams['ADT']) ? $searchParams['ADT'] : '1' ?></span>
                            <button type="button" class="btn btn-sm btn-outline-secondary increment" data-type="adult">+</button>
                        </div>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span>Children</span>
                        <div>
                            <button type="button" class="btn btn-sm btn-outline-secondary decrement" data-type="child">-</button>
                            <span class="" id="child-count"><?= isset($searchParams['CHD']) ? $searchParams['CHD'] : '0' ?></span>
                            <button type="button" class="btn btn-sm btn-outline-secondary increment" data-type="child">+</button>
                        </div>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span>Infants</span>
                        <div>
                            <button type="button" class="btn btn-sm btn-outline-secondary decrement" data-type="infant">-</button>
                            <span class="" id="infant-count"><?= isset($searchParams['INF']) ? $searchParams['INF'] : '0' ?></span>
                            <button type="button" class="btn btn-sm btn-outline-secondary increment" data-type="infant">+</button>
                        </div>
                    </div>
                    <button type="button" class="btn btn-primary w-100 mt-2" id="passengerDone">Done</button>
                </div>
            </div>

            <div class="col-md-1">
                <button type="submit" class="btn btn-primary w-100">🔍</button>
            </div>
        </div>
    </form>
</div>

<!-- Scripts -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://code.jquery.com/ui/1.13.2/jquery-ui.min.js"></script>
<link rel="stylesheet" href="https://code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

<script>
$(document).ready(function() {
    /* 1. Airport Autocomplete */
    function initAirportAutocomplete(inputSelector, hiddenSelector) {
        $(inputSelector).autocomplete({
            source: function(request, response) {
                $.getJSON("{{ route('airports.autocomplete') }}", { q: request.term }, data => {
                    response($.map(data, item => ({
                        label: `${item.city} (${item.iata}) - ${item.name}`,
                        value: `${item.city} (${item.iata})`,
                        code: item.iata
                    })));
                });
            },
            select: function(event, ui) {
                $(hiddenSelector).val(ui.item.code);
            }
        });
    }
    initAirportAutocomplete("#from", "#from_code");
    initAirportAutocomplete("#to", "#to_code");
/* 2. Date Picker Logic */
let datePicker;

function initDatePicker() {
    const type = $('#trip_type').val();
    
    // Destroy existing instance to prevent memory leaks and configuration conflicts
    if (datePicker) {
        datePicker.destroy();
    }

    datePicker = flatpickr("#trip_date", {
        // Switch between range selection for round trips and single date for one-way
        mode: type === "round" ? "range" : "single",
        
        // Use PHP to set the minimum selectable date, wrapped in quotes for JS
        minDate: "<?= htmlspecialchars($searchParams['onward_date'] ?? date('Y-m-d')) ?>",
        
        dateFormat: "Y-m-d",
        
        // Optional: Pre-fill the date if it exists in searchParams
        defaultDate: type === "round" 
            ? ["<?= $searchParams['onward_date'] ?? '' ?>", "<?= $searchParams['return_date'] ?? '' ?>"]
            : "<?= $searchParams['onward_date'] ?? '' ?>",

        onClose: function(selectedDates) {
            // Logic to ensure the user doesn't leave a round trip with only one date selected
            if (type === "round" && selectedDates.length < 2) {
                console.warn("Please select a return date.");
            }
        }
    });
}

// Initialize on page load
$(document).ready(function() {
    initDatePicker();

    // Re-initialize whenever the trip type (One Way / Round Trip) changes
    $('#trip_type').on('change', function() {
        // Clear the input value when switching modes to avoid date format conflicts
        $('#trip_date').val(''); 
        initDatePicker();
    });
});

    /* 3. Passenger Popup Logic */
    const counters = { adult: <?= isset($searchParams['ADT']) ? $searchParams['ADT'] : '1' ?>, child: <?= isset($searchParams['CHD']) ? $searchParams['CHD'] : '0' ?>, infant: <?= isset($searchParams['INF']) ? $searchParams['INF'] : '0' ?> };
    
    $('#passengerBtn').on('click', function(e) {
        e.stopPropagation();
        $('.passenger-popup').toggleClass('block');
    });

    $('#passengerDone').on('click', () => $('.passenger-popup').addClass('d-none'));

    $(document).on('click', function(e) {
        if (!$(e.target).closest('.passenger-popup, #passengerBtn').length) {
            $('.passenger-popup').addClass('d-none');
        }
    });

    $('.increment, .decrement').on('click', function() {
        const type = $(this).data('type');
        const isPlus = $(this).hasClass('increment');
        const total = counters.adult + counters.child + counters.infant;

        if (isPlus) {
            if (total >= 9) return;
            if (type === 'infant' && (counters.infant >= counters.adult || counters.infant >= 2)) return;
            counters[type]++;
        } else {
            if (type === 'adult' && counters.adult <= 1) return;
            if (counters[type] <= 0) return;
            counters[type]--;
            if (type === 'adult' && counters.infant > counters.adult) counters.infant = counters.adult;
        }

        updateUI();
    });

    function updateUI() {
        $('#adult-count').text(counters.adult);
        $('#child-count').text(counters.child);
        $('#infant-count').text(counters.infant);
        $('#passenger_adt').val(counters.adult);
        $('#passenger_chd').val(counters.child);
        $('#passenger_inf').val(counters.infant);

        let str = `${counters.adult} Adult${counters.adult > 1 ? 's' : ''}`;
        if (counters.child > 0) str += `, ${counters.child} Child`;
        if (counters.infant > 0) str += `, ${counters.infant} Infant`;
        $('#passengers_display').val(str);
    }

    /* 4. Swap Logic */
    $('#swapAirports').on('click', function() {
        const fV = $('#from').val(), fC = $('#from_code').val();
        $('#from').val($('#to').val());
        $('#from_code').val($('#to_code').val());
        $('#to').val(fV);
        $('#to_code').val(fC);
    });
});
</script>