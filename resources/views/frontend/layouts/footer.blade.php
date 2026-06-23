<!-- 
    !============= Footer Area Start ===========!
 -->




<!-- ==================Start Js Link===================== -->
<script src="{{ asset('assets/frontend/js/jquery-2.2.4.min.js') }} "></script>
<script src="{{ asset('assets/frontend/js/popper.min.js') }} "></script>
<script src="{{ asset('assets/frontend/js/bootstrap.min.js') }} "></script>
<script src="{{ asset('assets/frontend/js/moment.min.js') }} "></script>
<script src="{{ asset('assets/frontend/js/jquery.easing.1.3.js') }} "></script>
<script src="{{ asset('assets/frontend/js/imagesloaded.pkgd.min.js') }} "></script>
<script src="{{ asset('assets/frontend/js/isotope.pkgd.min.js') }} "></script>
<script src="{{ asset('assets/frontend/js/instafeed.min.js') }} "></script>
<script src="{{ asset('assets/frontend/js/waypoints.min.js') }} "></script>
<script src="{{ asset('assets/frontend/js/jquery.counterup.min.js') }} "></script>
<script src="{{ asset('assets/frontend/js/jquery.magnific-popup.min.js') }} "></script>
<script src="{{ asset('assets/frontend/js/jquery.scrollUp.min.js') }} "></script>
<script src="{{ asset('assets/frontend/js/owl.carousel.min.js') }} "></script>
<script src="{{ asset('assets/frontend/js/TweenMax.min.js') }} "></script>
<script src="{{ asset('assets/frontend/js/scrollax.min.js') }} "></script>
<script src="https://maps.googleapis.com/maps/api/js?v=3&key=AIzaSyCy7becgYuLwns3uumNm6WdBYkBpLfy44k"></script>
<script src="{{ asset('assets/frontend/js/wow.js') }} "></script>
<script src="{{ asset('assets/frontend/js/jquery.overlayScrollbars.min.js') }} "></script>
<script src="{{ asset('assets/frontend/js/jquery-ui.js') }} "></script>
<script src="{{ asset('assets/frontend/js/jquery.appear.js') }} "></script>
<script src="{{ asset('assets/frontend/js/select2.min.js') }} "></script>
<script src="{{ asset('assets/frontend/js/slick.min.js') }} "></script>
<script src="{{ asset('assets/frontend/js/slider-range.js') }} "></script>
<script src="{{ asset('assets/frontend/js/vivus.min.js') }} "></script>
<script src="{{ asset('assets/frontend/js/tippy.all.min.js') }} "></script>
<script src="{{ asset('assets/frontend/js/app.js') }} "></script>


<script src="{{ asset('assets/frontend/js/airportautocomplete.js') }}"></script>

<script src="{{ asset('assets/frontend/js/authentications.js ') }}"></script>
<script src="{{ asset('assets/frontend/js/customeJquery.js') }}"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/noUiSlider/14.6.4/nouislider.min.js"></script>

<script src="{{ url('assets/frontend/js/filters.js') }}"></script>

@yield('scripts')
<!-- ==================End Js Link===================== -->
<script>
    document.addEventListener('submit', function(event) {
        const form = event.target.closest('form');
        const button = form.querySelector('.has-spinner');

        if (!button) {
        return; // If the submitted element is not a form, exit the function
        }

        if (!form.checkValidity()) {
        event.preventDefault(); // Prevent the form submission for demonstration purposes
        return;
        }

        const spinner = document.createElement('span');
        spinner.classList.add('spinner');
        button.appendChild(spinner);

        button.classList.add('loading');
        button.disabled = true; // Disable the button while loading

    });
</script>
</body>

</html>
