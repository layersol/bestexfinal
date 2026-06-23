<!-- Elegant Sticky Navbar Start -->
<style>

.logo-img {
width:200px;
max-width:100%;
transition:.3s;
}

.logo-img:hover{
transform:scale(1.04);
}

/* header modern look */

/* Updated header look with scroll fix */
.top-header {
    background: #ffffff !important; /* Forces solid white background */
    backdrop-filter: blur(12px);
    border-bottom: 1px solid #f0f0f0;
    position: sticky; /* Keeps it at the top */
    top: 0;
    z-index: 1050 !important; /* Higher than flight cards (which are usually 1-10) */
}

/* menu container */

#headerMenu{
background:transparent;
padding:15px;
border-top:1px solid #eee;
margin-top:10px;
}

#headerMenu > div{
width:100%;
margin-bottom:10px;
}

/* dropdown */

.dropdown-menu{
width:230px;
padding:6px 0;
border-radius:14px;
border:none;
overflow:hidden;
box-shadow:0 15px 40px rgba(0,0,0,0.12);
animation:fadeDrop .2s ease;
}

@keyframes fadeDrop{
from{
opacity:0;
transform:translateY(-6px);
}
to{
opacity:1;
transform:translateY(0);
}
}

.dropdown-item{
display:flex;
align-items:center;
gap:12px;
padding:12px 18px;
font-size:14px;
color:#333;
transition:.2s;
}

.dropdown-item i{
width:20px;
text-align:center;
font-size:16px;
color:#444;
}

.dropdown-item:hover{
background:#f5f7fb;
transform:translateX(2px);
}

/* balance */

.balance-box{
text-align:left !important;
}

.balance-refresh{
border-radius:50%;
padding:6px 8px;
transition:.25s;
}

.balance-refresh:hover{
background:#f1f5f9;
}

.balance-refresh i{
transition: transform .4s ease;
}

.balance-refresh:hover i{
transform:rotate(180deg);
}

/* logout button */

.logout-btn{
background:#d92b2b;
color:white !important;
justify-content:center;
font-weight:600;
border-radius:8px;
}

.logout-btn:hover{
background:#ADD8E6 !important;
color:white !important;
}

/* mobile */

@media (min-width:768px){
.logo-img{
width:150px;
}
}

</style>

<header class="top-header sticky-top bg-white shadow-sm">
    <div class="container px-3">
        <div class="d-flex align-items-center justify-content-between py-2">

            <!-- LOGO -->
            <a href="{{ url('/') }}" class="d-flex align-items-center text-decoration-none">
                <img src="{{ asset('frontend/img/newlogo.jpg') }}"
                     alt="Logo"
                     class="logo-img">
            </a>

            <!-- MOBILE TOGGLE -->
            <button class="btn d-md-none"
                    data-bs-toggle="collapse"
                    data-bs-target="#headerMenu">
                <i class="fa fa-bars fs-4"></i>
            </button>

            <!-- RIGHT MENU -->
            <div class="collapse d-md-flex align-items-center gap-4"
                 id="headerMenu">

                <!-- LANGUAGE -->
                <div class="dropdown">
                    <a class="dropdown-toggle text-dark fw-semibold text-decoration-none"
                       href="#" data-bs-toggle="dropdown">
                        <img src="https://flagcdn.com/w20/us.png" class="me-1">
                        ENGLISH
                        <i class="fa fa-chevron-down small text-muted"></i>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="#">English</a></li>
                        <li><a class="dropdown-item" href="#">Arabic</a></li>
                    </ul>
                </div>

                <!-- CURRENCY -->
                <div class="dropdown">
                    <a class="dropdown-toggle fw-semibold text-dark text-decoration-none"
                       href="#" data-bs-toggle="dropdown">
                        USD
                        <i class="fa fa-chevron-down small text-muted"></i>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="#">USD</a></li>
                        <li><a class="dropdown-item" href="#">INR</a></li>
                        <li><a class="dropdown-item" href="#">PKR</a></li>
                    </ul>
                </div>

                <!-- BALANCE -->
<div class="balance-box text-md-end d-flex align-items-center gap-2">
    <div>
        
        <div id="user-balance" class="fw-bold text-success">
        ₹ {{ number_format(auth()->user()?->transections()->sum('amount') ?? 0, 2) }}



        </div>
    </div>

    <button class="btn btn-light btn-sm balance-refresh"
            title="Refresh Balance">
        <i class="fa fa-rotate"></i>
    </button>
</div>


                <!-- USER MENU -->
                @auth
                <div class="dropdown">
                    <a class="d-flex align-items-center gap-2 text-decoration-none"
                       href="#" data-bs-toggle="dropdown">
                        <i class="fa fa-user-circle fs-4 text-secondary"></i>
                       <span class="fw-semibold text-dark">
    {{ ucwords(strtolower(auth()->user()->name)) }}
</span>
                        <i class="fa fa-chevron-down small text-muted"></i>
                    </a>

                    <ul class="dropdown-menu dropdown-menu-end shadow" style="width:280px;">
                        <li>
                            <a class="dropdown-item" href="{{ route('admin.index') }}">
                                <i class="fa-solid fa-table-columns me-2"></i> Dashboard
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item" href="#">
                                <i class="fa-solid fa-calendar-check me-2"></i> My Bookings
                            </a>
                        </li>
                         <li>
                            <a class="dropdown-item" href="#">
                                <i class="fa-solid fa-building-columns me-2"></i> Accounts
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item" href="#">
                                <i class="fa-solid fa-wallet me-2"></i> Recharge
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item" href="#">
                                <i class="fa-solid fa-chart-line me-2"></i> Sales
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item" href="#">
                                <i class="fa-solid fa-user me-2"></i> My Profile
                            </a>
                        </li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <a class="dropdown-item logout-btn"
                              href="{{ route('logout') }}">
                              <i class="fa-solid fa-power-off" style="color: rgb(255, 255, 255);"></i> Logout
                            </a>
                        </li>
                    </ul>
                </div>
                @else
                    <a href="{{ route('login') }}" class="btn btn-outline-dark">
                        Login
                    </a>
                @endauth

            </div>
        </div>
    </div>
</header>

<!-- Elegant Sticky Navbar End -->

<style>
    .nav-item .dropdown:hover >  {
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

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {

    // Function to fetch balance
    function fetchBalance() {
        const icon = $('.balance-refresh').find('i');
        icon.addClass('fa-spin'); // start spin

        $.ajax({
            url: "{{ route('balance.get') }}",
            method: "GET",
            dataType: "json",
            success: function(response) {
                if(response.success) {
                    $('#user-balance').text('₹ ' + response.balance);
                } else {
                    $('#user-balance').text('00.0');
                }
            },
            error: function() {
                $('#user-balance').text('00.0');
            },
            complete: function() {
                icon.removeClass('fa-spin'); // stop spin
            }
        });
    }

    // Fetch balance on page load
    fetchBalance();

    // Fetch balance on refresh button click
    $('.balance-refresh').on('click', function() {
        fetchBalance();
    });

});
</script>
