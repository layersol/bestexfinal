<!-- Elegant Sticky Navbar Start -->
<header class="top-header sticky-top bg-white shadow-sm">
    <div class="container d-flex justify-content-between align-items-center py-3">
        <!-- Logo -->
        <a href="{{ url('/') }}" class="d-flex align-items-center text-decoration-none">
            <img src="{{ asset('frontend/img/bestlogo.jpg') }}" alt="Logo" width="200" class="me-2">
        </a>

        <!-- Navigation -->
        <nav>
            <ul class="nav">
                <li class="nav-item">
                    <a href="{{ url('/') }}" class="nav-link text-dark px-3 fw-semibold">HOME</a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('flights.home') }}" class="nav-link text-dark px-3 fw-semibold">FLIGHTS</a>
                </li>
                  <li class="nav-item">
                    <a href="{{ route('groupfares.home') }}" class="nav-link text-dark px-3 fw-semibold">GROUP FARES</a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('hotels.home') }}" class="nav-link text-dark px-3 fw-semibold">HOTELS</a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('pages.about') }}" class="nav-link text-dark px-3 fw-semibold">ABOUT</a>
                </li>
<li class="nav-item dropdown ms-3">
    @auth
        <a class="nav-link dropdown-toggle fw-bold"
           href="#"
           role="button">
            {{ trim(auth()->user()->name) }}
        </a>

        <ul class="dropdown-menu dropdown-menu-end">

         <li>
                <a class="dropdown-item" href="{{ route('admin.index') }}">Dashboard</a>
            </li>
            <li>
                <a class="dropdown-item" href="#">Profile</a>
            </li>

            

            
            <li>

             <a class="dropdown-item" href="{{ route('logout') }}">Logout</a>
                <!-- <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="dropdown-item">Logout</button>
                </form> -->
            </li>
        </ul>
    @else
        <a href="{{ route('login') }}" class="btn btn-light fw-bold">
            Login
        </a>
    @endauth
</li>



            </ul>
        </nav>
    </div>
</header>
<!-- Elegant Sticky Navbar End -->

<style>
    .nav-item.dropdown:hover > .dropdown-menu {
    display: block;
    margin-top: 0;
}

.nav-item.dropdown > .dropdown-toggle::after {
    vertical-align: middle;
}

</style>
<script>
document.querySelectorAll('.dropdown').forEach(function (dropdown) {
    dropdown.addEventListener('mouseenter', function () {
        this.querySelector('.dropdown-menu').classList.add('show');
    });
    dropdown.addEventListener('mouseleave', function () {
        this.querySelector('.dropdown-menu').classList.remove('show');
    });
});
</script>

