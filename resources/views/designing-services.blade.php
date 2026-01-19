@extends('layouts.app')

@section('title', 'Designing Services')

@section('content')

    <!-- Page Header Start -->
    <div class="page-header cc parallaxie">
        <div class="container">
            <!-- Page Header Box Start -->
            <div class="page-header-box">
                <h1 class="text-anime-style-2" data-cursor="-opaque">Designing Services</h1>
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
                            <h3 class="wow fadeInUp">Designing Services</h3>
                            <h2 class="text-anime-style-2">Thoughtful Designs Built Around the <span>Way You Live &
                                    Work</span></h2>
                            <p class="wow fadeInUp" data-wow-delay="0.2s">Great design starts with understanding how a space
                                should feel and function. We take the time to listen, sketch, explore, and refine — creating
                                designs that blend practicality, creativity, and a clear sense of purpose. Whether it’s a
                                home renovation, a commercial layout, or a complete property reimagination, we focus on
                                delivering designs that look good, work well, and genuinely support everyday life.</p>
                        </div>
                        <!-- Section Title End -->

                        <!-- About Us Content Body Start -->
                        <div class="about-us-content-body">
                            <!-- About Content Info Start -->
                            <div class="about-us-content-info">
                                <!-- About Us Content List Start -->
                                <div class="about-us-content-list wow fadeInUp" data-wow-delay="0.4s">
                                    <ul>
                                        <li>Personalised Concepts Tailored to Your Space</li>
                                        <li>Practical, Build-Ready Designs You Can Trust</li>
                                        <li>Clear Communication from First Sketch to Final Plan</li>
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

    <!-- How We Work Start -->
    <div class="how-we-work">
        <div class="container">
            <div class="section-title">
                <h3 class="wow fadeInUp text-white">Our Expertise</h3>
                <h2 class="text-anime-style-2 text-white">Design Solutions for Every Type of Project</h2>
                <p class="wow fadeInUp text-white" data-wow-delay="0.2s">We provide a range of design services for
                    homeowners, businesses, landlords, and developers across the UK. From technical drawings to full 3D
                    visualisations, we help you plan with confidence and see the final result long before the build begins.
                </p>
            </div>
            <div class="how-work-company-slider-servies">
                <div class="swiper">
                    <div class="swiper-wrapper">
                        <!--Start Single Working Box-->
                        <div class="swiper-slide">
                            <div class="single-working-box">
                                <div class="img-holder">
                                    <div class="inner">
                                        <img src="{{ asset('website/images/gallery-9.jpg')}}" alt="Awesome Image">
                                        <div class="overlay-style-one"></div>
                                    </div>
                                </div>
                                <div class="text-holder">
                                    <div class="plus-icon-box"><span class="icon-plus"><i
                                                class="fa-solid fa-plus"></i></span></div>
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
                                            <h3>3D Design</h3>
                                            <p>Visualise your space with high-quality 3D concepts that bring layouts,
                                                colours, and finishes to life before construction begins.</p>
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
                                    <div class="plus-icon-box"><span class="icon-plus"><i
                                                class="fa-solid fa-plus"></i></span></div>
                                    <div class="outer-box">
                                        <div class="icon">
                                            <div class="inner">
                                                <div class="box">
                                                    <span class="icon-shop"><i class="fa-solid fa-house-laptop"></i></span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="text">
                                            <h3>Cad Drawings</h3>
                                            <p>Accurate, build-ready technical drawings that ensure smooth planning, clear
                                                measurements, and seamless execution on-site.</p>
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
                                    <div class="plus-icon-box"><span class="icon-plus"><i
                                                class="fa-solid fa-plus"></i></span></div>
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
                                            <h3>Sketches & 3D renders</h3>
                                            <p>Quick sketches and detailed renders that help you explore different layouts,
                                                styles, and ideas with clarity.</p>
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
    <!-- How We Work End -->


    <div class="our-testimonials py-5">
        <div class="container">
            <!-- Service Single Faq Start -->
            <div class="service-single-faq">
                <!-- Section Title Start -->
                <div class="section-title">
                    <h3 class="wow fadeInUp">asked question</h3>
                    <h2 class="text-anime-style-2" data-cursor="-opaque">Your Questions, Answered <span>Clearly</span></h2>
                    <p class="wow fadeInUp" data-wow-delay="0.2s">Designing a space can feel overwhelming, so we’ve answered
                        some of the most common questions our UK clients ask before starting a project.</p>
                </div>
                <!-- Section Title End -->

                <!-- FAQ Accordion Start -->
                <div class="faq-accordion" id="accordion">
                    <!-- FAQ Item Start -->
                    <div class="accordion-item wow fadeInUp">
                        <h2 class="accordion-header" id="heading1">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse"
                                data-bs-target="#collapse1" aria-expanded="true" aria-controls="collapse1">
                                <span>1.</span> How long does the design process usually take?
                            </button>
                        </h2>
                        <div id="collapse1" class="accordion-collapse collapse show" aria-labelledby="heading1"
                            data-bs-parent="#accordion">
                            <div class="accordion-body">
                                <p>Design timelines vary depending on the size and complexity of the project, but most
                                    designs are completed within 1–3 weeks. We’ll give you a clear schedule before starting.
                                </p>
                            </div>
                        </div>
                    </div>
                    <!-- FAQ Item End -->

                    <!-- FAQ Item Start -->
                    <div class="accordion-item wow fadeInUp" data-wow-delay="0.2s">
                        <h2 class="accordion-header" id="heading2">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#collapse2" aria-expanded="false" aria-controls="collapse2">
                                <span>2.</span> Can you design both homes and commercial spaces?
                            </button>
                        </h2>
                        <div id="collapse2" class="accordion-collapse collapse" aria-labelledby="heading2"
                            data-bs-parent="#accordion">
                            <div class="accordion-body">
                                <p>Yes — we design everything from family homes and apartments to offices, retail spaces,
                                    and investment properties. Each design is tailored to the needs of the space and the
                                    people using it.</p>
                            </div>
                        </div>
                    </div>
                    <!-- FAQ Item End -->

                    <!-- FAQ Item Start -->
                    <div class="accordion-item wow fadeInUp" data-wow-delay="0.4s">
                        <h2 class="accordion-header" id="heading3">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#collapse3" aria-expanded="false" aria-controls="collapse3">
                                <span>3.</span> Do I need technical drawings for small projects?
                            </button>
                        </h2>
                        <div id="collapse3" class="accordion-collapse collapse" aria-labelledby="heading3"
                            data-bs-parent="#accordion">
                            <div class="accordion-body">
                                <p>Not always. For minor changes, sketches or basic layouts may be enough. For larger
                                    projects or anything involving trades, CAD drawings are highly recommended to avoid
                                    mistakes later.</p>
                            </div>
                        </div>
                    </div>
                    <!-- FAQ Item End -->

                    <!-- FAQ Item Start -->
                    <div class="accordion-item wow fadeInUp" data-wow-delay="0.6s">
                        <h2 class="accordion-header" id="heading4">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#collapse4" aria-expanded="false" aria-controls="collapse4">
                                <span>4.</span> Can you work with my existing builder or contractor?
                            </button>
                        </h2>
                        <div id="collapse4" class="accordion-collapse collapse" aria-labelledby="heading4"
                            data-bs-parent="#accordion">
                            <div class="accordion-body">
                                <p>Absolutely. We’re happy to collaborate with your chosen trades to ensure your design is
                                    followed correctly and the final result matches the vision.</p>
                            </div>
                        </div>
                    </div>
                    <!-- FAQ Item End -->

                    <!-- FAQ Item Start -->
                    <div class="accordion-item wow fadeInUp" data-wow-delay="0.8s">
                        <h2 class="accordion-header" id="heading5">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#collapse5" aria-expanded="false" aria-controls="collapse5">
                                <span>5.</span> What if I’m not sure what style I want?
                            </button>
                        </h2>
                        <div id="collapse5" class="accordion-collapse collapse" aria-labelledby="heading5"
                            data-bs-parent="#accordion">
                            <div class="accordion-body">
                                <p>That’s completely fine — many clients aren’t. We’ll guide you through ideas, examples,
                                    and layouts until we find the look and feel that suits your taste and lifestyle.</p>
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
                            <h3 class="wow fadeInUp">Start Your Design</h3>
                            <h2 class="text-anime-style-2" data-cursor="-opaque">Let’s Bring Your <span>Vision to
                                    Life</span></h2>
                            <p class="wow fadeInUp" data-wow-delay="0.2s">Whether you’re refreshing a single room or
                                planning a full property redesign, we’re here to help you turn ideas into thoughtful,
                                practical designs that truly work for you.</p>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 col-lg-4 col-md-12 col-12">
                    <div class="box-a wow fadeInRight" data-wow-duration="5s" data-wow-delay="1s">
                        <figure class="image-anime"><img src="{{ asset('website/images/faqs-image.jpg')}}" class="img-fluid w-100"></figure>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection