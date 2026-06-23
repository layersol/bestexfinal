@extends('web.layouts.app')
@section('title', 'Flight details and Passenger information')

@section('content')
<style>
   :root {
      --primary-color: #2a2a2a;
      /* Sophisticated Dark */
      --accent-color: #007bff;
      /* Vibrant Blue */
      --bg-soft: #f8f9fa;
      --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
   }

   .form-box {
      background: #fff;
      border-radius: 20px;
      border: 1px solid rgba(0, 0, 0, 0.05);
      overflow: hidden;
   }

   .rightbag {
      background: #0b5076;
      border-radius: 20px;
      border: 1px solid rgba(0, 0, 0, 0.05);
      overflow: hidden;
   }

   .form-title-wrap {
      padding: 25px 30px;
      border-bottom: 1px solid #f1f1f1;
   }

   .form-title-wrap .title {
      font-size: 1.25rem;
      font-weight: 700;
      color: var(--primary-color);
      letter-spacing: -0.5px;
   }

   /* Addon Item Styling */
   .addon-item {
      background: var(--bg-soft);
      border-radius: 16px;
      padding: 20px;
      width: 140px;
      transition: var(--transition);
      border: 2px solid transparent;
      position: relative;
      margin: 10px;
   }

   .addon-item:hover {
      transform: translateY(-5px);
      background: #fff;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
   }

   .icon-wrapper {
      width: 50px;
      height: 50px;
      margin: 0 auto 15px;
      position: relative;
      display: flex;
      align-items: center;
      justify-content: center;
      transition: var(--transition);
   }

   .icon-wrapper img {
      width: 32px;
      filter: grayscale(1);
      opacity: 0.6;
      transition: var(--transition);
   }

   .icon-wrapper.active img {
      filter: grayscale(0);
      opacity: 1;
   }

   /* Badge Styling */
   .badge-count {
      position: absolute;
      top: -5px;
      right: -5px;
      background: var(--accent-color);
      color: white;
      font-size: 11px;
      font-weight: bold;
      width: 20px;
      height: 20px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      border: 2px solid #fff;
   }

   .addon-label {
      font-weight: 600;
      font-size: 0.95rem;
      margin-bottom: 12px;
      color: #555;
   }

   /* Action Buttons */
   .btn-action {
      border: none;
      border-radius: 8px;
      font-size: 0.75rem;
      font-weight: 700;
      padding: 8px 15px;
      width: 100%;
      text-transform: uppercase;
      transition: var(--transition);
   }

   .btn-action.add {
      background: #e7f3ff;
      color: var(--accent-color);
   }

   .btn-action.add:hover {
      background: var(--accent-color);
      color: #fff;
   }

   .btn-action.change {
      background: #333;
      color: #fff;
   }

   /* Modal Right Styling */
   .modal-right .modal-dialog {
      max-width: 600px;
      margin: 0 0 0 auto;
      height: 100%;
   }

   .modal-right .modal-content {
      height: 100%;
      border-radius: 0;
      border: none;
   }

   .nav-tabs .nav-link {
      border: none;
      color: #888;
      font-weight: 600;
      padding: 15px;
   }

   .nav-tabs .nav-link.active {
      color: var(--accent-color);
      border-bottom: 3px solid var(--accent-color);
   }
</style>
<!-- =================== FEATURE BOXES =================== -->
<section class="py-5 bg-light ">
   <div class="container">

      <div class="row">
         <div class="col-lg-8">
            <form action="{{ route('flights.booking.confirmed') }}" method="POST">
               @csrf

               <div class="card traveller-section p-3">
                  <div class="traveller-header">Travellers Information</div>
                  <?php
                  $query = session('queryParams');
                  $adults = $query['passengers']['ADT'];
                  $Child = $query['passengers']['CHD'];
                  $INFANT = $query['passengers']['INF'];




                  ?>
                  <?php
                  if ($adults > 0) {
                     for ($i = 0; $i < $adults; $i++) { ?>


                        <?php
                        $passenger = "Adults";
                        ?>
                        <!-- ================= Adults Information FORM ================= -->
                        @include('web.flights.partials.passenger')

                     <?php
                     }
                  }
                  if ($Child > 0) {
                     for ($i = 0; $i < $Child; $i++) {
                     ?>
                        <?php
                        $passenger = "Child";
                        ?>

                        <!-- ================= Child Information FORM ================= -->
                        @include('web.flights.partials.passenger')




                     <?php
                     }
                  }
                  if ($INFANT > 0) {
                     for ($i = 0; $i < $INFANT; $i++) {
                        $passenger = "Infant";
                     ?>

                        <!-- ================= Infant Information FORM ================= -->
                        @include('web.flights.partials.passenger')




                  <?php
                     }
                  }
                  ?>


                  <div class="row g-2">
                     <div class="col-md-6">
                        <div class="">
                           <label class="label-text"><small style="font-size:12px">Email Traveller 1</small></label>
                           <input id="t-email-1" type="text" name="email" class="form-control py-2" placeholder="Email Address" value="" required>
                        </div>
                        <div id="error-t-email-1" style="display: none;" class="invalid-feedback">
                        </div>
                     </div>
                     <div class="col-md-6">
                        <div class="">
                           <label class="label-text"><small style="font-size:12px">Phone Traveller 1</small></label>
                           <input id="t-phone-1" type="text" name="phone" class="form-control py-2" placeholder="Phone" value="" required>
                        </div>
                        <div id="error-t-phone-1" style="display: none;" class="invalid-feedback">
                        </div>
                     </div>
                  </div>
               </div>



               <div class="form-box mt-2">
                  <div class="form-title-wrap">
                     <h3 class="title">Payment Methods</h3>
                  </div>
                  <div class="form-content">
                     <div class="section-tab check-mark-tab text-center pb-4">
                        <ul class="nav nav-pills mb-3" id="pills-tab" role="tablist">
                           <div class="row g-1 w-100">


                              <script>
                                 window.onload = function() {
                                    document.getElementById("gateway_wallet_balance").checked = true;
                                 };
                              </script>
                              <script>
                                 window.onload = function() {
                                    document.getElementById("gateway_wallet_balance").checked = true;
                                 };
                              </script>
                              <script>
                                 window.onload = function() {
                                    document.getElementById("gateway_wallet_balance").checked = true;
                                 };
                              </script>
                              <label class="nav-item col-md-6 form-check-label nav-item gateway_wallet_balance" for="gateway_wallet_balance" role="presentation">
                                 <div class="col-md-12 mb-1 gateway_wallet_balance">
                                    <div id="pills-home-tab" data-bs-toggle="pill" data-bs-target="#pills-home" type="button" role="tab" aria-controls="pills-home" aria-selected="false" class=" nav-link ripple form-check nav-link p-2 px-3 m-1 d-flex border waves-effect" style="justify-content: space-between;border-radius: 4px !important;" tabindex="-1">
                                       <div class="d-flex mb-2 input justify-content-start gap-3 align-items-center">
                                          <input class="form-check-input mx-auto" type="radio" name="payment_gateway" id="gateway_wallet_balance" value="wallet_balance" required="">
                                          <span class="d-block pt-2 text-capitalize">
                                             Pay With <strong>wallet balance</strong></span>
                                       </div>
                                       <div class="d-block">
                                          <img src="{{ asset('assets/img/gateways/wallet_balance.png') }}" style="max-height:40px;background:transparent" alt="Wallet Balance">
                                       </div>
                                    </div>
                                 </div>
                              </label>
                           </div>
                        </ul>
                     </div>








                  </div>




               </div>

               <div class="form-box mt-4">
                  <div class="form-title-wrap d-flex align-items-center justify-content-between">
                     <h3 class="title mb-0">Addon Services <input type="checkbox" id="addon-toggle" class="form-check-input" onchange="document.querySelector('.addon-content').style.display = this.checked ? 'block' : 'none';"></h3>
                     <span class="text-muted small">Personalize your journey</span>
                  </div>

                  <div class="form-content addon-content p-4" style="display: none;">
                     <div class="d-flex flex-wrap justify-content-center">

                        <!-- Baggage -->
                        <div class="addon-item text-center">
                           <div id="icon-baggage" class="icon-wrapper active">
                              <img src="https://cdn-icons-png.flaticon.com/512/810/810185.png" alt="Baggage">
                              <span class="badge-count">0</span>
                           </div>
                           <p class="addon-label">Baggage</p>
                           <input type="hidden" name="selected_baggage" id="selected_baggage">
                           <span class="btn-action change" onclick="openAddonModal('baggage')">Add</span>
                        </div>

                        <!-- Seat -->
                        <!-- <div class="addon-item text-center">
                           <div id="icon-seat" class="icon-wrapper">
                              <img src="https://cdn-icons-png.flaticon.com/512/3103/3103522.png" alt="Seat">
                           </div>
                           <p class="addon-label">Seat</p>
                           <span class="btn-action add" onclick="openAddonModal('seat')">Add</span>
                        </div> -->

                        <!-- Meal -->
                        <!-- <div class="addon-item text-center">
                           <div id="icon-meal" class="icon-wrapper">
                              <img src="https://cdn-icons-png.flaticon.com/512/1046/1046748.png" alt="Meal">
                           </div>
                           <p class="addon-label">Meal</p>
                           <span class="btn-action add" onclick="openAddonModal('meal')">Add</span>
                        </div> -->

                        <!-- Others -->
                        <!-- <div class="addon-item text-center">
                           <div id="icon-others" class="icon-wrapper">
                              <img src="https://cdn-icons-png.flaticon.com/512/3003/3003035.png" alt="Others">
                           </div>
                           <p class="addon-label">Others</p>
                           <span class="btn-action add" onclick="openAddonModal('others')">Add</span>
                        </div> -->

                     </div>
                  </div>

                  <!-- The Slide-out Modal -->
                  <div class="modal fade modal-right" id="addonModal" tabindex="-1" aria-hidden="true">
                     <div class="modal-dialog modal-dialog-scrollable">
                        <div class="modal-content shadow-lg">
                           <div class="modal-header px-4 pt-4 border-0">
                              <div>
                                 <h5 class="modal-title fw-bold">Customize Trip</h5>
                                 <p class="text-muted small mb-0">Select your preferred amenities</p>
                              </div>
                              <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                           </div>

                           <div class="modal-body p-0">
                              <ul class="nav nav-tabs nav-fill bg-light" id="addonTabs" role="tablist">
                                 <li class="nav-item">
                                    <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#bag-panel" type="button">Baggage</button>
                                 </li>
                                 <li class="nav-item">
                                    <button class="nav-link" data-bs-toggle="tab" data-bs-target="#Seat-panel" type="button">Seat</button>
                                 </li>

                                 <li class="nav-item">
                                    <button class="nav-link" data-bs-toggle="tab" data-bs-target="#meal-panel" type="button">Meals</button>
                                 </li>

                                 <li class="nav-item">
                                    <button class="nav-link" data-bs-toggle="tab" data-bs-target="#others-panel" type="button">Others</button>

                              </ul>

                              <div class="tab-content p-4">
                                 <!-- ===============Baggage============== -->
                                 <div class="tab-pane fade" id="bag-panel">
                                    <div id="bag-list-container">
                                       <div id="baggage-container"></div>


                                    </div>
                                 </div>

                                 <!-- ===============meal============== -->
                                 <div class="tab-pane fade show active" id="meal-panel">
                                    <!-- Use elegant list items here in JS -->
                                    <div id="meal-list-container"></div>
                                 </div>
                                 <!-- ===============Seat============== -->
                                 <div class="tab-pane fade" id="Seat-panel">
                                    <div id="seat-list-container"></div>
                                 </div>
                                 <!-- ===============Others============== -->
                                 <div class="tab-pane fade" id="others-panel">
                                    <div id="others-list-container"></div>
                                 </div>
                              </div>
                           </div>

                           <div class="modal-footer p-4 border-0">
                              <div class="w-100 d-flex align-items-center justify-content-between mb-2">
                                 <span class="text-muted">Selection Total</span>
                                 <div>
                                    Total:
                                    <span class="fs-5 fw-bold text-primary" id="modal-total-price">
                                       ₹0
                                    </span>
                                 </div>
                              </div>
                              <button type="button" class="btn btn-dark w-100 py-3 fw-bold" onclick="confirmSelection()" style="border-radius: 12px;">Save</button>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
               <div class="col-lg-12">
                  <div class="input-box">
                     <div class="">
                        <div class="d-flex gap-3 alert border">
                           <input class="form-check-input" type="checkbox" id="agreechb" onchange="document.getElementById('booking').disabled = !this.checked;">
                           <label for="agreechb"> I agree to all<a target="_blank" href="" class=" waves-effect"> &nbsp; Terms &amp; Condition</a></label>
                        </div>
                     </div>
                  </div>
               </div>
               <div class="col-lg-12 mb-5">
                  <div class="btn-box mt-3">
                     <input type="hidden" name="response" value='@json($response)'>
                     <input type="hidden" name="TUI" value='@json($TUI)'>

                     <button style="height:50px" class="btn btn-primary w-100 btn-lg book waves-effect" type="submit" id="booking" disabled=""> Booking Confirm</button>
                  </div>
               </div>
            </form>
         </div>

         <div class="col-lg-4">
            <div class="sticky-top-sidebar mb-5">
               <div class="d-flex justify-content-between p-3 mb-2 border rounded-3 bg-white">
                  <div class="d-flex gap-2">
                     <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M18.6316 8.40423L19.5895 7.45788C19.7877 7.25988 19.8991 6.99134 19.8991 6.71132C19.8991 6.43131 19.7877 6.16276 19.5895 5.96476C19.3913 5.76676 19.1225 5.65552 18.8422 5.65552C18.5618 5.65552 18.293 5.76676 18.0948 5.96476L17.1474 6.92162C15.6722 5.78164 13.8599 5.16313 11.9948 5.16313C10.1297 5.16313 8.31737 5.78164 6.84216 6.92162L5.88427 5.95424C5.68466 5.75624 5.41448 5.64556 5.13318 5.64655C4.85188 5.64753 4.58248 5.7601 4.38427 5.9595C4.18606 6.1589 4.07525 6.42878 4.07624 6.70978C4.07723 6.99078 4.18992 7.25988 4.38953 7.45788L5.35795 8.41475C4.20323 9.88426 3.57668 11.6989 3.57901 13.5671C3.57557 14.9082 3.89318 16.2307 4.50535 17.4243C5.11752 18.6178 6.0065 19.6479 7.09816 20.4286C8.18981 21.2092 9.4525 21.7178 10.7809 21.912C12.1093 22.1061 13.465 21.9802 14.7347 21.5447C16.0045 21.1092 17.1517 20.3767 18.0805 19.4083C19.0093 18.44 19.6929 17.2638 20.0743 15.9779C20.4556 14.6921 20.5236 13.3337 20.2727 12.0163C20.0217 10.6988 19.4591 9.46036 18.6316 8.40423ZM12.0001 19.8761C10.7509 19.8761 9.52982 19.5061 8.49119 18.8128C7.45257 18.1196 6.64306 17.1342 6.16503 15.9814C5.687 14.8286 5.56193 13.5601 5.80563 12.3363C6.04932 11.1124 6.65084 9.98829 7.53412 9.10596C8.4174 8.22363 9.54277 7.62276 10.7679 7.37933C11.9931 7.13589 13.2629 7.26083 14.417 7.73834C15.5711 8.21586 16.5575 9.02449 17.2514 10.062C17.9454 11.0995 18.3159 12.3193 18.3159 13.5671C18.3159 15.2403 17.6504 16.8451 16.466 18.0282C15.2816 19.2114 13.6751 19.8761 12.0001 19.8761ZM9.8948 4.10361H14.1053C14.3845 4.10361 14.6522 3.99282 14.8496 3.79563C15.0471 3.59844 15.158 3.33098 15.158 3.05211C15.158 2.77323 15.0471 2.50578 14.8496 2.30859C14.6522 2.11139 14.3845 2.00061 14.1053 2.00061H9.8948C9.61562 2.00061 9.34788 2.11139 9.15047 2.30859C8.95307 2.50578 8.84216 2.77323 8.84216 3.05211C8.84216 3.33098 8.95307 3.59844 9.15047 3.79563C9.34788 3.99282 9.61562 4.10361 9.8948 4.10361ZM13.0527 10.4126C13.0527 10.1337 12.9418 9.86627 12.7444 9.66907C12.547 9.47188 12.2792 9.3611 12.0001 9.3611C11.7209 9.3611 11.4531 9.47188 11.2557 9.66907C11.0583 9.86627 10.9474 10.1337 10.9474 10.4126V12.3999C10.7091 12.6129 10.5411 12.8931 10.4657 13.2035C10.3902 13.5139 10.4109 13.8399 10.5251 14.1383C10.6392 14.4367 10.8413 14.6935 11.1047 14.8746C11.368 15.0558 11.6803 15.1528 12.0001 15.1528C12.3198 15.1528 12.6321 15.0558 12.8955 14.8746C13.1588 14.6935 13.361 14.4367 13.4751 14.1383C13.5892 13.8399 13.6099 13.5139 13.5345 13.2035C13.459 12.8931 13.291 12.6129 13.0527 12.3999V10.4126Z" fill="#1882FF">
                        </path>
                     </svg>
                     <p class="m-0">Time Remaining</p>
                  </div>
                  <h4 class="m-0"><strong id="timer">09:43</strong></h4>
               </div>

               <script>
                   let selections = {};
                     let selectedBaggage = [];
                  $(function() {
                     let seconds = 600; // 10 minutes in seconds
                     const timerElement = document.getElementById('timer');
                    

                     function updateTimer() {
                        const m = Math.floor(seconds / 60);
                        const s = seconds % 60;
                        timerElement.textContent = (m < 10 ? '0' + m : m) + ':' + (s < 10 ? '0' + s : s);

                        if (--seconds < 0) {
                           clearInterval(interval);
                           window.location.href = '{{ url(' / ') }}'; // Replace with your URL
                        }
                     }
                     // Update immediately and then every second
                     updateTimer();
                     const interval = setInterval(updateTimer, 1000);
                  });





                  let currentType = '';

                  function openAddonModal() {

                     const tui = <?php echo json_encode($TUI); ?>;
                     const response = <?php echo json_encode($response); ?>;


                     $.ajax({
                        url: '/api/flights/addons',
                        type: 'POST',
                        contentType: 'application/json',
                        data: JSON.stringify({
                           tui: tui,
                           res: response
                        }),
                        success: function(response) {

                           //  console.log('Baggage Response:', response);
                           // Store baggage data globally if needed
                           window.baggageData = response;

                           renderBaggage(response);

                           new bootstrap.Modal(
                              document.getElementById('addonModal')
                           ).show();
                        },
                        error: function(xhr) {
                           console.error(xhr);

                           // Still open modal if desired
                           new bootstrap.Modal(
                              document.getElementById('addonModal')
                           ).show();
                        }
                     });
                  }

                 function updateQty(code, change, price, description = '') {

    if (!selections[code]) {
        selections[code] = {
            qty: 0,
            price: parseFloat(price),
            description: description
        };
    }

    let qty = selections[code].qty + change;

    if (qty < 0) qty = 0;

    selections[code].qty = qty;

    $('#qty-' + code).val(qty);

    calculateModalTotal();
}

                  function calculateModalTotal() {

                     let total = 0;

                     $.each(selections, function(code, item) {
                        total += item.qty * item.price;
                     });

                     $('#modal-total-price').text('₹' + total.toLocaleString());
                  }

                function confirmSelection() {

    selectedBaggage = [];

    let totalPrice = 0;
    let totalQty = 0;

    $.each(selections, function(code, item) {

        if (item.qty > 0) {

            selectedBaggage.push({
                id: code,
                description: item.description,
                qty: item.qty,
                price: item.price,
                subtotal: item.qty * item.price
            });

            totalPrice += item.qty * item.price;
            totalQty += item.qty;
        }
    });

   //  console.log('Selected Baggage:', selectedBaggage);
   //  console.log('Total Price:', totalPrice);

    // Store globally
    window.selectedBaggage = selectedBaggage;
$('#selected_baggage').val(
    JSON.stringify(selectedBaggage)
);
    // Update badge count
    $('.badge-count').text(totalQty);

    // Update icon state
    $('#icon-baggage').addClass('active');

    // Change button text
    $('.addon-item .btn-action')
        .text('Change')
        .removeClass('add')
        .addClass('change');

    // Show amount under baggage
    $('.addon-label').html(`
        Baggage
        <br>
        <small class="text-success fw-bold">
            ₹${totalPrice.toLocaleString()}
        </small>
    `);

    // Close modal
    bootstrap.Modal.getInstance(
        document.getElementById('addonModal')
    ).hide();
}

                  function renderBaggage(data) {

                     let html = '';

                     const segments = data.response.Trips[0].Journey[0].Segments;

                     segments.forEach((segment, segmentIndex) => {

                        html += `<h6 class="mt-3">Segment ${segmentIndex + 1}</h6>`;

                        segment.SSR.forEach((ssr, ssrIndex) => {

                           if (ssr.Type == "2" && ssr.Charge > 0) {

                              const uniqueCode = ssr.Code + '_' + segmentIndex + '_' + ssrIndex;

                              html += `
                    <div class="card mb-2">
                        <div class="card-body d-flex justify-content-between align-items-center">

                            <div>
                                <div class="fw-bold">${ssr.Description}</div>
                                <small>₹${ssr.Charge}</small>
                            </div>

                            <div class="d-flex align-items-center gap-2">

                                <button type="button"
                                    class="btn btn-sm btn-outline-danger"
                                    onclick="updateQty('${uniqueCode}',-1,${ssr.Charge},'${ssr.Description}')">
                                    -
                                </button>

                                <input
                                    type="text"
                                    id="qty-${uniqueCode}"
                                    value="0"
                                    readonly
                                    class="form-control text-center"
                                    style="width:60px">

                                <button type="button"
                                    class="btn btn-sm btn-outline-success"
                                    onclick="updateQty('${uniqueCode}',1,${ssr.Charge})">
                                    +
                                </button>

                            </div>

                        </div>
                    </div>
                `;
                           }
                        });
                     });

                     $('#baggage-container').html(html);

                     selections = {};
                     calculateModalTotal();
                  }
               </script>
               <!-- ONEWAY FLIGHT -->









               <div class="form-box booking-detail-form mb-2 rightbag">
                  <div class="form-title-wrap p-3">
                     <h6 class="text-capitalize m-0">{{ $query['trip_type'] === 'oneway' ? 'Oneway' : 'Round' }} Flight Details</h6>
                  </div>
                  <div class="form-content">
                     <div class="card-item shadow-none radius-none mb-0">

                        <?php
                        $allPrices = 0;
                        foreach ($response as $key => $rows) {
                           $segment = json_decode($rows);
                           $decoded = $segment->NetFare ? json_decode($segment->NetFare, true) : null;
                           if ($decoded) {
                              $allPrices +=  $decoded;
                           }
                        ?>
                           <div class="row g-2">
                              <div class="col-md-3">
                                 <img class="w-100" src="https://assets.duffel.com/img/airlines/for-light-background/full-color-logo/{{ $segment->Provider }}.svg" style="background: #fff; border-radius: 5px; padding: 7px; margin-bottom: 13px;height: 75px;">
                              </div>
                              <div class="col-md-9">

                                 <li class="fs-6 d-flex align-items-center gap-1 ">
                                    <span class="text-white w-100" style="line-height: 16px">
                                       <strong class="d-flex align-items-center gap-2 justify-content-between">
                                          <div>

                                             {{ $segment->From }}
                                             <small class="d-block time">
                                                {{ \Carbon\Carbon::parse($segment->DepartureTime)->format('h:i A') }}


                                             </small>
                                          </div>
                                          <svg style="min-width:50px;margin-top:18px;" xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="#ffffff" stroke-width="1" stroke-linecap="round" stroke-linejoin="round">
                                             <path d="M5 12h13M12 5l7 7-7 7"></path>
                                          </svg>
                                          <div class="text-end">
                                             {{ $segment->To }}
                                             <small class="d-block time">
                                                {{ \Carbon\Carbon::parse($segment->ArrivalTime)->format('h:i A') }}

                                             </small>
                                          </div>
                                       </strong>
                                    </span>
                                 </li>
                                 <ul class="list-items list-items-2 py-3 pb-0 pt-0">
                                    <li class="d-flex mt-1 gap-1">
                                       <ul class="mx-0 w-100 mb-2">
                                          <li class="lh-1 mt-0 d-flex justify-content-between">
                                             <div class="color-light">Flight</div>
                                             <div class="">{{ $segment->Provider }}</div>
                                          </li>

                                          <li class="lh-1 mt-2 d-flex justify-content-between">
                                             <div class="color-light">Airline</div>
                                             <div class="">{{ $segment->FlightNo }}</div>
                                          </li>
                                       </ul>
                                    </li>
                                 </ul>
                              </div>
                           </div>


                        <?php
                        }




                        ?>


                        <ul class="list-items list-items-2 py-3 pb-0 pt-0">
                           <li class="section-block my-3 mb-3 mt-2"></li>
                        </ul>
                        <ul class="list-items list-items-2 py-3 pb-0 pt-0 ">
                           <li class="lh-1 mt-0 gap-5"><span>Baggage</span>

                              1 PC
                           </li>
                           <li class="lh-1 mt-3 gap-5"><span>Cabin Baggage</span>0 KG</li>
                        </ul>
                     </div>
                  </div>
               </div>
               <div class="booking-detail-form mb-4 rightbag">
                  <div class="form-title-wrap p-3">
                     <h6 class="text-capitalize m-0">Price Details</h6>
                  </div>
                  <div class="booking-detail-form mb-0">
                     <div class="form-content">
                        <div class="card-item shadow-none radius-none mb-0">


                           <ul class="list-items list-items-2 py-0">
                              <li class="lh-1 mb-2 d-flex gap-0">
                                 <span>Base Fares </span> ₹
                                 <div id="adult-price">


                                    <?php

                                    echo $allPrices;
                                    ?>
                                 </div>
                              </li>
                              <li class="lh-1 mb-2 d-flex gap-0">
                                 <span>GrossFare </span> ₹
                                 <div id="adult-price">

                                    <?php

                                    echo $allPrices;
                                    ?>
                                 </div>
                              </li>

                           </ul>
                        </div>
                     </div>
                     <div class="form-title-wrap p-3">
                        <ul class="row">
                           <li class="col-6 d-flex align-items-center">
                              <strong class="text-uppercase">Booking Price</strong>
                           </li>
                           <strong class="col-6 d-flex align-items-center h4 m-0 gap-0">
                              <small class="mx-2">₹ </small>
                              <?php

                              echo $allPrices;
                              ?>
                           </strong>

                        </ul>
                     </div>
                  </div>

               </div>







            </div>
         </div>
      </div>
   </div>
</section>









<!-- =================== MOBILE APP =================== -->
<section class="app-download-section py-5">
   <div class="container">
      <div class="app-download-box">
         <!-- LEFT: MOBILE IMAGE -->
         <div class="app-left">
            <img src="{{ asset('frontend/img/mobo-app.png') }}" alt="Mobile App" class="img-fluid">
         </div>
         <!-- CENTER: TEXT + BUTTONS -->
         <div class="app-center">
            <h2>Download<br>Our Mobile App</h2>
            <div class="store-buttons">
               <img src="https://developer.apple.com/assets/elements/badges/download-on-the-app-store.svg"
                  alt="App Store">
               <img src="https://upload.wikimedia.org/wikipedia/commons/7/78/Google_Play_Store_badge_EN.svg"
                  alt="Google Play">
            </div>
         </div>

         <!-- DIVIDER -->
         <div class="app-divider"></div>

         <!-- RIGHT: QR -->
         <div class="app-right">
            <img src="https://api.qrserver.com/v1/create-qr-code/?size=160x160&data=https://akbartravelsonline.com"
               alt="QR Code">
            <p>Scan the QR Code to download<br>the Akbartravels Mobile App</p>
         </div>

      </div>
   </div>
</section>

@endsection