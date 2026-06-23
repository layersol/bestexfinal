@extends('web.layouts.app')

@section('title', 'Our Services')

@section('content')
    <!-- =================== HORIZONTAL CARD SLIDER WITH AUTO-PLAY + BULLETS =================== -->
    <section class="top-banner text-center position-relative py-5"
        style="background: url('{{ asset('frontend/img/genting-dream-v1.jpg') }}') center/cover no-repeat; min-height: 500px;">
        <div class="container py-5">
            <h2 class="text-white mb-4">Featured Destinations</h2>

            <div class="position-relative">
                <!-- Arrow Buttons -->
                <button class="btn btn-dark position-absolute top-50 start-0 translate-middle-y slider-btn"
                    style="z-index: 500;" id="prevBtn">
                    <i class="fa fa-chevron-left"></i>
                </button>
                <button class="btn btn-dark position-absolute top-50 end-0 translate-middle-y slider-btn"
                    style="z-index: 500;" id="nextBtn">
                    <i class="fa fa-chevron-right"></i>
                </button>

                <!-- Card Slider -->
                <div class="card-slider d-flex gap-3 overflow-hidden px-3" id="cardSlider">

                    <!-- 6 Cards -->
                    <div class="card">
                        <img src="https://picsum.photos/300/200?random=41" class="card-img-top">
                        <div class="card-body text-center">
                            <h5>Paris</h5>
                        </div>
                    </div>
                    <div class="card">
                        <img src="https://picsum.photos/300/200?random=42" class="card-img-top">
                        <div class="card-body text-center">
                            <h5>London</h5>
                        </div>
                    </div>
                    <div class="card">
                        <img src="https://picsum.photos/300/200?random=43" class="card-img-top">
                        <div class="card-body text-center">
                            <h5>Tokyo</h5>
                        </div>
                    </div>
                    <div class="card">
                        <img src="https://picsum.photos/300/200?random=44" class="card-img-top">
                        <div class="card-body text-center">
                            <h5>Dubai</h5>
                        </div>
                    </div>
                    <div class="card">
                        <img src="https://picsum.photos/300/200?random=45" class="card-img-top">
                        <div class="card-body text-center">
                            <h5>New York</h5>
                        </div>
                    </div>
                    <div class="card">
                        <img src="https://picsum.photos/300/200?random=46" class="card-img-top">
                        <div class="card-body text-center">
                            <h5>Sydney</h5>
                        </div>
                    </div>

                </div>

                <!-- Bullet Indicators -->
                <div class="slider-bullets text-center mt-4" id="sliderBullets"></div>

            </div>
        </div>
    </section>




    <!-- =================== WHY SECTION =================== -->
    <section class="why-akbar py-5">
        <div class="container">
            <div class="row align-items-center g-5">

                <!-- LEFT IMAGE -->
                <div class="col-lg-6 text-center">
                    <img src="{{ asset('frontend/img/why.jpg') }}" class="img-fluid" alt="Why Akbar">
                </div>

                <!-- RIGHT CONTENT -->
                <div class="col-lg-6">
                    <h2 class="fw-bold mb-3">Why bestex.com?</h2>

                    <p>
                        The B2B division of Akbar Travels of India Pvt. Ltd. stands out as an
                        industry leader with over 45 years of experience, trusted by 55,000+
                        registered agents and boasting high customer satisfaction.
                    </p>

                    <p>
                        Our Travel Partners benefit from end-to-end B2B solutions like high
                        commissions, exclusive promotions, instant bookings via mobile-friendly
                        portals and apps, easy API integration, white-label options and secure
                        payments.
                    </p>

                    <p>
                        <strong>bestex.com</strong> works on web, mobile, and app,
                        giving you the freedom to run your business full-time, part-time, or on
                        the go.
                    </p>

                    <p class="fw-bold">
                        Become a Partner today! Register now to start your travel business with
                        Asia’s leading B2B travel portal.
                    </p>
                </div>

            </div>
        </div>
    </section>


    <!-- =================== ABOUT US =================== -->
    <section class="about-wrap py-5">
        <div class="container">

            <div class="about-card">

                <!-- LEFT -->
                <div class="about-left">
                    <!-- <small class="text-warning fw-semibold">Insight</small> -->
                    <h2 class="fw-bold mt-2">About Us</h2>

                    <img src="https://content.akbartravelsonline.com/b2brevamp/S4V1/assets/v2images/new/about-us.svg"
                        alt="About Us">
                </div>

                <!-- RIGHT -->
                <div class="about-right">
                    <p>
                        Bestex Travels of India Private Limited, headquartered in Mumbai,
                        Maharashtra, is a leading travel company founded in 1978 by
                        Mr. K.V. Abdul Nazar and has grown into one of India's most recognized
                        travel brands globally.
                    </p>

                    <p>
                        <strong>bestex.com</strong>, the exclusive B2B division of
                        Bestex Travels of India Pvt Ltd, is Asia's leading B2B travel portal
                        designed exclusively for Travel Agents, Agencies, and Corporate
                        Partners.
                    </p>

                    <p>
                        Our platform brings together 17+ travel products including flights,
                        hotels, holidays, rail, bus, car rentals, utilities, insurance,
                        cruises, medical tourism and more.
                    </p>
                </div>

            </div>

        </div>
    </section>

@endsection