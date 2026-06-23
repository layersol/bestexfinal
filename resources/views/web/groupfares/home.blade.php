@extends('web.layouts.app')

@section('title', 'GroupFare Home')

@section('content')

<style>
.flight-card {
    background: #fff;
  border-radius: 12px;
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
  padding: 25px;
  transition: all 0.3s ease;
}
</style>
    <!-- =================== HORIZONTAL CARD SLIDER WITH AUTO-PLAY + BULLETS =================== -->
    <!--<section class="top-banner text-center position-relative py-5"-->
    <!--    style="background: url('{{ asset('frontend/img/genting-dream-v1.jpg') }}') center/cover no-repeat; min-height: 500px;">-->
    <!--    <div class="container py-5">-->
    <!--        <h2 class="text-white mb-4">Featured Destinations</h2>-->

    <!--        <div class="position-relative">-->
                <!-- Arrow Buttons -->
    <!--            <button class="btn btn-dark position-absolute top-50 start-0 translate-middle-y slider-btn" style="z-index: 500;" id="prevBtn">-->
    <!--                <i class="fa fa-chevron-left"></i>-->
    <!--            </button>-->
    <!--            <button class="btn btn-dark position-absolute top-50 end-0 translate-middle-y slider-btn" style="z-index: 500;" id="nextBtn">-->
    <!--                <i class="fa fa-chevron-right"></i>-->
    <!--            </button>-->

                <!-- Card Slider -->
    <!--            <div class="card-slider d-flex gap-3 overflow-hidden px-3" id="cardSlider">-->

                    <!-- 6 Cards -->
    <!--                <div class="card">-->
    <!--                    <img src="https://picsum.photos/300/200?random=41" class="card-img-top">-->
    <!--                    <div class="card-body text-center">-->
    <!--                        <h5>Paris</h5>-->
    <!--                    </div>-->
    <!--                </div>-->
    <!--                <div class="card">-->
    <!--                    <img src="https://picsum.photos/300/200?random=42" class="card-img-top">-->
    <!--                    <div class="card-body text-center">-->
    <!--                        <h5>London</h5>-->
    <!--                    </div>-->
    <!--                </div>-->
    <!--                <div class="card">-->
    <!--                    <img src="https://picsum.photos/300/200?random=43" class="card-img-top">-->
    <!--                    <div class="card-body text-center">-->
    <!--                        <h5>Tokyo</h5>-->
    <!--                    </div>-->
    <!--                </div>-->
    <!--                <div class="card">-->
    <!--                    <img src="https://picsum.photos/300/200?random=44" class="card-img-top">-->
    <!--                    <div class="card-body text-center">-->
    <!--                        <h5>Dubai</h5>-->
    <!--                    </div>-->
    <!--                </div>-->
    <!--                <div class="card">-->
    <!--                    <img src="https://picsum.photos/300/200?random=45" class="card-img-top">-->
    <!--                    <div class="card-body text-center">-->
    <!--                        <h5>New York</h5>-->
    <!--                    </div>-->
    <!--                </div>-->
    <!--                <div class="card">-->
    <!--                    <img src="https://picsum.photos/300/200?random=46" class="card-img-top">-->
    <!--                    <div class="card-body text-center">-->
    <!--                        <h5>Sydney</h5>-->
    <!--                    </div>-->
    <!--                </div>-->

    <!--            </div>-->

                <!-- Bullet Indicators -->
    <!--            <div class="slider-bullets text-center mt-4" id="sliderBullets"></div>-->

    <!--        </div>-->
    <!--    </div>-->
    <!--</section>-->

  
    <!-- =================== FLOATING MENU ICONS =================== -->
    <!--<section class="icon-menu-wrapper">-->
    <!--    <div class="container">-->
    <!--        <div class="icon-menu-container">-->

    <!--            <div class="menu-item">-->
    <!--                <img src="https://picsum.photos/60?random=1" class="menu-icon">-->
    <!--                <p>Flights</p>-->
    <!--            </div>-->

    <!--            <div class="menu-item">-->
    <!--                <img src="https://picsum.photos/60?random=2" class="menu-icon">-->
    <!--                <p>Group Fares</p>-->
    <!--            </div>-->



    <!--            <div class="menu-item">-->
    <!--                <img src="https://picsum.photos/60?random=4" class="menu-icon">-->
    <!--                <p>HOTEL</p>-->
    <!--            </div>-->

    <!--        </div>-->
    <!--    </div>-->

    <!--</section>-->



    <!-- =================== FEATURE BOXES =================== -->
    <section class="py-5 bg-light">
        <div class="container">

           @php use Illuminate\Support\Facades\DB; @endphp

  @if(empty($Routes) || count($Routes) === 0)
    <div class="alert alert-light text-center shadow-sm border rounded py-4">
      <i class="fa-solid fa-circle-exclamation text-muted me-2"></i> 
      OOPS! There Is No Flight Available.
    </div>
  @else
    @foreach($Routes as $f)
      @php
        $origin = DB::table('flights_airports')->where('code', is_array($f) ? $f['origin'] : $f->origin)->first();
        $arrival = DB::table('flights_airports')->where('code', is_array($f) ? $f['destination'] : $f->destination)->first();
      @endphp

      <div class="flight-card">
        <div class="row align-items-center gy-3">
          <!-- 🛫 Departure -->
          <div class="col-12 col-md-3 text-center text-md-start">
            <div class="flight-point">
              <h6><i class="fa-solid fa-plane-departure text-primary me-1"></i>{{ $origin->city ?? '' }}</h6>
              <span>({{ is_array($f) ? $f['origin'] : $f->origin }})</span>
            </div>
          </div>

          <!-- ✈️ Direction -->
          <div class="col-12 col-md-3">
            <div class="flight-direction">
              <i class="fa-solid fa-plane"></i>
            </div>
          </div>

          <!-- 🛬 Arrival -->
          <div class="col-12 col-md-3 text-center text-md-end">
            <div class="flight-point">
              <h6><i class="fa-solid fa-plane-arrival text-success me-1"></i>{{ $arrival->city ?? '' }}</h6>
              <span>({{ is_array($f) ? $f['destination'] : $f->destination }})</span>
            </div>
          </div>

          <!-- 🎟️ Button -->
          <div class="col-12 col-md-3 mt-3 text-center">
            <a href="{{ route('groupfares.routes.view', is_array($f) ? $f['id'] : $f->id) }}" class="select-btn">
              SELECT FLIGHT
            </a>
          </div>
        </div>
      </div>

    @endforeach
  @endif

        </div>
    </section>

    <!-- =================== MOBILE APP =================== -->
    <section class="app-download-section py-5">
        <div class="container">
            <div class="app-download-box">
                 <!--LEFT: MOBILE IMAGE -->
                <div class="app-left">
                      <img src="{{ asset('frontend/img/transLogo.png') }}" alt="Mobile App" class="img-fluid">
                </div>
                 <!--CENTER: TEXT + BUTTONS -->
                <div class="app-center">
                    <h2>Download<br>Our Mobile App</h2>
                    <div class="store-buttons">
                        <img src="https://upload.wikimedia.org/wikipedia/commons/7/78/Google_Play_Store_badge_EN.svg"
                            alt="Google Play">
                        <img src="https://developer.apple.com/assets/elements/badges/download-on-the-app-store.svg"
                            alt="App Store">
                    </div>
                </div>

                 <!--DIVIDER -->
                <div class="app-divider"></div>

                 <!--RIGHT: QR -->
                <div class="app-right">
                    <img src="https://api.qrserver.com/v1/create-qr-code/?size=160x160&data=https://akbartravelsonline.com"
                        alt="QR Code">
                    <p>Scan The QR Code To Download<br>The BestexB2B Mobile App</p>
                </div>

            </div>
        </div>
    </section>


 

@endsection
