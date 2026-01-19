@extends('layouts.app')

@section('title', 'Home')

@section('content')

    <!-- Hero Section Start -->
    <div class="hero hero-slider-layout">
        <div class="swiper">
            <div class="swiper-wrapper">
                <!-- Hero Slide Start -->
                <div class="swiper-slide">
                    <div class="hero-slide">
                        <!-- Slider Image Start -->
                        <div class="hero-slider-image">
                            <img src="{{ asset('website/images/hero-bg.jpg')}}" alt="">
                        </div>
                        <!-- Slider Image End -->
                        <div class="container">
                            <div class="row align-items-center">
                                <div class="col-lg-10">
                                    <!-- Hero Content Start -->
                                    <div class="hero-content">
                                        <!-- Section Title Start -->
                                        <div class="section-title">
                                            <h3 class="wow fadeInUp">Creative Planning</h3>
                                            <h1 class="text-anime-style-2">Designing Spaces That Feel Like Home</h1>
                                            <p class="wow fadeInUp" data-wow-delay="0.2s">Experience clear planning, honest
                                                guidance, and designs built around the way you live.</p>
                                        </div>
                                        <!-- Section Title End -->

                                        <!-- Hero Button Start -->
                                        <div class="hero-btn wow fadeInUp" data-wow-delay="0.4s">
                                            <!--<a href="#" class="btn-default">view projects</a>-->
                                            <a href="https://api.whatsapp.com/send?phone=447730336501"
                                                class="btn-default btn-highlighted" target="_blank">let's chat</a>
                                        </div>
                                        <!-- Hero Button End -->
                                    </div>
                                    <!-- Hero Content End -->
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Hero Slide End -->

                <!-- Hero Slide Start -->
                <div class="swiper-slide">
                    <div class="hero-slide">
                        <!-- Slider Image Start -->
                        <div class="hero-slider-image">
                            <img src="{{ asset('website/images/hero-bg-2.jpg')}}" alt="">
                        </div>
                        <!-- Slider Image End -->

                        <div class="container">
                            <div class="row align-items-center">
                                <div class="col-lg-10">
                                    <!-- Hero Content Start -->
                                    <div class="hero-content">
                                        <!-- Section Title Start -->
                                        <div class="section-title">
                                            <h3 class="wow fadeInUp">Trusted Solutions</h3>
                                            <h1 class="text-anime-style-2">Your Property. Our Expertise. Real Results.</h1>
                                            <p class="wow fadeInUp" data-wow-delay="0.2s">Whether it’s development,
                                                refurbishments, or day-to-day support, our specialists handle every detail
                                                with care.</p>
                                        </div>
                                        <!-- Section Title End -->

                                        <!-- Hero Button Start -->
                                        <div class="hero-btn wow fadeInUp" data-wow-delay="0.4s">
                                            <!--<a href="#" class="btn-default">view projects</a>-->
                                            <a href="https://api.whatsapp.com/send?phone=447730336501"
                                                class="btn-default btn-highlighted" target="_blank">let's chat</a>
                                        </div>
                                        <!-- Hero Button End -->
                                    </div>
                                    <!-- Hero Content End -->
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Hero Slide End -->
            </div>
            <div class="hero-pagination"></div>
        </div>
    </div>
    <!-- Hero Section End -->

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
                                <img src="{{ asset('website/images/about-img-1.jpg')}}" alt="">
                            </figure>
                        </div>
                        <!-- About Image 1 End -->

                        <!-- About Image 2 Start -->
                        <div class="about-img-2">
                            <figure class="image-anime reveal">
                                <img src="{{ asset('website/images/about-img-2.jpg')}}" alt="">
                            </figure>

                            <!-- Feedback Counter Start -->
                            <div class="experience-counter">
                                <h3><span class="counter">90</span>%</h3>
                                <p>On-Time Project Delivery</p>
                            </div>
                            <!-- Feedback Counter End -->
                        </div>
                        <!-- About Image 2 End -->

                        <!-- Feedback Counter Start -->
                        <div class="feedback-counter">
                            <p><span class="counter">95</span>%</p>
                            <h3>Quality Assurance Score</h3>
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
                            <h3 class="wow fadeInUp">about us</h3>
                            <h2 class="text-anime-style-2">Crafting homes. <span>Curating lifestyles.</span></h2>
                            <p class="wow fadeInUp" data-wow-delay="0.2s">We partner with homeowners, investors, and
                                businesses across the UK to deliver refined design, thoughtful development, and dependable
                                support. Every project — residential or commercial — is handled with a meticulous approach,
                                transparent communication, and a commitment to excellence. Whether you’re reimagining an
                                interior, upgrading a workspace, or planning a full-scale development, we bring experience,
                                professionalism, and a personal touch that sets your project apart.</p>
                        </div>
                        <!-- Section Title End -->

                        <!-- About Us Content Body Start -->
                        <div class="about-us-content-body">
                            <!-- About Content Info Start -->
                            <div class="about-us-content-info">
                                <!-- About Us Content List Start -->
                                <div class="about-us-content-list wow fadeInUp" data-wow-delay="0.4s">
                                    <ul>
                                        <li>Multi-Service Expertise Under One Roof</li>
                                        <li>End-to-End Support from Design to Delivery</li>
                                        <li>Transparent Processes with Zero Compromise</li>
                                    </ul>
                                </div>
                                <!-- About Us Content List End -->

                                <!-- About Us Content Button Start -->
                                <div class="about-us-content-btn wow fadeInUp" data-wow-delay="0.6s">
                                    <a href="{{ url('about') }}" class="btn-default">read more</a>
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

    <!-- How We Work Start -->
    <div class="how-we-work">
        <div class="container">
            <div class="section-title">
                <h3 class="wow fadeInUp text-white">Industries Served</h3>
                <h2 class="text-anime-style-2 text-white">Supporting Homes, Businesses & Everything In Between</h2>
                <p class="wow fadeInUp text-white" data-wow-delay="0.2s">We work across a wide range of industries
                    throughout the UK, helping people and organisations create better, smarter, and more comfortable spaces.
                    Whether it’s a cosy home project, a busy workplace upgrade, or a commercial property that needs a
                    complete rethink, we bring the same level of care, skill, and straightforward support to every job.</p>
            </div>
            <div class="row">
                <!--Start Single Working Box-->
                <div class="col-xl-4 col-lg-4 col-md-6 col-12">
                    <div class="single-working-box wow fadeInDown" data-wow-delay="0ms">
                        <div class="img-holder">
                            <div class="inner">
                                <img src="{{ asset('website/images/residential.jpg')}}" alt="Awesome Image">
                                <div class="overlay-style-one"></div>
                            </div>
                        </div>
                        <div class="text-holder">
                            <div class="plus-icon-box"><span class="icon-plus"><i class="fa-solid fa-plus"></i></span></div>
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
                                    <h3>Residential Spaces</h3>
                                    <p>From modern flats to family homes, we help homeowners transform their spaces with
                                        designs, repairs, and development solutions that make everyday living smoother and
                                        more enjoyable.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!--End Single Working Box-->
                <!--Start Single Working Box-->
                <div class="col-xl-4 col-lg-4 col-md-6 col-12">
                    <div class="single-working-box wow fadeInDown" data-wow-delay="400ms">
                        <div class="img-holder">
                            <div class="inner">
                                <img src="{{ asset('website/images/commercial.jpg')}}" alt="Awesome Image">
                                <div class="overlay-style-one"></div>
                            </div>
                        </div>
                        <div class="text-holder">
                            <div class="plus-icon-box"><span class="icon-plus"><i class="fa-solid fa-plus"></i></span></div>
                            <div class="outer-box">
                                <div class="icon">
                                    <div class="inner">
                                        <div class="box">
                                            <span class="icon-shop"><i class="fa-solid fa-hotel"></i></span>
                                        </div>
                                    </div>
                                </div>
                                <div class="text">
                                    <h3>Commercial Properties</h3>
                                    <p>We support offices, retail spaces, studios, and other commercial setups with reliable
                                        fit-outs, upgrades, and improvements that boost functionality and create a better
                                        experience for staff and customers.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!--End Single Working Box-->
                <!--Start Single Working Box-->
                <div class="col-xl-4 col-lg-4 col-md-6 col-12">
                    <div class="single-working-box wow fadeInDown" data-wow-delay="800ms">
                        <div class="img-holder">
                            <div class="inner">
                                <img src="{{ asset('website/images/industries.jpg')}}" alt="Awesome Image">
                                <div class="overlay-style-one"></div>
                            </div>
                        </div>
                        <div class="text-holder">
                            <div class="plus-icon-box"><span class="icon-plus"><i class="fa-solid fa-plus"></i></span></div>
                            <div class="outer-box">
                                <div class="icon">
                                    <div class="inner">
                                        <div class="box">
                                            <span class="icon-company"><i class="fa-solid fa-building"></i></span>
                                        </div>
                                    </div>
                                </div>
                                <div class="text">
                                    <h3>New Builds & Developments</h3>
                                    <p>From early-stage planning to detailed design and finishing work, we assist developers
                                        with services that keep projects moving smoothly, efficiently, and up to standard.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!--End Single Working Box-->
            </div>
            <div class="how-work-company-slider">
                <div class="swiper">
                    <div class="swiper-wrapper">
                        <!-- Company Support Logo Start -->
                        <div class="swiper-slide">
                            <div class="company-logo">
                                <h2 class="text-white m-0">Design </h2>
                            </div>
                        </div>
                        <!-- Company Support Logo End -->

                        <!-- Company Support Logo Start -->
                        <div class="swiper-slide">
                            <div class="company-logo">
                                <h2 class="text-white m-0">Plan </h2>
                            </div>
                        </div>
                        <!-- Company Support Logo End -->

                        <!-- Company Support Logo Start -->
                        <div class="swiper-slide">
                            <div class="company-logo">
                                <h2 class="text-white m-0">Develop </h2>
                            </div>
                        </div>
                        <!-- Company Support Logo End -->

                        <!-- Company Support Logo Start -->
                        <div class="swiper-slide">
                            <div class="company-logo">
                                <h2 class="text-white m-0">Advise </h2>
                            </div>
                        </div>
                        <!-- Company Support Logo End -->

                        <!-- Company Support Logo Start -->
                        <div class="swiper-slide">
                            <div class="company-logo">
                                <h2 class="text-white m-0">Construct </h2>
                            </div>
                        </div>
                        <!-- Company Support Logo End -->

                        <!-- Company Support Logo Start -->
                        <div class="swiper-slide">
                            <div class="company-logo">
                                <h2 class="text-white m-0">Support </h2>
                            </div>
                        </div>
                        <!-- Company Support Logo End -->
                        <!-- Company Support Logo Start -->
                        <div class="swiper-slide">
                            <div class="company-logo">
                                <h2 class="text-white m-0">Build </h2>
                            </div>
                        </div>
                        <!-- Company Support Logo End -->
                        <!-- Company Support Logo Start -->
                        <div class="swiper-slide">
                            <div class="company-logo">
                                <h2 class="text-white m-0">Engineer </h2>
                            </div>
                        </div>
                        <!-- Company Support Logo End -->
                        <!-- Company Support Logo Start -->
                        <div class="swiper-slide">
                            <div class="company-logo">
                                <h2 class="text-white m-0">Finish </h2>
                            </div>
                        </div>
                        <!-- Company Support Logo End -->
                        <!-- Company Support Logo Start -->
                        <div class="swiper-slide">
                            <div class="company-logo">
                                <h2 class="text-white m-0">Execute </h2>
                            </div>
                        </div>
                        <!-- Company Support Logo End -->
                    </div>
                </div>
            </div>
        </div>

    </div>
    <!-- How We Work End -->

    <!-- Our Services Section Start -->
    <div class="our-services">
        <div class="container">
            <div class="row section-row align-items-center">
                <div class="col-lg-6">
                    <!-- Section Title Start -->
                    <div class="section-title">
                        <h3 class="wow fadeInUp">our services</h3>
                        <h2 class="text-anime-style-2">Designed Around What You <span>Actually Need</span></h2>
                    </div>
                    <!-- Section Title End -->
                </div>

                <div class="col-lg-6">
                    <!-- Section Title Content Start -->
                    <div class="section-title-content">
                        <p class="wow fadeInUp" data-wow-delay="0.2s">From design and advisory work to development and
                            lifestyle upgrades, our services cover everything you need in one place.</p>
                    </div>
                    <!-- Section Title Content End -->
                </div>
            </div>

            <div class="row">
                <div class="col-lg-4 col-md-6">
                    <!-- Service Item Start -->
                    <div class="service-item wow fadeInUp">
                        <!-- Service Image Start -->
                        <div class="service-image">
                            <a href="{{ url('architectural-advisory') }}">
                                <figure class="image-anime">
                                    <img src="{{ asset('website/images/service-1.jpg')}}" alt="">
                                </figure>
                            </a>
                        </div>
                        <!-- Service Image End -->

                        <!-- Service Button Start -->
                        <div class="service-btn">
                            <a href="{{ url('architectural-advisory') }}"><img
                                    src="{{ asset('website/images/arrow-white.svg')}}" alt=""></a>
                        </div>
                        <!-- Service Button End -->

                        <!-- Service Content Start -->
                        <div class="service-content">
                            <h3><a href="{{ url('architectural-advisory') }}">Architectural & Advisory</a></h3>
                            <p>Whether you’re choosing a property, planning a layout, or need help understanding the
                                technical side, we’re here with straightforward advice and accurate designs — including 3D
                                visuals, CAD drawings, and hands-on support.</p>
                        </div>
                        <!-- Service Content End -->
                    </div>
                    <!-- Service Item End -->
                </div>

                <div class="col-lg-4 col-md-6">
                    <!-- Service Item Start -->
                    <div class="service-item wow fadeInUp" data-wow-delay="0.4s">
                        <!-- Service Image Start -->
                        <div class="service-image">
                            <a href="{{ url('property-development') }}">
                                <figure class="image-anime">
                                    <img src="{{ asset('website/images/service-3.jpg')}}" alt="">
                                </figure>
                            </a>
                        </div>
                        <!-- Service Image End -->

                        <!-- Service Button Start -->
                        <div class="service-btn">
                            <a href="{{ url('property-development') }}"><img
                                    src="{{ asset('website/images/arrow-white.svg')}}" alt=""></a>
                        </div>
                        <!-- Service Button End -->

                        <!-- Service Content Start -->
                        <div class="service-content">
                            <h3><a href="{{ url('property-development') }}">Property Development</a></h3>
                            <p>We take care of everything from brickwork and plumbing to bathrooms, kitchens and
                                landscaping. Whatever your space needs, our team delivers high-quality workmanship and a
                                smooth, well-managed experience from start to finish.</p>
                        </div>
                        <!-- Service Content End -->
                    </div>
                    <!-- Service Item End -->
                </div>

                <div class="col-lg-4 col-md-6">
                    <!-- Service Item Start -->
                    <div class="service-item wow fadeInUp" data-wow-delay="0.2s">
                        <!-- Service Image Start -->
                        <div class="service-image">
                            <a href="{{ url('lifestyle-services') }}">
                                <figure class="image-anime">
                                    <img src="{{ asset('website/images/ddddddd.png')}}" alt="">
                                </figure>
                            </a>
                        </div>
                        <!-- Service Image End -->

                        <!-- Service Button Start -->
                        <div class="service-btn">
                            <a href="{{ url('lifestyle-services') }}"><img
                                    src="{{ asset('website/images/arrow-white.svg')}}" alt=""></a>
                        </div>
                        <!-- Service Button End -->

                        <!-- Service Content Start -->
                        <div class="service-content">
                            <h3><a href="{{ url('lifestyle-services') }}">Lifestyle</a></h3>
                            <p>Adding character, comfort and a touch of artistry to your space. Whether it’s wall panelling,
                                bespoke artwork or custom décor pieces, we bring warmth, personality and artistry into your
                                space — creating interiors that feel uniquely yours.</p>
                        </div>
                        <!-- Service Content End -->
                    </div>
                    <!-- Service Item End -->
                </div>



                <!--<div class="col-lg-12">-->
                <!-- All Services Button Start -->
                <!--    <div class="all-services-btn wow fadeInUp" data-wow-delay="0.6s">-->
                <!--        <a href="#" class="btn-default">see all services</a>-->
                <!--   </div>-->
                <!-- All Services Button End -->
                <!--</div>-->
            </div>

        </div>
    </div>
    <!-- Our Services Section End -->



    <!-- Our Testimonial Start -->
    <div class="our-testimonials">
        <div class="container-fluid">
            <div class="row no-gutters align-items-center">
                <div class="col-lg-6">
                    <!-- Our Testimonial Image Start -->
                    <div class="our-testimonials-image">
                        <figure class="image-anime">
                            <img src="{{ asset('website/images/testimonial-img.jpg')}}" alt="">
                        </figure>
                    </div>
                    <!-- Our Testimonial Image End -->
                </div>

                <div class="col-lg-6">
                    <!-- Our Testimonial Content Start -->
                    <div class="our-testimonial-content">
                        <!-- Section Title Start -->
                        <div class="section-title">
                            <h3 class="wow fadeInUp">Client Voices</h3>
                            <h2 class="text-anime-style-2">Trusted by People & Businesses <span>Across the UK</span></h2>
                        </div>
                        <!-- Section Title End -->

                        <!-- Testimonial Slider Start -->
                        {{-- <div class="testimonial-slider p-0 m-0 border-0">
                            <div class="swiper">
                                <div class="swiper-wrapper" data-cursor-text="Drag">
                                    <!-- Testimonial Slide Start -->
                                    <div class="swiper-slide">
                                        <div class="testimonial-item">
                                            <div class="testimonial-rating">
                                                <i class="fa-solid fa-star"></i>
                                                <i class="fa-solid fa-star"></i>
                                                <i class="fa-solid fa-star"></i>
                                                <i class="fa-solid fa-star"></i>
                                                <i class="fa-solid fa-star"></i>
                                            </div>
                                            <div class="testimonial-body">
                                                <div class="testimonial-content">
                                                    <p>I was genuinely impressed with how smooth the entire process was. The
                                                        team listened, advised, and delivered exactly what I had in mind.
                                                    </p>
                                                </div>
                                            </div>
                                            <div class="testimonial-body">
                                                <div class="author-image">
                                                    <figure class="image-anime">
                                                        <img src="{{ asset('website/images/author-1.jpg')}}" alt="">
                                                    </figure>
                                                </div>
                                                <div class="author-content">
                                                    <h3>James Turner</h3>
                                                    <p>Home owner, London</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Testimonial Slide End -->

                                    <!-- Testimonial Slide Start -->
                                    <div class="swiper-slide">
                                        <div class="testimonial-item">
                                            <div class="testimonial-rating">
                                                <i class="fa-solid fa-star"></i>
                                                <i class="fa-solid fa-star"></i>
                                                <i class="fa-solid fa-star"></i>
                                                <i class="fa-solid fa-star"></i>
                                                <i class="fa-solid fa-star"></i>
                                            </div>
                                            <div class="testimonial-content">
                                                <p>Our office revamp turned out better than we expected. The designs were
                                                    spot on, and the development work was completed on time with zero
                                                    disruption.</p>
                                            </div>
                                            <div class="testimonial-body">
                                                <div class="author-image">
                                                    <figure class="image-anime">
                                                        <img src="{{ asset('website/images/author-2.jpg')}}" alt="">
                                                    </figure>
                                                </div>
                                                <div class="author-content">
                                                    <h3>Scott Mitchell</h3>
                                                    <p>Cardiff, Business Owner</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Testimonial Slide End -->
                                    <!-- Testimonial Slide Start -->
                                    <div class="swiper-slide">
                                        <div class="testimonial-item">
                                            <div class="testimonial-rating">
                                                <i class="fa-solid fa-star"></i>
                                                <i class="fa-solid fa-star"></i>
                                                <i class="fa-solid fa-star"></i>
                                                <i class="fa-solid fa-star"></i>
                                                <i class="fa-solid fa-star"></i>
                                            </div>
                                            <div class="testimonial-content">
                                                <p>These guys have been top-notch. Quick to respond, clear with
                                                    communication, and delivered quality work. Highly recommended.</p>
                                            </div>
                                            <div class="testimonial-body">
                                                <div class="author-image">
                                                    <figure class="image-anime">
                                                        <img src="{{ asset('website/images/author-3.jpg')}}" alt="">
                                                    </figure>
                                                </div>
                                                <div class="author-content">
                                                    <h3>Daniel McCarthy</h3>
                                                    <p>Birmingham, Invester</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Testimonial Slide End -->

                                </div>
                                <div class="hero-pagination"></div>
                            </div>


                        </div> --}}

                        <div class="testimonial-slider p-0 m-0 border-0">
                            <div class="swiper">
                                <div class="swiper-wrapper" data-cursor-text="Drag">

                                    @foreach($testimonials as $testimonial)
                                        <div class="swiper-slide">
                                            <div class="testimonial-item">

                                                <!-- 5 Star Rating -->
                                                <div class="testimonial-rating">
                                                    @for($i = 1; $i <= 5; $i++)
                                                        <i class="fa-solid fa-star"></i>
                                                    @endfor
                                                </div>

                                                <!-- Message -->
                                                <div class="testimonial-body">
                                                    <div class="testimonial-content">
                                                        <p>{{ $testimonial->message }}</p>
                                                    </div>
                                                </div>

                                                <!-- Author -->
                                                <div class="testimonial-body">
                                                    <div class="author-image">
                                                        <figure class="image-anime">
                                                            <img src="{{ asset($testimonial->image) }}"
                                                                alt="{{ $testimonial->name }}"
                                                                onerror="this.src='{{ asset('assets/website/images/placeholder.png') }}'">
                                                        </figure>
                                                    </div>

                                                    <div class="author-content">
                                                        <h3>{{ $testimonial->name }}</h3>
                                                        <p>{{ $testimonial->review_by }}</p>
                                                    </div>
                                                </div>

                                            </div>
                                        </div>
                                    @endforeach

                                </div>

                                <div class="hero-pagination"></div>
                            </div>
                        </div>

                        <!-- Testimonial Slider End -->

                        <!-- Testimonial Rating Counter Start -->
                        <!--<div class="testimonial-rating-counter">-->
                        <!--    <div class="rating-counter">-->
                        <!--        <h2><span class="counter">4.82</span></h2>-->
                        <!--    </div>-->
                        <!--    <div class="testimonial-rating-content">-->
                        <!--        <div class="testimonial-client-rating">-->
                        <!--            <i class="fa-solid fa-star"></i>-->
                        <!--            <i class="fa-solid fa-star"></i>-->
                        <!--            <i class="fa-solid fa-star"></i>-->
                        <!--            <i class="fa-solid fa-star"></i>-->
                        <!--            <i class="fa-solid fa-star"></i>-->
                        <!--        </div>-->
                        <!--        <p>2,488 reviews</p>-->
                        <!--    </div>-->
                        <!--</div>-->
                        <!-- Testimonial Rating Counter End -->
                    </div>
                    <!-- Our Testimonial Content End -->
                </div>
            </div>
        </div>
    </div>
    <!-- Our Testimonial End -->

    <!-- Our Blog Section Start -->
    <!-- <div class="our-blog">-->
    <!--    <div class="container">-->
    <!--        <div class="row section-row align-items-center">-->
    <!--            <div class="col-lg-6">-->
    <!-- Section Title Start -->
    <!--                <div class="section-title">-->
    <!--                    <h3 class="wow fadeInUp">Latest Insights</h3>-->
    <!--                    <h2 class="text-anime-style-2" ><span>Fresh Ideas to Help </span> You Plan Better</h2>-->
    <!--                </div>-->
    <!-- Section Title End -->
    <!--            </div>-->

    <!--            <div class="col-lg-6">-->
    <!-- Section Title Content Start -->
    <!--                <div class="section-title-content">-->
    <!--                    <p class="wow fadeInUp" data-wow-delay="0.2s">From design trends to smart property tips, our blog is packed with simple, helpful reads to guide you through any project - big or small.</p>-->
    <!--                </div>-->
    <!-- Section Title Content End -->
    <!--            </div>-->
    <!--        </div>-->

    <!--        <div class="row">-->
    <!--            <div class="col-lg-4 col-md-6">-->
    <!-- Post Item Start -->
    <!--                <div class="post-item wow fadeInUp">-->
    <!-- Post Featured Image Start-->
    <!--                    <div class="post-featured-image">-->
    <!--                        <figure>-->
    <!--                            <a href="#" class="image-anime" data-cursor-text="View">-->
    <!--                                <img src="{{ asset('website/images/post-1.jpg')}}" alt="">-->
    <!--                            </a>-->
    <!--                        </figure>-->
    <!--                    </div>-->
    <!-- Post Featured Image End -->

    <!-- Post Item Body Start -->
    <!--                    <div class="post-item-body">-->
    <!-- Post Item Content Start -->
    <!--                        <div class="post-item-content">-->
    <!--                            <h3><a href="#">How Does One Go About a Buying Furniture?</a></h3>-->
    <!--                        </div>-->
    <!-- Post Item Content End -->

    <!-- Blog Item Button Start -->
    <!--                        <div class="post-item-btn">-->
    <!--                            <a href="#" class="post-btn">read more</a>-->
    <!--                        </div>-->
    <!-- Blog Item Button End -->
    <!--                    </div>-->
    <!-- Post Item Body End -->
    <!--                </div>-->
    <!-- Post Item End -->
    <!--            </div>-->

    <!--            <div class="col-lg-4 col-md-6">-->
    <!-- Post Item Start -->
    <!--                <div class="post-item wow fadeInUp" data-wow-delay="0.2s">-->
    <!-- Post Featured Image Start-->
    <!--                    <div class="post-featured-image">-->
    <!--                        <figure>-->
    <!--                            <a href="#" class="image-anime" data-cursor-text="View">-->
    <!--                                <img src="{{ asset('website/images/post-2.jpg')}}" alt="">-->
    <!--                            </a>-->
    <!--                        </figure>-->
    <!--                    </div>-->
    <!-- Post Featured Image End -->

    <!-- Post Item Body Start -->
    <!--                    <div class="post-item-body">-->
    <!-- Post Item Content Start -->
    <!--                        <div class="post-item-content">-->
    <!--                            <h3><a href="#">Innovative Décor Ideas Shaping Homes Today</a></h3>-->
    <!--                        </div>-->
    <!-- Post Item Content End -->

    <!-- Blog Item Button Start -->
    <!--                        <div class="post-item-btn">-->
    <!--                            <a href="#" class="post-btn">read more</a>-->
    <!--                        </div>-->
    <!-- Blog Item Button End -->
    <!--                    </div>-->
    <!-- Post Item Body End -->
    <!--                </div>-->
    <!-- Post Item End -->
    <!--            </div>-->

    <!--            <div class="col-lg-4 col-md-6">-->
    <!-- Post Item Start -->
    <!--                <div class="post-item wow fadeInUp" data-wow-delay="0.4s">-->
    <!-- Post Featured Image Start-->
    <!--                    <div class="post-featured-image">-->
    <!--                        <figure>-->
    <!--                            <a href="#" class="image-anime" data-cursor-text="View">-->
    <!--                                <img src="{{ asset('website/images/post-3.jpg')}}" alt="">-->
    <!--                            </a>-->
    <!--                        </figure>-->
    <!--                    </div>-->
    <!-- Post Featured Image End -->

    <!-- Post Item Body Start -->
    <!--                    <div class="post-item-body">-->
    <!-- Post Item Content Start -->
    <!--                        <div class="post-item-content">-->
    <!--                            <h3><a href="#">Design Industry Updates You Should Know About</a></h3>-->
    <!--                        </div>-->
    <!-- Post Item Content End -->

    <!-- Blog Item Button Start -->
    <!--                        <div class="post-item-btn">-->
    <!--                            <a href="#" class="post-btn">read more</a>-->
    <!--                        </div>-->
    <!-- Blog Item Button End -->
    <!--                    </div>-->
    <!-- Post Item Body End -->
    <!--                </div>-->
    <!-- Post Item End -->
    <!--            </div>-->

    <!--            <div class="col-lg-12">-->
    <!-- Our Blog Footer Start -->
    <!--                <div class="our-blog-footer wow fadeInUp" data-wow-delay="0.6s">-->
    <!--                    <a href="#" class="btn-default">See All Blogs</a>-->
    <!--                </div>-->
    <!-- Our Blog Footer End -->
    <!--            </div>-->
    <!--        </div>-->
    <!--    </div>-->
    <!--</div>-->
    <!-- Our Blog Section End -->

@endsection