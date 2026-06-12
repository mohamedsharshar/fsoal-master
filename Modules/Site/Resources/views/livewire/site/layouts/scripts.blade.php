<div>
<script src="{{ asset('site/assets/js/vendor/jquery.min.js') }}"></script>

<script src="{{ asset('site/assets/js/vendor/jquery-ui.js') }}"></script>

<script src="{{ asset('site/assets/js/vendor/metismenu.js') }}"></script>

<script src="{{ asset('site/assets/js/vendor/magnifying-popup.js') }}"></script>

<script src="{{ asset('site/assets/js/plugins/swiper.js') }}"></script>

<script src="{{ asset('site/assets/js/plugins/counterup.js') }}"></script>

<script src="{{ asset('site/assets/js/vendor/waypoint.js') }}"></script>

<script src="{{ asset('site/assets/js/vendor/waw.js') }}"></script>

<script src="{{ asset('site/assets/js/plugins/isotop.js') }}"></script>

<script src="{{ asset('site/assets/js/plugins/imagesloaded.pkgd.min.js') }}"></script>

<script src="{{ asset('site/assets/js/plugins/resizer-sensor.js') }}"></script>

<script src="{{ asset('site/assets/js/plugins/sticky-sidebar.js') }}"></script>

<script src="{{ asset('site/assets/js/plugins/twinmax.js') }}"></script>

<script src="{{ asset('site/assets/js/vendor/chroma.min.js') }}"></script>



<script src="{{ asset('site/assets/js/plugins/contact.form.js') }}"></script>

<script src="{{ asset('site/assets/js/plugins/calender.js') }}"></script>

<script src="{{ asset('site/assets/js/uploadimage.js') }}"></script>

<script src="{{ asset('site/assets/js/intlTelInput.js') }}"></script>
<script src="{{ asset('site/assets/js/chosen.jquery.min.js') }}"></script>
<script src="{{ asset('site/assets/js/select2.min.js') }}"></script>
<script src="{{ asset('site/assets/js/jquery.fancybox.js') }}"></script>

<script src="{{ asset('site/assets/js/owl.js') }}"></script>

<script src="{{ asset('site/assets/js/dark.js') }}"></script>
<script src="{{ asset('site/assets/js/deznav-init.js') }}"></script>
<script src="{{ asset('site/assets/js/main.js') }}"></script>
<script src="{{ asset('site/assets/js/newmain.js') }}"></script>

<script src="https://edublink.html.devsblink.com/assets/js/vendor/sal.min.js"></script>

<script src="https://edublink.html.devsblink.com/assets/js/vendor/easypie.js"></script>
<script src="https://edublink.html.devsblink.com/assets/js/vendor/imageloaded.min.js"></script>
<script src="https://edublink.html.devsblink.com/assets/js/vendor/lightbox.min.js"></script>

<script src="https://onlinetutoring.yo-coach.com/js/aos.js"></script>

<script src="{{ asset('site/assets/js/74f.js') }}"></script>
<script src="{{ asset('site/assets/js/main2.js') }}"></script>

<script src="{{ asset('site/assets/js/paralax.min.js') }}"></script>
<script src="{{ asset('site/assets/js/paralax-scroll.min.js') }}"></script>

<script src="{{ asset('site/assets/js/app.js') }}"></script>

<script>
    var input = document.querySelector("#phone");
    window.intlTelInput(input, {

        separateDialCode: true,
        utilsScript: "js/utils.js",
    });
</script>



{{-- ============================================= --}}
<script>

    $(document).on('show.bs.modal', '.modal', function () {
        $('.modal').not(this).modal('hide');
        $('.modal-backdrop').remove();
    });


    $(document).on('click', function(event) {
        $('.modal').each(function() {
            if ($(this).is(':visible') && !$(event.target).closest('.modal-dialog').length) {
                $(this).modal('hide');
                $('.modal-backdrop').remove();       
            }
        });
    });

    $(".modal-backdrop fade show").on('click', function() {
          $(this).modal('hide');
          $('.modal-backdrop').remove();
    });

</script>

{{-- ========================================== --}}
@yield('js')

@stack('scripts')
</div>
