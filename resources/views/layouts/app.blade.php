<!DOCTYPE html>
<html lang="zxx">

<!-- Mirrored from html.awaikenthemes.com/arya/ by HTTrack Website Copier/3.x [XR&CO'2014], Thu, 21 Aug 2025 05:56:09 GMT -->

<head>
    <!-- Meta -->
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1">
    <meta name="description" content="">
    <meta name="keywords" content="">
    <meta name="author" content="Awaiken">
    <!-- Page Title -->
    <title>Arya</title>
    <!-- Favicon Icon -->
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('website/images/favicon.png')}}">
    <!-- Google Fonts Css-->
    <link rel="preconnect" href="https://fonts.googleapis.com/">
    <link rel="preconnect" href="https://fonts.gstatic.com/" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Hanken+Grotesk:ital,wght@0,100..900;1,100..900&amp;display=swap"
        rel="stylesheet">
    <!-- Bootstrap Css -->
    <link href="{{ asset('website/css/bootstrap.min.css')}}" rel="stylesheet" media="screen">
    <!-- SlickNav Css -->
    <link href="{{ asset('website/css/slicknav.min.css')}}" rel="stylesheet">
    <!-- Swiper Css -->
    <link rel="stylesheet" href="{{ asset('website/css/swiper-bundle.min.css')}}">
    <!-- Font Awesome Icon Css-->
    <link href="{{ asset('website/css/all.min.css')}}" rel="stylesheet" media="screen">
    <!-- Animated Css -->
    <link href="{{ asset('website/css/animate.css')}}" rel="stylesheet">
    <!-- Magnific Popup Core Css File -->
    <link rel="stylesheet" href="{{ asset('website/css/magnific-popup.css')}}">
    <!-- Mouse Cursor Css File -->
    <link rel="stylesheet" href="{{ asset('website/css/mousecursor.css')}}">
    <!-- Main Custom Css -->
    <link href="{{ asset('website/css/custom.css')}}" rel="stylesheet" media="screen">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" rel="stylesheet" />
</head>

<body>
    
    
 @if(request()->is('terms-conditions') || request()->is('privacy-policy'))
    @include('layouts.header1')
@else
    @include('layouts.header')
@endif
        <!-- Preloader Start -->
    <div class="preloader">
        <div class="loading-container">
            <div class="loading"></div>
            <div id="loading-icon"><img src="{{ asset('website/images/footer-bg.png')}}" alt=""></div>
        </div>
    </div>
    <!-- Preloader End -->

    {{-- Content --}}
    <main>
        @yield('content')
    </main>

    {{-- Footer --}}
    @include('layouts.footer')

    {{-- Scripts (jQuery first) --}}
    <!-- Jquery Library File -->
    <script src="{{ asset('website/js/jquery-3.7.1.min.js')}}"></script>
    <!-- Bootstrap js file -->
    <script src="{{ asset('website/js/bootstrap.min.js')}}"></script>
    <!-- Validator js file -->
    <script src="{{ asset('website/js/validator.min.js')}}"></script>
    <!-- SlickNav js file -->
    <script src="{{ asset('website/js/jquery.slicknav.js')}}"></script>
    <!-- Swiper js file -->
    <script src="{{ asset('website/js/swiper-bundle.min.js')}}"></script>
    <!-- Counter js file -->
    <script src="{{ asset('website/js/jquery.waypoints.min.js')}}"></script>
    <script src="{{ asset('website/js/jquery.counterup.min.js')}}"></script>
    <!-- Isotop js file -->
    <script src="{{ asset('website/js/isotope.min.js')}}"></script>
    <!-- Magnific js file -->
    <script src="{{ asset('website/js/jquery.magnific-popup.min.js')}}"></script>
    <!-- SmoothScroll -->
    <script src="{{ asset('website/js/SmoothScroll.js')}}"></script>
    <!-- Parallax js -->
    <script src="{{ asset('website/js/parallaxie.js')}}"></script>
    <!-- MagicCursor js file -->
    <script src="{{ asset('website/js/gsap.min.js')}}"></script>
    <script src="{{ asset('website/js/magiccursor.js')}}"></script>
    <!-- Text Effect js file -->
    <script src="{{ asset('website/js/SplitText.js')}}"></script>
    <script src="{{ asset('website/js/ScrollTrigger.min.js')}}"></script>
    <!-- YTPlayer js File -->
    <script src="{{ asset('website/js/jquery.mb.YTPlayer.min.js')}}"></script>
    <!-- Wow js file -->
    <script src="{{ asset('website/js/wow.min.js')}}"></script>
    <!-- Main Custom js file -->
    <script src="{{ asset('website/js/function.js')}}"></script>
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    {{-- Global Toastr --}}
    <script>
        $(document).ready(function () {
            toastr.options = {
                "closeButton": true,
                "progressBar": true,
                "timeOut": "5000",
                "positionClass": "toast-top-right"
            };

            @if(Session::has('message'))
                toastr.success("{{ session('message') }}");
            @endif

            @if(Session::has('error1'))
                toastr.error("{{ session('error1') }}");
            @endif

            @if(Session::has('info'))
                toastr.info("{{ session('info') }}");
            @endif

            @if(Session::has('warning'))
                toastr.warning("{{ session('warning') }}");
            @endif

            @if ($errors->any())
                @foreach ($errors->all() as $error)
                    toastr.error("{{ $error }}");
                @endforeach
            @endif
        });
    </script>

    {{-- page-specific scripts --}}
    @stack('scripts')
</body>

</html>