@extends('layouts.app')

@section('title', 'Advisory & Support')

@section('content')

    <!-- Page Header Start -->
    <div class="page-header aa parallaxie">
        <div class="container">
            <!-- Page Header Box Start -->
            <div class="page-header-box">
                <h1 class="text-anime-style-2" data-cursor="-opaque">Architectural & Advisory</h1>
            </div>
            <!-- Page Header Box End -->
        </div>
    </div>
    <!-- Page Header End -->

    <!-- About Us Section Start -->
    <div class="about-us">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <!-- About Us Images Start -->
                    <div class="about-us-images">
                        <!-- About Image 1 Start -->
                        <div class="about-img-1">
                            <figure class="image-anime reveal">
                                <img src="{{ asset('website/images/oooooooo.jpg')}}" alt="">
                            </figure>
                        </div>
                        <!-- About Image 1 End -->

                        <!-- About Image 2 Start -->
                        <div class="about-img-2">
                            <figure class="image-anime reveal">
                                <img src="{{ asset('website/images/ppp.jpg')}}" alt="">
                            </figure>

                            <!-- Feedback Counter Start -->
                            <div class="experience-counter">
                                <h3><span class="counter">15</span>+</h3>
                                <p>Years of experience</p>
                            </div>
                            <!-- Feedback Counter End -->
                        </div>
                        <!-- About Image 2 End -->

                        <!-- Feedback Counter Start -->
                        <div class="feedback-counter">
                            <p><span class="counter">95</span>%</p>
                            <h3>positive feedback</h3>
                        </div>
                        <!-- Feedback Counter End -->
                    </div>
                    <!-- About Us Images End -->
                </div>

                <div class="col-lg-6">
                    <!-- About Us Content Start -->
                    <div class="about-us-content">
                        <!-- Section Title Start -->
                        <div class="section-title">
                            <h3 class="wow fadeInUp">Smart Planning</h3>
                            <h2 class="text-anime-style-2">Architectural Support & Practical Guidance for <span>Every Stage
                                    of Your Project</span></h2>
                            <p class="wow fadeInUp" data-wow-delay="0.2s">Good decisions start with clear information. Our
                                Architectural & Advisory Services combine practical property guidance with visual planning
                                support to help you make confident choices — whether you’re buying, investing, redesigning
                                or preparing to build. From detailed CAD drawings and 3D sketches to honest advice about the
                                potential of a property, we make the process simpler, clearer and far less stressful.</p>
                        </div>
                        <!-- Section Title End -->

                        <!-- About Us Content Body Start -->
                        <div class="about-us-content-body">
                            <!-- About Content Info Start -->
                            <div class="about-us-content-info">
                                <!-- About Us Content List Start -->
                                <div class="about-us-content-list wow fadeInUp" data-wow-delay="0.4s">
                                    <ul>
                                        <li>Friendly, No-Nonsense Guidance You Can Rely On</li>
                                        <li>Visual Planning Through CAD & 3D Concepts</li>
                                        <li>Fast, Clear Communication from Start to Finish</li>
                                    </ul>
                                </div>
                                <!-- About Us Content List End -->

                                <!-- About Us Content Button Start -->
                                <div class="about-us-content-btn wow fadeInUp" data-wow-delay="0.6s">

                                </div>
                                <!-- About Us Content Button End -->
                            </div>
                            <!-- About Content Info End -->


                        </div>
                        <!-- About Us Content Body End -->
                    </div>
                    <!-- About Us Content End -->
                </div>
            </div>
        </div>
    </div>
    <!-- About Us Section End -->

    <!-- Page Service Single Start -->
    <div class="how-we-work">
        <div class="container">
            <div class="section-title">
                <h3 class="wow fadeInUp text-white">Our Support</h3>
                <h2 class="text-anime-style-2 text-white">Expert Guidance Backed by Clear, Build-Ready Designs</h2>
                <p class="wow fadeInUp text-white" data-wow-delay="0.2s">Whether you’re purchasing a new property, planning
                    a renovation, or simply need clarity before you move ahead, our team provides practical insight and
                    accurate drawings to help you understand what’s possible. No jargon — just straightforward guidance and
                    visual planning you can actually use.</p>
            </div>
            <div class="how-work-company-slider-servies">
                <div class="swiper">
                    <div class="swiper-wrapper">
                        <!--Start Single Working Box-->
                        <div class="swiper-slide">
                            <div class="single-working-box">
                                <div class="img-holder">
                                    <div class="inner">
                                        <img src="{{ asset('website/images/gallery-88.jpg')}}" alt="Awesome Image">
                                        <div class="overlay-style-one"></div>
                                    </div>
                                </div>
                                <div class="text-holder">
                                    <div class="plus-icon-box">
                                        <a href="{{ route('serviceDetails', 'architectural-advisory-property-acquisition-works') }}"><span class="icon-plus"><i
                                                class="fa-solid fa-plus"></i></span></a>
                                    </div>
                                    <div class="outer-box">
                                        <div class="icon">
                                            <div class="inner">
                                                <div class="box">
                                                    <span class="icon-architecture-and-city1"> <i
                                                            class="fa-solid fa-house-laptop"></i></span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="text">
                                            <h3><a href="{{ url('property-acquisition') }}" class="text-dark">Property Acquisition </a></h3>
                                            <p>Honest guidance when choosing a home or investment, helping you assess
                                                condition, potential, and practicality.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!--End Single Working Box-->
                        <!--Start Single Working Box-->
                        <div class="swiper-slide">
                            <div class="single-working-box">
                                <div class="img-holder">
                                    <div class="inner">
                                        <img src="{{ asset('website/images/gallery-3.jpg')}}" alt="Awesome Image">
                                        <div class="overlay-style-one"></div>
                                    </div>
                                </div>
                                <div class="text-holder">
                                    <div class="plus-icon-box">
                                        <a href="{{ route('serviceDetails', 'architectural-advisory-property-investment-works') }}"><span class="icon-plus"><i
                                                class="fa-solid fa-plus"></i></span></a>
                                                </div>
                                    <div class="outer-box">
                                        <div class="icon">
                                            <div class="inner">
                                                <div class="box">
                                                    <span class="icon-shop"><i class="fa-solid fa-house-laptop"></i></span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="text">
                                            <h3>Property Investment </h3>
                                            <p>Clear, straightforward advice to help you make informed decisions and
                                                understand long-term value.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!--End Single Working Box-->
                        <!--Start Single Working Box-->
                        <div class="swiper-slide">
                            <div class="single-working-box">
                                <div class="img-holder">
                                    <div class="inner">
                                        <img src="{{ asset('website/images/gallery-5.jpg')}}" alt="Awesome Image">
                                        <div class="overlay-style-one"></div>
                                    </div>
                                </div>
                                <div class="text-holder">
                                    <div class="plus-icon-box">
                                        <a href="{{ route('serviceDetails', 'architectural-advisory-diy-technical-support-works') }}"><span class="icon-plus"><i
                                                class="fa-solid fa-plus"></i></span></a>
                                    </div>
                                    <div class="outer-box">
                                        <div class="icon">
                                            <div class="inner">
                                                <div class="box">
                                                    <span class="icon-company"><i
                                                            class="fa-solid fa-house-laptop"></i></span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="text">
                                            <h3>DIY & Technical Support</h3>
                                            <p>For those who love doing it themselves, we offer expert advice to keep your
                                                DIY projects safe, accurate, and stress-free.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="single-working-box">
                                <div class="img-holder">
                                    <div class="inner">
                                        <img src="{{ asset('website/images/gallery-66.jpg')}}" alt="Awesome Image">
                                        <div class="overlay-style-one"></div>
                                    </div>
                                </div>
                                <div class="text-holder">
                                    <div class="plus-icon-box">
                                        <a href="{{ route('serviceDetails', 'architectural-advisory-3d-sketches-renders-works') }}"><span class="icon-plus"><i
                                                class="fa-solid fa-plus"></i></span></a>
                                    </div>
                                    <div class="outer-box">
                                        <div class="icon">
                                            <div class="inner">
                                                <div class="box">
                                                    <span class="icon-company"><i
                                                            class="fa-solid fa-house-laptop"></i></span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="text">
                                            <h3>3D Sketches & Renders</h3>
                                            <p>Realistic concept visuals giving you a clear picture of layouts, finishes and
                                                flow long before work begins.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="single-working-box">
                                <div class="img-holder">
                                    <div class="inner">
                                        <img src="{{ asset('website/images/gallery-77.jpg')}}" alt="Awesome Image">
                                        <div class="overlay-style-one"></div>
                                    </div>
                                </div>
                                <div class="text-holder">
                                    <div class="plus-icon-box"><a href="{{ route('serviceDetails', 'architectural-advisory-cad-drawings-works') }}"><span class="icon-plus"><i
                                                class="fa-solid fa-plus"></i></span></a></div>
                                    <div class="outer-box">
                                        <div class="icon">
                                            <div class="inner">
                                                <div class="box">
                                                    <span class="icon-company"><i
                                                            class="fa-solid fa-house-laptop"></i></span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="text">
                                            <h3>CAD Drawings</h3>
                                            <p>Accurate, detailed and build-ready drawings trusted by contractors, useful
                                                for planning permission and project execution.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!--End Single Working Box-->

                    </div>
                    <div class="swiper-button-next"></div>
                    <div class="swiper-button-prev"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Page Service Single End -->

    <div class="our-testimonials py-5">
        <div class="container">
            <!-- Service Single Faq Start -->
            <div class="service-single-faq">
                <!-- Section Title Start -->
                <div class="section-title">
                    <h3 class="wow fadeInUp">Helpful Answers</h3>
                    <h2 class="text-anime-style-2" data-cursor="-opaque">Everything You Need to Know <span>Before Getting
                            Started</span></h2>
                    <p class="wow fadeInUp" data-wow-delay="0.2s">Here are a few common questions we receive from clients
                        across the UK when exploring architectural and advisory support.</p>
                </div>
                <!-- Section Title End -->

                <!-- FAQ Accordion Start -->
                <div class="faq-accordion" id="accordion">
                    <!-- FAQ Item Start -->
                    <div class="accordion-item wow fadeInUp">
                        <h2 class="accordion-header" id="heading1">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse"
                                data-bs-target="#collapse1" aria-expanded="true" aria-controls="collapse1">
                                <span>1.</span> Do I need both advisory and drawing services, or can I choose just one?
                            </button>
                        </h2>
                        <div id="collapse1" class="accordion-collapse collapse show" aria-labelledby="heading1"
                            data-bs-parent="#accordion">
                            <div class="accordion-body">
                                <p>You can choose exactly what you need. Some clients only want guidance, others only need
                                    drawings — many prefer a combination. We keep it flexible.</p>
                            </div>
                        </div>
                    </div>
                    <!-- FAQ Item End -->

                    <!-- FAQ Item Start -->
                    <div class="accordion-item wow fadeInUp" data-wow-delay="0.2s">
                        <h2 class="accordion-header" id="heading2">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#collapse2" aria-expanded="false" aria-controls="collapse2">
                                <span>2.</span> Are 3D sketches necessary for small projects?
                            </button>
                        </h2>
                        <div id="collapse2" class="accordion-collapse collapse" aria-labelledby="heading2"
                            data-bs-parent="#accordion">
                            <div class="accordion-body">
                                <p>Not always, but they’re extremely helpful if you’re unsure about layouts, finishes or
                                    space planning. They help you see the design before committing.</p>
                            </div>
                        </div>
                    </div>
                    <!-- FAQ Item End -->

                    <!-- FAQ Item Start -->
                    <div class="accordion-item wow fadeInUp" data-wow-delay="0.4s">
                        <h2 class="accordion-header" id="heading3">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#collapse3" aria-expanded="false" aria-controls="collapse3">
                                <span>3.</span> Can you help me evaluate a property before I buy it?
                            </button>
                        </h2>
                        <div id="collapse3" class="accordion-collapse collapse" aria-labelledby="heading3"
                            data-bs-parent="#accordion">
                            <div class="accordion-body">
                                <p>Yes — we offer acquisition support, helping you understand potential issues, layout
                                    possibilities, and long-term suitability.</p>
                            </div>
                        </div>
                    </div>
                    <!-- FAQ Item End -->

                    <!-- FAQ Item Start -->
                    <div class="accordion-item wow fadeInUp" data-wow-delay="0.6s">
                        <h2 class="accordion-header" id="heading4">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#collapse4" aria-expanded="false" aria-controls="collapse4">
                                <span>4.</span> Are CAD drawings required for builders or contractors?
                            </button>
                        </h2>
                        <div id="collapse4" class="accordion-collapse collapse" aria-labelledby="heading4"
                            data-bs-parent="#accordion">
                            <div class="accordion-body">
                                <p>Most professionals prefer or require CAD drawings because they’re precise and reduce
                                    errors on site. They help keep the project smooth.</p>
                            </div>
                        </div>
                    </div>
                    <!-- FAQ Item End -->

                    <!-- FAQ Item Start -->
                    <div class="accordion-item wow fadeInUp" data-wow-delay="0.8s">
                        <h2 class="accordion-header" id="heading5">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#collapse5" aria-expanded="false" aria-controls="collapse5">
                                <span>5.</span> Can you advise me if I prefer doing things myself?
                            </button>
                        </h2>
                        <div id="collapse5" class="accordion-collapse collapse" aria-labelledby="heading5"
                            data-bs-parent="#accordion">
                            <div class="accordion-body">
                                <p>Absolutely. Our DIY & tech support is ideal for homeowners who want guidance without
                                    handing over the full project.</p>
                            </div>
                        </div>
                    </div>
                    <!-- FAQ Item End -->
                </div>
                <!-- FAQ Accordion End -->
            </div>
            <!-- Service Single Faq End -->
        </div>
    </div>
    <!-- Service Single Content Start -->
    <div class="about-us p-0">
        <div class="container-fluid px-0">
            <div class="row align-items-center">
                <div class="col-xl-4 col-lg-4 col-md-12 col-12">
                    <div class="box-a wow fadeInLeft" data-wow-duration="5s" data-wow-delay="1s">
                        <figure class="image-anime"><img src="{{ asset('website/images/faqs-image.jpg')}}" class="img-fluid w-100"></figure>
                    </div>
                </div>
                <div class="col-xl-4 col-lg-4 col-md-12 col-12">
                    <div class="box-a p-5 text-center">
                        <div class="section-title">
                            <h3 class="wow fadeInUp">Plan With Confidence</h3>
                            <h2 class="text-anime-style-2" data-cursor="-opaque">Let’s Make Your <span>Next Step Clear &
                                    Simple</span></h2>
                            <p class="wow fadeInUp" data-wow-delay="0.2s">Whether you’re buying, improving, or planning a
                                future project, we’re here with practical advice and visual clarity to help you move forward
                                with confidence.</p>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 col-lg-4 col-md-12 col-12">
                    <div class="box-a wow fadeInRight" data-wow-duration="5s" data-wow-delay="1s">
                        <figure class="image-anime"><img src="{{ asset('website/images/faqs-image1.jpg')}}" class="img-fluid w-100"></figure>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection