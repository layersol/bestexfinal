@extends('web.layouts.app')

@section('title', 'Welcome to BestEx Travels')

@section('content')

<style>
   .icon-menu-wrapper {
       margin-top: 35px;
   }
</style>
    <!-- =================== HORIZONTAL CARD SLIDER WITH AUTO-PLAY + BULLETS =================== -->
    <!--<section class="top-banner text-center position-relative py-5"-->
    <!--    style="background: url('{{ asset('frontend/img/genting-dream-v1.jpg') }}') center/cover no-repeat; min-height: 500px;">-->
    <!--    <div class="container py-5">-->
    <!--        <h2 class="text-white mb-4">Featured Destinations</h2>-->
    <!--        <div class="position-relative">-->
                <!-- Arrow Buttons -->
    <!--            <button class="btn btn-dark position-absolute top-50 start-0 translate-middle-y slider-btn"-->
    <!--                style="z-index: 500;" id="prevBtn">-->
    <!--                <i class="fa fa-chevron-left"></i>-->
    <!--            </button>-->
    <!--            <button class="btn btn-dark position-absolute top-50 end-0 translate-middle-y slider-btn"-->
    <!--                style="z-index: 500;" id="nextBtn">-->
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
                    <!--<div class="card">-->
                    <!--    <img src="https://picsum.photos/300/200?random=46" class="card-img-top">-->
                    <!--    <div class="card-body text-center">-->
                    <!--        <h5>Sydney</h5>-->
                    <!--    </div>-->
                    <!--</div>-->
    <!--            </div>-->
                <!-- Bullet Indicators -->
    <!--            <div class="slider-bullets text-center mt-4" id="sliderBullets"></div>-->
    <!--        </div>-->
    <!--    </div>-->
    
    <!--</section>-->
    <!-- =================== FLOATING MENU ICONS =================== -->
    <section class="icon-menu-wrapper">
        <div class="container">
            <div class="icon-menu-container">
                <div class="menu-item">
                    <a class="text-decoration-none" href="{{ route('flights.home') }}">
                        <img src="https://cdn-icons-png.flaticon.com/512/5179/5179776.png" class="menu-icon">
                        <p>FLIGHTS</p>
                    </a>
                </div>
                <div class="menu-item">
                    <a class="text-decoration-none" href="{{ route('groupfares.home') }}">
                        <img src="https://d1yei2z3i6k35z.cloudfront.net/13101957/69b24cf0706ae_LOGOWHITE.png" class="menu-icon">
                        <p>GROUP FARES</p>
                    </a>
                </div>
                <div class="menu-item">
                    <a class="text-decoration-none" href="{{ route('hotels.home') }}">
                        <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQxl0ZnVxd0Ffw3XKAQaomULV66zeoEg2uYNE1ibtCgZg&s=10" class="menu-icon">
                        <p>HOTELS</p>
                    </a>
                </div>
            </div>
        </div>
    </section>
    
    <!-- =================== AGENT REGISTRATION =================== -->
    <!--<section class="text-center py-5">-->
    <!--    <a href="">-->
    <!--        <img src="https://freepngimg.com/save/100432-white-frame-free-clipart-hd/1098x727"> </a>-->
    <!--    <div class="heading mt-3">-->
    <!--        <h4 class="ng-tns-c4188034115-0"><i class="ng-tns-c4188034115-0">Start Your Profitable Business Today With</i>-->
    <!--        </h4>-->
    <!--        <h1 class="ng-tns-c4188034115-0">The Best Travel Portal in India</h1>-->
    <!--    </div>-->
    <!--</section>-->
    <!-- =================== FEATURE BOXES =================== -->
    <!--<section class="py-5 bg-light">-->
    <!--    <div class="container">-->
            <!-- Swiper -->
    <!--        <div class="swiper featureSwiper">-->
    <!--            <div class="swiper-wrapper">-->
                    <!-- Slide -->
    <!--                <div class="swiper-slide">-->
    <!--                    <div class="feature-card d-flex gap-4">-->
    <!--                        <div class="icon-circle">-->
    <!--                            <img src="https://picsum.photos/60?random=12" alt="">-->
    <!--                        </div>-->
    <!--                        <div>-->
    <!--                            <h5>Earn High Commissions</h5>-->
    <!--                            <p>-->
    <!--                                Earn great commissions on selling travel products such as Flights,-->
    <!--                                Hotels, Rail, Bus, Insurance, Cabs, Holidays, Visas and many more.-->
    <!--                                More bookings, more revenue.-->
    <!--                            </p>-->
    <!--                        </div>-->
    <!--                    </div>-->
    <!--                </div>-->
                    <!-- Slide -->
    <!--                <div class="swiper-slide">-->
    <!--                    <div class="feature-card d-flex gap-4">-->
    <!--                        <div class="icon-circle">-->
    <!--                            <img src="https://picsum.photos/60?random=15" alt="">-->
    <!--                        </div>-->
    <!--                        <div>-->
    <!--                            <h5>55K+ Registered Agents</h5>-->
    <!--                            <p>-->
    <!--                                Trusted by thousands of agents worldwide to grow and scale-->
    <!--                                their travel business with confidence.-->
    <!--                            </p>-->
    <!--                        </div>-->
    <!--                    </div>-->
    <!--                </div>-->
                    <!-- Slide -->
    <!--                <div class="swiper-slide">-->
    <!--                    <div class="feature-card d-flex gap-4">-->
    <!--                        <div class="icon-circle">-->
    <!--                            <img src="https://picsum.photos/60?random=18" alt="">-->
    <!--                        </div>-->
    <!--                        <div>-->
    <!--                            <h5>Global Inventory</h5>-->
    <!--                            <p>-->
    <!--                                Access global flights, hotels, and travel services-->
    <!--                                from a single powerful platform.-->
    <!--                            </p>-->
    <!--                        </div>-->
    <!--                    </div>-->
    <!--                </div>-->
    <!--            </div>-->
                <!-- Pagination -->
    <!--            <div class="swiper-pagination mt-4"></div>-->
    <!--        </div>-->
    <!--    </div>-->
    <!--</section>-->
    <!-- =================== GLOBAL PARTNERS =================== -->
    <section class="py-5 text-center">
        <h2 class="section-title">Our Global Partners</h2>
        <div class="container d-flex flex-wrap justify-content-center gap-3">
            <ul class="list-unstyled d-flex flex-wrap justify-content-center gap-3 container">
                <li>
                    <div class="item">
                        <img src="https://img-cdn.publive.online/fit-in/640x430/filters:format(webp)/afaqs/media/post_attachments/fe98a40f4e893b1d283afd520bd561624bbb6001b72f6bfb1dba907a959e372c.PNG" alt="">
                    </div>
                </li>
                <li>
                    <div class="item">
                        <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/c/ce/SalamAir-logo.jpg/1280px-SalamAir-logo.jpg" alt="">
                    </div>
                </li>
                <li>
                    <div class="item">
                        <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSXVLBScCmXy9waCYjOSKzxEXDzluUNmjC15w&s" alt="">
                    </div>
                </li>
                <li>
                    <div class="item">
                        <img src="https://upload.wikimedia.org/wikipedia/commons/2/22/Akasa_Air_logo_with_slogan.png" alt="">
                    </div>
                </li>
                <li>
                    <div class="item">
                        <img src="https://static.businessworld.in/1668489796_3IldGQ_SPICE.jpg" alt="">
                    </div>
                </li>
            </ul>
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
    <!-- =================== WHY SECTION =================== -->
    <!--<section class="why-akbar py-5">-->
    <!--    <div class="container">-->
    <!--        <div class="row align-items-center g-5">-->
                <!-- LEFT IMAGE -->
    <!--            <div class="col-lg-6 text-center">-->
    <!--                <img src="{{ asset('frontend/img/why.jpg') }}" class="img-fluid" alt="Why Akbar">-->
    <!--            </div>-->
                <!-- RIGHT CONTENT -->
    <!--            <div class="col-lg-6">-->
    <!--                <h2 class="fw-bold mb-3">Why bestex.com?</h2>-->
    <!--                <p>-->
    <!--                    The B2B division of Akbar Travels of India Pvt. Ltd. stands out as an-->
    <!--                    industry leader with over 45 years of experience, trusted by 55,000+-->
    <!--                    registered agents and boasting high customer satisfaction.-->
    <!--                </p>-->
    <!--                <p>-->
    <!--                    Our Travel Partners benefit from end-to-end B2B solutions like high-->
    <!--                    commissions, exclusive promotions, instant bookings via mobile-friendly-->
    <!--                    portals and apps, easy API integration, white-label options and secure-->
    <!--                    payments.-->
    <!--                </p>-->
    <!--                <p>-->
    <!--                    <strong>bestex.com</strong> works on web, mobile, and app,-->
    <!--                    giving you the freedom to run your business full-time, part-time, or on-->
    <!--                    the go.-->
    <!--                </p>-->
    <!--                <p class="fw-bold">-->
    <!--                    Become a Partner today! Register now to start your travel business with-->
    <!--                    Asia’s leading B2B travel portal.-->
    <!--                </p>-->
    <!--            </div>-->
    <!--        </div>-->
    <!--    </div>-->
    <!--</section>-->
    <!-- =================== ABOUT US =================== -->
    <!--<section class="about-wrap py-5">-->
    <!--    <div class="container">-->
    <!--        <div class="about-card">-->
                <!-- LEFT -->
    <!--            <div class="about-left">-->
                    <!-- <small class="text-warning fw-semibold">Insight</small> -->
    <!--                <h2 class="fw-bold mt-2">About Us</h2>-->
    <!--                <img src="{{ asset('frontend/img/about-us.svg') }}"-->
    <!--                    alt="About Us">-->
    <!--            </div>-->

                <!-- RIGHT -->
    <!--            <div class="about-right">-->
    <!--                <p>-->
    <!--                    Bestex Travels of India Private Limited, headquartered in Mumbai,-->
    <!--                    Maharashtra, is a leading travel company founded in 1978 by-->
    <!--                    Mr. K.V. Abdul Nazar and has grown into one of India's most recognized-->
    <!--                    travel brands globally.-->
    <!--                </p>-->

    <!--                <p>-->
    <!--                    <strong>bestex.com</strong>, the exclusive B2B division of-->
    <!--                    Bestex Travels of India Pvt Ltd, is Asia's leading B2B travel portal-->
    <!--                    designed exclusively for Travel Agents, Agencies, and Corporate-->
    <!--                    Partners.-->
    <!--                </p>-->

    <!--                <p>-->
    <!--                    Our platform brings together 17+ travel products including flights,-->
    <!--                    hotels, holidays, rail, bus, car rentals, utilities, insurance,-->
    <!--                    cruises, medical tourism and more.-->
    <!--                </p>-->
    <!--            </div>-->

    <!--        </div>-->

    <!--    </div>-->
    <!--</section>-->

@endsection