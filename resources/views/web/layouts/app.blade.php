<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Bestex B2B : Loading')</title>

    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Bootstrap -->
    <link href="{{ asset('frontend/css/bootstrap.min.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    


    <!-- Font Awesome -->
    <link href="{{ asset('frontend/css/all.min.css') }}" rel="stylesheet">
    <link href="{{ asset('frontend/css/style.css') }}" rel="stylesheet">
        <link href="{{ asset('frontend/css/app.css') }}" rel="stylesheet">

    @stack('styles')
</head>
<body>
<!-- Page Loader -->
<!-- PAGE LOADER -->
<div id="page-loader">
    <div class="loader-box">

        <!-- Logo -->
        <img src="{{ asset('frontend/img/newlogo.jpg') }}" class="loader-logo" alt="Logo">

        <!-- Lottie Animation -->
        <div id="lottie-loader" class="lottie"></div>

        <!-- Percentage -->
        <div class="loader-percent">
            <span id="loading-percent">0</span>%
        </div>

        <p class="loader-text">Wait A Few Secounds...</p>
    </div>
</div>


@include('web.layouts.header')

<main>
    @yield('content')
</main>

@include('web.layouts.footer')


<script src="https://cdnjs.cloudflare.com/ajax/libs/lottie-web/5.12.2/lottie.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>


<script>
document.addEventListener("DOMContentLoaded", function () {

    /* ================= PAGE LOADER ================= */
    const lottieContainer = document.getElementById('lottie-loader');
    const percentEl = document.getElementById('loading-percent');

    if (lottieContainer && window.lottie) {
        lottie.loadAnimation({
            container: lottieContainer,
            renderer: 'svg',
            loop: true,
            autoplay: true,
            path: 'https://assets10.lottiefiles.com/packages/lf20_usmfx6bp.json'
        });
    }

    if (percentEl) {
        let percent = 0;
        const interval = setInterval(() => {
            percent++;
            percentEl.textContent = percent;
            if (percent >= 100) clearInterval(interval);
        }, 20);
    }

    window.addEventListener('load', function () {
        const loader = document.getElementById('page-loader');
        if (loader) {
            setTimeout(() => loader.classList.add('loader-hide'), 500);
        }
    });

    /* ================= FEATURE SWIPER ================= */
    if (document.querySelector(".featureSwiper")) {
        new Swiper(".featureSwiper", {
            slidesPerView: 1,
            spaceBetween: 24,
            loop: true,
            autoplay: {
                delay: 3000,
                disableOnInteraction: false,
                pauseOnMouseEnter: true
            },
            pagination: {
                el: ".swiper-pagination",
                clickable: true
            },
            breakpoints: {
                768: { slidesPerView: 2 }
            }
        });
    }

    /* ================= CARD SLIDER (FIXED) ================= */
    const slider = document.getElementById("cardSlider");
    const bulletsContainer = document.getElementById("sliderBullets");
    const prevBtn = document.getElementById("prevBtn");
    const nextBtn = document.getElementById("nextBtn");

    if (!slider || !bulletsContainer) return;

    const cards = slider.querySelectorAll(".card");
    const cardWidth = cards[0].offsetWidth + 16;
    const cardsCount = cards.length;

    bulletsContainer.innerHTML = "";

    cards.forEach((_, i) => {
        const bullet = document.createElement("span");
        bullet.className = "bullet" + (i === 0 ? " active" : "");
        bullet.dataset.index = i;
        bulletsContainer.appendChild(bullet);
    });

    let currentIndex = 0;
    let autoScroll;

    function updateSlider(index) {
        slider.scrollTo({
            left: index * cardWidth,
            behavior: "smooth"
        });

        bulletsContainer.querySelectorAll(".bullet").forEach(b => b.classList.remove("active"));
        bulletsContainer.children[index].classList.add("active");
    }

    function startAutoScroll() {
        autoScroll = setInterval(() => {
            currentIndex = (currentIndex + 1) % cardsCount;
            updateSlider(currentIndex);
        }, 3000);
    }

    function stopAutoScroll() {
        clearInterval(autoScroll);
    }

    startAutoScroll();

    bulletsContainer.addEventListener("click", e => {
        if (e.target.classList.contains("bullet")) {
            stopAutoScroll();
            currentIndex = Number(e.target.dataset.index);
            updateSlider(currentIndex);
            startAutoScroll();
        }
    });

    if (prevBtn) {
        prevBtn.addEventListener("click", () => {
            stopAutoScroll();
            currentIndex = currentIndex === 0 ? cardsCount - 1 : currentIndex - 1;
            updateSlider(currentIndex);
            startAutoScroll();
        });
    }

    if (nextBtn) {
        nextBtn.addEventListener("click", () => {
            stopAutoScroll();
            currentIndex = (currentIndex + 1) % cardsCount;
            updateSlider(currentIndex);
            startAutoScroll();
        });
    }

});
</script>


@stack('scripts')
</body>
</html>
