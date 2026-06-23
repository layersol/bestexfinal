@php
    $outbound = $recheck['data']['Trips'][0]['Journey'];
    $inbound = $recheck['data']['Trips'][1]['Journey'];

 
@endphp

<div id="flight-list">
@foreach ($outbound as $key => $row)


    @php
        $logo = $row['Provider'] ?? asset('frontend/img/airlines/default.png');
        $stops = max(count($row['Segments'] ?? []) - 1, 0);
        // $departure_airport_code = strtoupper($row['From']);

        $departure = new DateTime($row['DepartureTime']);
        $arrival   = new DateTime($row['ArrivalTime']);
        $interval  = $departure->diff($arrival);
        $hours     = ($interval->days * 24) + $interval->h;
        $minutes   = $interval->i;


       $in_logo = $inbound[$key]['Provider'] ?? asset('frontend/img/airlines/default.png');
        $in_stops = max(count($inbound[$key]['Segments'] ?? []) - 1, 0);
        $in_departure = new DateTime($inbound[$key]['DepartureTime']);
        $in_arrival   = new DateTime($inbound[$key]['ArrivalTime']);
        $in_interval  = $in_departure->diff($in_arrival);
        $in_hours     = ($in_interval->days * 24) + $in_interval->h;
        $in_minutes   = $in_interval->i;


    @endphp

    <div class="flight-card d-none"
         data-price="{{ $row['NetFare'] }}"
         data-airline="{{ $row['Provider'] }}"
         data-stops="{{ $stops }}"
         data-deptime="{{ date('H', strtotime($row['DepartureTime'])) }}">

        <div class="row align-items-center">
            <!-- LEFT: Flight info -->
            <div class="col-lg-8">
                <div class="d-flex align-items-center mb-3">
                    <img src="https://assets.duffel.com/img/airlines/for-light-background/full-color-logo/{{ $row['Provider'] }}.svg" alt="{{ $row['Provider'] }} Logo"
                         class="airline-logo me-2" style="height:40px; width:auto;"/>
                    <div class="flight-info-section flex-grow-1">
                        <div class="d-flex justify-content-between">
                            <div class="departure-time fw-bold">
                                {{ date('H:i', strtotime($row['DepartureTime'])) }}
                                <p>JFK</p>
                                  <pre>
                                   <?php 

print_r($row);
?>
                                  </pre>
                             <p>{{ count($inbound) }}</p>
                            </div>
                            <div class="flight-duration text-muted">
                                {{ $hours }}h {{ $minutes }}m
                            </div>
                            <div class="arrival-time fw-bold">
                                {{ date('H:i', strtotime($row['ArrivalTime'])) }}
                            </div>
                            
                        </div>
                        <div class="text-muted small">
                            {{ $stops }} stop(s) | {{ $row['Provider'] }}
                        </div>
                    </div>
                </div>

                <div class="segment-separator my-2"></div>
<div class="d-flex align-items-center mb-3">
                    <img src="https://assets.duffel.com/img/airlines/for-light-background/full-color-logo/{{ $in_logo }}.svg" alt="{{ $in_logo }} Logo"
                         class="airline-logo me-2" style="height:40px; width:auto;"/>
                    <div class="flight-info-section flex-grow-1">
                        <div class="d-flex justify-content-between">
                            <div class="departure-time fw-bold">
                                {{ date('H:i', strtotime($inbound[$key]['DepartureTime'])) }}
                            </div>
                            <div class="flight-duration text-muted">
                                {{ $in_hours }}h {{ $in_minutes }}m
                            </div>
                            <div class="arrival-time fw-bold">
                                {{ date('H:i', strtotime($inbound[$key]['ArrivalTime'])) }}
                            </div>
                        </div>
                        <div class="text-muted small">
                            {{ $stops }} stop(s) | {{ $row['Provider'] }}
                        </div>
                    </div>
                </div>
               

            </div>

            <!-- RIGHT: Price + Book button -->
            <div class="col-lg-4 text-end">
                <div class="flight-price-section">
                    <span class="non-refundable d-block text-danger small">
                        Non Refundable
                    </span>
                    <div class="price fw-bold fs-5">
                        ₹{{ number_format($row['NetFare'], 2) }}
                    </div>
                    <button class="btn btn-primary btn-select mt-2">
                        Book Now
                    </button>
                    
                </div>
                  <button type="button" class="btn btn-secondary toggle-segment mb-3 mt-2">
                    More ▼
                </button>
            </div>
        </div>
         <!-- Toggle More Details -->
                <div class="segment-extra d-none p-2 bg-light rounded mb-2">
                    <p class="mb-1"><strong>Aircraft:</strong> {{ $row['Aircraft'] ?? 'N/A' }}</p>
                    <p class="mb-1"><strong>Cabin Class:</strong> {{ $row['CabinClass'] ?? 'Economy' }}</p>
                    <p class="mb-1"><strong>Baggage:</strong> {{ $row['Baggage'] ?? '1 piece' }}</p>
                    <p class="mb-1"><strong>Meal:</strong> {{ $row['Meal'] ?? 'N/A' }}</p>
                </div>

              

    </div>
@endforeach
</div>

<!-- Loader -->
<div id="loader" class="text-center my-4 d-none">
    <div class="spinner-border text-primary"></div>
    <p class="mt-2">Loading flights...</p>
</div>

<!-- Load More -->
<div class="text-center mt-4">
    <button id="loadMoreBtn" class="btn btn-primary">
        Load More Flights
    </button>
</div>

<style>
.flight-card {
    border: 1px solid #e5e5e5;
    padding: 15px;
    margin-bottom: 15px;
    border-radius: 8px;
    background: #fff;
    transition: all 0.3s;
}
.airline-logo {
    border-radius: 4px;
    object-fit: contain;
}
.segment-separator {
    height: 1px;
    background-color: #e0e0e0;
    width: 100%;
}
.flight-price-section .price {
    color: #28a745;
}
.segment-extra p {
    margin: 0;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const cards       = document.querySelectorAll('.flight-card');
    const loadMoreBtn = document.getElementById('loadMoreBtn');
    const loader      = document.getElementById('loader');

    let visibleCount = 5;

    function showCards() {
        cards.forEach((card, index) => {
            if (index < visibleCount) {
                card.classList.remove('d-none');
            } else {
                card.classList.add('d-none');
            }
        });

        if (visibleCount >= cards.length) {
            loadMoreBtn.classList.add('d-none');
        } else {
            loadMoreBtn.classList.remove('d-none');
        }
    }

    showCards();

    loadMoreBtn.addEventListener('click', function () {
        loader.classList.remove('d-none');
        loadMoreBtn.disabled = true;

        setTimeout(() => {
            visibleCount += 5;
            showCards();
            loader.classList.add('d-none');
            loadMoreBtn.disabled = false;
        }, 600);
    });

    // Toggle More Details
    document.querySelectorAll('.toggle-segment').forEach(btn => {
        btn.addEventListener('click', function() {
            const card = btn.closest('.flight-card');
            const extra = card.querySelector('.segment-extra');

            if(extra){
                extra.classList.toggle('d-none');

                if(extra.classList.contains('d-none')){
                    btn.textContent = 'More ▼';
                } else {
                    btn.textContent = 'Less ▲';
                }
            }
        });
    });

});
</script>
