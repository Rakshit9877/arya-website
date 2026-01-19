@extends('layouts.app')

@section('title', 'Property Development')

@section('content')

    <!-- Page Header Start -->
    <div class="page-header ff parallaxie">
        <div class="container">
            <!-- Page Header Box Start -->
            <div class="page-header-box">
                <h1 class="text-anime-style-2" data-cursor="-opaque">Property Development</h1>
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
                                <img src="{{ asset('website/images/imagesssss.jpg')}}" alt="">
                            </figure>
                        </div>
                        <!-- About Image 1 End -->

                        <!-- About Image 2 Start -->
                        <div class="about-img-2">
                            <figure class="image-anime reveal">
                                <img src="{{ asset('website/images/ddddddd.jpg')}}" alt="">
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
                            <h3 class="wow fadeInUp">Build Better</h3>
                            <h2 class="text-anime-style-2">Reliable Property Development Built with Craft, <span>Care &
                                    Clarity</span></h2>
                            <p class="wow fadeInUp" data-wow-delay="0.2s">From light upgrades to full-scale refurbishments,
                                our Property Development Services are designed to make every step smooth, safe, and
                                stress-free. Whether you’re improving your home, transforming a workspace, or managing an
                                investment property, we bring skilled tradespeople, organised planning, and high-quality
                                workmanship to every project. No shortcuts. No guesswork. Just honest, reliable work done
                                properly.</p>
                        </div>
                        <!-- Section Title End -->

                        <!-- About Us Content Body Start -->
                        <div class="about-us-content-body">
                            <!-- About Content Info Start -->
                            <div class="about-us-content-info">
                                <!-- About Us Content List Start -->
                                <div class="about-us-content-list wow fadeInUp" data-wow-delay="0.4s">
                                    <ul>
                                        <li>Skilled Specialists Across All Trades</li>
                                        <li>Quality Workmanship with Transparent Timelines</li>
                                        <li>Safe, Clean & Professional Execution on Every Project</li>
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

    <div class="how-we-work">
        <div class="container">
            <div class="section-title">
                <h3 class="wow fadeInUp text-white">Our Work</h3>
                <h2 class="text-anime-style-2 text-white">Complete Development Services for Homes, Gardens & Commercial
                    Spaces</h2>
                <p class="wow fadeInUp text-white" data-wow-delay="0.2s">We cover everything from foundations to fine
                    finishing — delivering trusted, high-standard work across carpentry, building, landscaping, electricals,
                    plumbing, kitchens and bathrooms. Each service is carried out by experienced professionals who
                    understand UK regulations, quality, and consistency.</p>
            </div>
            <div class="how-work-company-slider-servies ggg">
                <div class="swiper">
                    <div class="swiper-wrapper">
                        <!--Start Single Working Box-->
                        <div class="swiper-slide">
                            <div class="single-working-box">
                                <div class="img-holder">
                                    <div class="inner">
                                        <img src="{{ asset('website/images/gallery-334.jpg')}}" alt="Awesome Image">
                                        <div class="overlay-style-one"></div>
                                    </div>
                                </div>
                                <div class="text-holder">
                                    <div class="plus-icon-box"><a href="{{ route('serviceDetails', 'property-development-building-works') }}"><span class="icon-plus"><i
                                                class="fa-solid fa-plus"></i></span></a></div>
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
                                            <h3>Building Development</h3>
                                            <p>
                                                Ground Work & Footings
                                                Solid structural work handled safely and professionally, ensuring durable
                                                results that meet UK standards.
                                            </p>
                                            <ul>
												<li><i class="fa-solid fa-square-check"></i> Brick Work </li>
												<li><i class="fa-solid fa-square-check"></i> Silicon Rendering</li>
												<li><i class="fa-solid fa-square-check"></i> Block Work</li>
												<li><i class="fa-solid fa-square-check"></i> Plastering</li>
											</ul>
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
                                        <img src="{{ asset('website/images/gallery-3343.jpg')}}" alt="Awesome Image">
                                        <div class="overlay-style-one"></div>
                                    </div>
                                </div>
                                <div class="text-holder">
                                    <div class="plus-icon-box"><a href="{{ url('property-development-landscape-works') }}"><span class="icon-plus"><i
                                                class="fa-solid fa-plus"></i></span></a></div>
                                    <div class="outer-box">
                                        <div class="icon">
                                            <div class="inner">
                                                <div class="box">
                                                    <span class="icon-shop"><i class="fa-solid fa-house-laptop"></i></span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="text">
                                            <h3>Landscape</h3>
                                            <p>
                                                Garden Rooms Outdoor transformations that enhance function, comfort, and curb appeal —
                                                tailored to your property’s layout.
                                            </p>
                                            <ul>
												<li><i class="fa-solid fa-square-check"></i> Driveways</li>
												<li><i class="fa-solid fa-square-check"></i> Fencing</li>
												<li><i class="fa-solid fa-square-check"></i> Decking</li>
												<li><i class="fa-solid fa-square-check"></i> Pergola</li>
												<li><i class="fa-solid fa-square-check"></i> Patios</li>
												<li><i class="fa-solid fa-square-check"></i> Retaining Walls</li>
												<li><i class="fa-solid fa-square-check"></i> Raised Flower Beds</li>
											</ul>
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
                                        <img src="{{ asset('website/images/gallery-33434.jpg')}}" alt="Awesome Image">
                                        <div class="overlay-style-one"></div>
                                    </div>
                                </div>
                                <div class="text-holder">
                                    <div class="plus-icon-box"><a href="{{ url('property-development-carpentry-works') }}"><span class="icon-plus"><i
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
                                            <h3>Carpentry</h3>
                                            <p>
                                                Crafted installations that bring style and practicality to your space —
                                                designed, built and fitted with precision.
                                            </p>
                                            <ul>
												<li><i class="fa-solid fa-square-check"></i> Fitted Furniture</li>
												<li><i class="fa-solid fa-square-check"></i> Wardrobes</li>
												<li><i class="fa-solid fa-square-check"></i> Media Units</li>
												<li><i class="fa-solid fa-square-check"></i> Bespoke Home</li>
												<li><i class="fa-solid fa-square-check"></i> Bars</li>
												<li><i class="fa-solid fa-square-check"></i> Floorings</li>
											</ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="swiper-slide">
                            <div class="single-working-box">
                                <div class="img-holder">
                                    <div class="inner">
                                        <img src="{{ asset('website/images/gallery-3777.jpg')}}" alt="Awesome Image">
                                        <div class="overlay-style-one"></div>
                                    </div>
                                </div>
                                <div class="text-holder">
                                    <div class="plus-icon-box"><a href="{{ route('serviceDetails', 'property-development-electrical-services-works') }}"><span class="icon-plus"><i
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
                                            <h3>Electrical Services</h3>
                                            <p>
                                                Lights & LED System
                                                Safe and certified electrical work including rewiring, lighting, smart
                                                upgrades and detailed diagnostics.
                                            </p>
                                            <ul>
												<li><i class="fa-solid fa-square-check"></i> Electrical Installations</li>
												<li><i class="fa-solid fa-square-check"></i> Diagnostics & Reporting</li>
												<li><i class="fa-solid fa-square-check"></i> Smart Home</li>
												<li><i class="fa-solid fa-square-check"></i> EV Chargers</li>
											</ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="swiper-slide">
                            <div class="single-working-box">
                                <div class="img-holder">
                                    <div class="inner">
                                        <img src="{{ asset('website/images/gallery-332.jpg')}}" alt="Awesome Image">
                                        <div class="overlay-style-one"></div>
                                    </div>
                                </div>
                                <div class="text-holder">
                                    <div class="plus-icon-box"><a href="{{ route('serviceDetails', 'property-development-plumbing-heating-works') }}"><span class="icon-plus"><i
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
                                            <h3>Plumbing & Heating</h3>
                                            <p>
                                                Reliable heating and plumbing services carried out by qualified engineers
                                                for safety, efficiency, and performance.
                                            </p>
                                            <ul>
												<li><i class="fa-solid fa-square-check"></i> Boiler Installations</li>
												<li><i class="fa-solid fa-square-check"></i> Boiler Service & Diagnostic</li>
												<li><i class="fa-solid fa-square-check"></i> Heating System</li>
												<li><i class="fa-solid fa-square-check"></i> Installations</li>
												<li><i class="fa-solid fa-square-check"></i> Plumbing Pipe Work</li>
											</ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="swiper-slide">
                            <div class="single-working-box">
                                <div class="img-holder">
                                    <div class="inner">
                                        <img src="{{ asset('website/images/gallery-3646.jpg')}}" alt="Awesome Image">
                                        <div class="overlay-style-one"></div>
                                    </div>
                                </div>
                                <div class="text-holder">
                                    <div class="plus-icon-box"><a href="{{ route('serviceDetails', 'property-development-kitchen-fitting-works') }}"><span class="icon-plus"><i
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
                                            <h3>Kitchen Fitting</h3>
                                            <p>
                                                Stylish, functional kitchens fitted with care and attention to detail —
                                                built around the way you cook and live.
                                            </p>
                                             <ul>
												<li><i class="fa-solid fa-square-check"></i> Fitting</li>
												<li><i class="fa-solid fa-square-check"></i> Designing</li>
											</ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="single-working-box">
                                <div class="img-holder">
                                    <div class="inner">
                                        <img src="{{ asset('website/images/gallery-323242.jpg')}}" alt="Awesome Image">
                                        <div class="overlay-style-one"></div>
                                    </div>
                                </div>
                                <div class="text-holder">
                                    <div class="plus-icon-box"><a href="{{ route('serviceDetails', 'property-development-bathroom-works') }}"><span class="icon-plus"><i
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
                                            <h3>Bathroom</h3>
                                            <p>
                                                Complete bathroom upgrades from layout to installation — giving you a
                                                polished, modern, and long-lasting finish.
                                            </p>
                                            <ul>
												<li><i class="fa-solid fa-square-check"></i> Remodelling & Designing</li>
												<li><i class="fa-solid fa-square-check"></i> Bathroom Fitting</li>
												<li><i class="fa-solid fa-square-check"></i> Tiling</li>
											</ul>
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
                    <h3 class="wow fadeInUp">Build FAQs</h3>
                    <h2 class="text-anime-style-2" data-cursor="-opaque">Everything You Need to Know <span>Before You
                            Begin</span></h2>
                    <p class="wow fadeInUp" data-wow-delay="0.2s">Property projects can feel overwhelming, so here are some
                        common questions we receive from clients across the UK before starting development work.</p>
                </div>
                <!-- Section Title End -->

                <!-- FAQ Accordion Start -->
                <div class="faq-accordion" id="accordion">
                    <!-- FAQ Item Start -->
                    <div class="accordion-item wow fadeInUp">
                        <h2 class="accordion-header" id="heading1">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse"
                                data-bs-target="#collapse1" aria-expanded="true" aria-controls="collapse1">
                                <span>1.</span> How long does a property development project usually take?
                            </button>
                        </h2>
                        <div id="collapse1" class="accordion-collapse collapse show" aria-labelledby="heading1"
                            data-bs-parent="#accordion">
                            <div class="accordion-body">
                                <p>Timelines vary based on project size and complexity. Small refurbishments may take a few
                                    days, while larger developments can take several weeks. We always provide a clear
                                    schedule before starting.</p>
                            </div>
                        </div>
                    </div>
                    <!-- FAQ Item End -->

                    <!-- FAQ Item Start -->
                    <div class="accordion-item wow fadeInUp" data-wow-delay="0.2s">
                        <h2 class="accordion-header" id="heading2">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#collapse2" aria-expanded="false" aria-controls="collapse2">
                                <span>2.</span> Do you handle all the trades or do I need to hire others?
                            </button>
                        </h2>
                        <div id="collapse2" class="accordion-collapse collapse" aria-labelledby="heading2"
                            data-bs-parent="#accordion">
                            <div class="accordion-body">
                                <p>We manage everything in-house or through trusted, vetted specialists — meaning you don’t
                                    need to coordinate multiple contractors.</p>
                            </div>
                        </div>
                    </div>
                    <!-- FAQ Item End -->

                    <!-- FAQ Item Start -->
                    <div class="accordion-item wow fadeInUp" data-wow-delay="0.4s">
                        <h2 class="accordion-header" id="heading3">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#collapse3" aria-expanded="false" aria-controls="collapse3">
                                <span>3.</span> Can you help with design before development begins?
                            </button>
                        </h2>
                        <div id="collapse3" class="accordion-collapse collapse" aria-labelledby="heading3"
                            data-bs-parent="#accordion">
                            <div class="accordion-body">
                                <p>Yes, we can support with layout ideas, sketches, CAD drawings and 3D visuals to help you
                                    plan your space properly before work starts.</p>
                            </div>
                        </div>
                    </div>
                    <!-- FAQ Item End -->

                    <!-- FAQ Item Start -->
                    <div class="accordion-item wow fadeInUp" data-wow-delay="0.6s">
                        <h2 class="accordion-header" id="heading4">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#collapse4" aria-expanded="false" aria-controls="collapse4">
                                <span>4.</span> Do you work with commercial properties as well as homes?
                            </button>
                        </h2>
                        <div id="collapse4" class="accordion-collapse collapse" aria-labelledby="heading4"
                            data-bs-parent="#accordion">
                            <div class="accordion-body">
                                <p>Absolutely — we handle refurbishments, fit-outs and upgrades for offices, shops, studios
                                    and rented properties across the UK.</p>
                            </div>
                        </div>
                    </div>
                    <!-- FAQ Item End -->

                    <!-- FAQ Item Start -->
                    <div class="accordion-item wow fadeInUp" data-wow-delay="0.8s">
                        <h2 class="accordion-header" id="heading5">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#collapse5" aria-expanded="false" aria-controls="collapse5">
                                <span>5.</span> Will I need to be on-site during the work?
                            </button>
                        </h2>
                        <div id="collapse5" class="accordion-collapse collapse" aria-labelledby="heading5"
                            data-bs-parent="#accordion">
                            <div class="accordion-body">
                                <p>Not necessarily. Many clients prefer updates via phone or email. We’ll keep you informed
                                    throughout and ensure everything progresses smoothly.</p>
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
                        <figure class="image-anime"><img src="{{ asset('website/images/sfhsff.jpg')}}" class="img-fluid w-100"></figure>
                    </div>
                </div>
                <div class="col-xl-4 col-lg-4 col-md-12 col-12">
                    <div class="box-a p-5 text-center">
                        <div class="section-title">
                            <h3 class="wow fadeInUp">Build With Confidence</h3>
                            <h2 class="text-anime-style-2" data-cursor="-opaque">Let’s Bring Your <span>Project to
                                    Life</span></h2>
                            <p class="wow fadeInUp" data-wow-delay="0.2s">Whether you're refreshing a room, restoring a
                                property, or developing a new space, we’re here with reliable workmanship and a friendly,
                                professional approach every step of the way.</p>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 col-lg-4 col-md-12 col-12">
                    <div class="box-a wow fadeInRight" data-wow-duration="5s" data-wow-delay="1s">
                        <figure class="image-anime"><img src="{{ asset('website/images/faqs-image22.jpg')}}" class="img-fluid w-100"></figure>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection