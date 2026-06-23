@extends('web.layouts.app')
@section('title', 'Bestex B2B : Flights Availablity')
@section('content')
<style>
    /* 1. MOBILE ONLY TOOLS (Date Scroller & Search) */
    .mobile-top-tools {
        display: none;
        background: #fff;
        padding: 10px 0;
        border-bottom: 1px solid #eee;
    }

    @media (max-width: 768px) {
        body {
            overflow-x: hidden;
        }

        /* Prevents side-scrolling the whole site */

        .mobile-top-tools {
            display: block;
        }

        /* Horizontal Date Scroller */
        .date-scroller {
            display: flex;
            overflow-x: auto;
            white-space: nowrap;
            gap: 10px;
            padding: 5px 15px;
            scrollbar-width: none;
        }

        .date-scroller::-webkit-scrollbar {
            display: none;
        }

        .date-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 8px 15px;
            border-radius: 8px;
            background: #f8f9fa;
            min-width: 75px;
            text-decoration: none;
            color: #333;
            border: 1px solid #eee;
            flex: 0 0 auto;
            /* Fixes horizontal wobble */
        }

        .date-item.active {
            background: #1ba3e2;
            color: #fff;
            border-color: #1ba3e2;
        }

        /* THE MODERN SEARCH UI (PILL SHAPE) */
        .mobile-flight-search {
            padding: 10px 15px;
        }

        .search-input-group {
            display: flex;
            background: #f1f5f9;
            border-radius: 25px;
            padding: 5px 15px;
            align-items: center;
            border: 1px solid #e2e8f0;
        }

        .search-input-group i {
            margin-right: 10px;
            color: #64748b;
        }

        .search-input-group input {
            border: none;
            background: transparent;
            width: 100%;
            padding: 8px 0;
            outline: none;
            font-size: 14px;
            color: #334155;
        }

        /* Hide desktop search/filters on mobile */
        .icon-menu-wrapper,
        .filters {
            display: none !important;
        }

        /* Sticky Mobile Action Bar */
        .mobile-action-bar {
            position: fixed;
            bottom: 20px;
            left: 50%;
            transform: translateX(-50%);
            background: #1ba3e2;
            display: flex;
            align-items: center;
            padding: 12px 20px;
            border-radius: 50px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.3);
            z-index: 9999;
            width: 90%;
        }

        /* 2. DESKTOP HEADER FIX (Pushes form down so it isn't hidden) */
        @media (min-width: 769px) {
            .icon-menu-wrapper {
                margin-top: 10px !important;
                position: relative;
                z-index: 10;
            }
        }

        .action-btn {
            background: none;
            border: none;
            color: white;
            font-weight: 600;
            font-size: 14px;
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .mobile-action-bar .divider {
            width: 1px;
            height: 20px;
            background: rgba(255, 255, 255, 0.3);
        }

        .top-banner {
            background-image: url("{{ asset('frontend/img/genting-dream-v1.jpg') }}");
            background-position: center;
            background-size: cover;
            background-repeat: no-repeat;
            min-height: 500px;
        }}
</style>

<section class="icon-menu-wrapper">
    <div class="container">
        @include('web.flights.partials.modifiedsearch')
    </div>
</section>

<section class="py-0 text-center mt-0">
    <div class="container">
        <div class="row mt-4">
            <div class="col-lg-3 col-md-4 mb-3 filters">
                @include('web.flights.partials.filters')
            </div>

            <div class="col-lg-9 col-md-8">
                <div class="col-12">

                    <div class="mobile-top-tools d-md-none">
                        <div class="date-scroller">
                            @php
                            // 1. Match the name from your search form ('trip_date')
                            $searchedDateString = request('trip_date') ?? (session('queryParams')['trip_date'] ?? now()->format('Y-m-d'));

                            // Handle date ranges (if round trip) by picking the first date
                            if (str_contains($searchedDateString, ' to ')) {
                            $searchedDateString = explode(' to ', $searchedDateString)[0];
                            }

                            $currentDate = \Carbon\Carbon::parse($searchedDateString);
                            @endphp

                            @for($i = -3; $i <= 3; $i++)
                                @php
                                $date=$currentDate->copy()->addDays($i);

                                // 2. Clone current URL parameters and update only the date
                                $queryParams = request()->all();
                                $queryParams['trip_date'] = $date->format('Y-m-d');

                                $newSearchUrl = route('flights.search') . '?' . http_build_query($queryParams);

                                // 3. Highlight the center item ($i == 0 is always the date in the URL)
                                $isActive = ($i == 0);
                                @endphp

                                <a href="{{ $newSearchUrl }}" class="date-item {{ $isActive ? 'active' : '' }}">
                                    <span>{{ $date->format('D') }}</span>
                                    <b>{{ $date->format('d M') }}</b>
                                </a>
                                @endfor
                        </div>

                        <div class="mobile-flight-search">
                            <div class="search-input-group">
                                <i class="fa fa-plane"></i>
                                <input type="text" id="flightNumberSearch" placeholder="Search Airline or Flight No..." onkeyup="filterByFlightNumber()">
                            </div>
                        </div>
                    </div>

                    @if(!isset($flights['success']) || $flights['success'] != 1)
                    <div class="alert alert-warning text-center">
                        No flights found for your search.
                    </div>
                    @else
                    @php $query = session('queryParams')

                    @endphp
                    @if(($query['trip_type'] ?? '') === 'oneway')
                    @include('web.flights.partials.singletrip')
                    @elseif(($query['trip_type'] ?? '') === 'round')
                    @include('web.flights.partials.roundtrip')
                    @endif
                    @endif

                </div>
            </div>
        </div>
    </div>
</section>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        // Toggle details (only one open at a time)
        document.querySelectorAll(".btn-select").forEach(button => {
            button.addEventListener("click", function() {
                const id = this.dataset.id;
                const target = document.getElementById("details-" + id);

                document.querySelectorAll(".flight-details").forEach(detail => {
                    if (detail !== target) detail.classList.remove("active");
                });

                if (target) {
                    target.classList.toggle("active");
                }
                target.scrollIntoView({
                    behavior: "smooth",
                    block: "start"
                });
            });
        });
    });

  

    function calculateTotal(id) {
        const adult = parseInt(document.getElementById("adultCount" + id).value);
        const child = parseInt(document.getElementById("childCount" + id).value);
        const infant = parseInt(document.getElementById("infantCount" + id).value);
        const adultPrice = parseFloat(document.getElementById("adultPrice" + id).textContent);
        const childPrice = parseFloat(document.getElementById("childPrice" + id).textContent);
        const infantPrice = parseFloat(document.getElementById("infantPrice" + id).textContent);
        const total = (adult * adultPrice) + (child * childPrice) + (infant * infantPrice);
        document.getElementById("totalFare" + id).textContent = total.toLocaleString("en-IN", {
            minimumFractionDigits: 2
        });

        document.getElementById("adultInput" + id).value = adult;
        document.getElementById("childInput" + id).value = child;
        document.getElementById("infantInput" + id).value = infant;
        document.getElementById("fareInput" + id).value = total.toFixed(2);
    }

    function filterByFlightNumber() {
        let input = document.getElementById('flightNumberSearch').value.toUpperCase();
        let cards = document.querySelectorAll('.flight-card');

        cards.forEach(card => {
            let flightNo = card.innerText.toUpperCase();
            if (flightNo.indexOf(input) > -1) {
                card.style.display = "";
            } else {
                card.style.display = "none";
            }
        });
    }

   

const picker = new Litepicker({
  element: document.getElementById('trip_dates'),
  singleMode: true, // Default to single date
  numberOfMonths: 2,
  numberOfColumns: 2,
  format: 'YYYY-MM-DD',
  setup: (picker) => {
    picker.on('selected', (date1, date2) => {
      console.log("Selected:", date1, date2);
    });
  },
});

// Watch the Trip Type dropdown
document.getElementById('trip_type').addEventListener('change', function() {
    if (this.value === 'round') {
        picker.setOptions({
            singleMode: false, // Allow range selection
            allowRepick: true
        });
    } else {
        picker.setOptions({
            singleMode: true // Back to single date
        });
    }
});

</script>

<section class="app-download-section py-5">
    <div class="container">
        <div class="app-download-box">
            <div class="app-left">
                <img src="{{ asset('frontend/img/transLogo.png') }}" alt="Mobile App" class="img-fluid">
            </div>
            <div class="app-center">
                <h2>Download<br>Our Mobile App</h2>
                <div class="store-buttons">
                    <img src="https://upload.wikimedia.org/wikipedia/commons/7/78/Google_Play_Store_badge_EN.svg" alt="Google Play">
                    <img src="https://developer.apple.com/assets/elements/badges/download-on-the-app-store.svg" alt="App Store">
                </div>
            </div>
            <div class="app-divider"></div>
            <div class="app-right">
                <img src="https://api.qrserver.com/v1/create-qr-code/?size=160x160&data=https://akbartravelsonline.com" alt="QR Code">
                <p>Scan The QR Code To Download<br>The BestexB2B Mobile App</p>
            </div>
        </div>
    </div>
</section>
<section>
<div class="mobile-action-bar d-md-none">
    <button class="action-btn" data-bs-toggle="modal" data-bs-target="#modifySearchModal">
        <i class="fa fa-search"></i> Modify
    </button>
    <div class="divider"></div>
    <button class="action-btn" data-bs-toggle="modal" data-bs-target="#filterModal">
        <i class="fa fa-filter"></i> Filters
    </button>
</div>
<div class="modal fade" id="modifySearchModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-fullscreen">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Modify Search</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body bg-light">
                @include('web.flights.partials.searchform')
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="filterModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-fullscreen">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Filters</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body bg-light">
                @include('web.flights.partials.filters')
            </div>
            <button type="button" class="btn btn-primary w-100" data-bs-dismiss="modal">Apply Filters</button>
        </div>
    </div>
</div>
</section>

@endsection