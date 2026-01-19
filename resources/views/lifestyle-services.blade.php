@extends('layouts.app')

@section('title', 'Lifestyle Services')

@section('content')

    <!-- Page Header Start -->
    <div class="page-header ee parallaxie">
        <div class="container">
            <!-- Page Header Box Start -->
            <div class="page-header-box">
                <h1 class="text-anime-style-2" data-cursor="-opaque">Lifestyle Services</h1>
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
                                <img src="{{ asset('website/images/kyliefitts.jpg')}}" alt="">
                            </figure>
                        </div>
                        <!-- About Image 1 End -->

                        <!-- About Image 2 Start -->
                        <div class="about-img-2">
                            <figure class="image-anime reveal">
                                <img src="{{ asset('website/images/Luxury-interior-design.jpg')}}" alt="">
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
                            <h3 class="wow fadeInUp">Artful Living</h3>
                            <h2 class="text-anime-style-2">Bespoke Art & Décor <span>That Transform Your Space</span></h2>
                            <p class="wow fadeInUp" data-wow-delay="0.2s">Our Lifestyle Services celebrate the beauty of art
                                in everyday living. Working with talented artists who specialise in custom sketches,
                                paintings, murals, and 3D wall illustrations, we bring personality, soul, and creative
                                elegance into your home or workspace. Every piece is crafted exclusively for you — designed
                                to reflect your taste, your story, and the way you want your space to feel.</p>
                        </div>
                        <!-- Section Title End -->

                        <!-- About Us Content Body Start -->
                        <div class="about-us-content-body">
                            <!-- About Content Info Start -->
                            <div class="about-us-content-info">
                                <!-- About Us Content List Start -->
                                <div class="about-us-content-list wow fadeInUp" data-wow-delay="0.4s">
                                    <ul>
                                        <li>One-of-a-Kind Artwork Tailored to Your Space</li>
                                        <li>Handcrafted by Skilled Artists with Unique Styles</li>
                                        <li>From Sketches to 3D Walls — Creativity Without Limits</li>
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
                <h3 class="wow fadeInUp text-white">Creative Touches</h3>
                <h2 class="text-anime-style-2 text-white">Art That Speaks, Designs That Inspire</h2>
                <p class="wow fadeInUp text-white" data-wow-delay="0.2s">From delicate pencil sketches to bold murals and 3D
                    wall structures, our artists create bespoke pieces that bring depth and character to any interior.
                    Whether you want a statement wall, a meaningful illustration, or a curated collection of artworks, we
                    work closely with you to design something truly unforgettable.</p>
            </div>
            <div class="how-work-company-slider-servies">
                <div class="swiper">
                    <div class="swiper-wrapper">
                        <!--Start Single Working Box-->
                        <div class="swiper-slide">
                            <div class="single-working-box">
                                <div class="img-holder">
                                    <div class="inner">
                                        <img src="{{ asset('website/images/333.jpeg')}}" alt="Awesome Image">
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
                                            <h3>Interior Décor</h3>
                                            <p>Styling, accents and décor elements that instantly uplift your space and
                                                reflect your personal aesthetic.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="single-working-box">
                                <div class="img-holder">
                                    <div class="inner">
                                        <img src="{{ asset('website/images/444.jpeg')}}" alt="Awesome Image">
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
                                            <h3>Bespoke Wall Art & Sketch Services</h3>
                                            <p>Custom artwork and sketches created exclusively for your space — from subtle
                                                line art to expressive pieces.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="single-working-box">
                                <div class="img-holder">
                                    <div class="inner">
                                        <img src="{{ asset('website/images/555.jpeg')}}" alt="Awesome Image">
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
                                            <h3>Speciality Custom Paints & Print</h3>
                                            <p>Unique paint finishes and custom prints designed to make your walls stand out
                                                with personality and flair.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="single-working-box">
                                <div class="img-holder">
                                    <div class="inner">
                                        <img src="{{ asset('website/images/666.jpeg')}}" alt="Awesome Image">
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
                                            <h3>Bespoke Home Bars</h3>
                                            <p>Handcrafted home bars built to your style, space and lifestyle — perfect for
                                                entertaining or personal enjoyment.</p>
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
                    <h3 class="wow fadeInUp">Lifestyle FAQs</h3>
                    <h2 class="text-anime-style-2" data-cursor="-opaque">All Your Questions About Bespoke Art,
                        <span>Answered</span></h2>
                    <p class="wow fadeInUp" data-wow-delay="0.2s">Here are a few questions we often receive from clients
                        across the UK when exploring customised interior and artistic upgrades.</p>
                </div>
                <!-- Section Title End -->

                <!-- FAQ Accordion Start -->
                <div class="faq-accordion" id="accordion">
                    <!-- FAQ Item Start -->
                    <div class="accordion-item wow fadeInUp">
                        <h2 class="accordion-header" id="heading1">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse"
                                data-bs-target="#collapse1" aria-expanded="true" aria-controls="collapse1">
                                <span>1.</span> Can I customise the design style of my wall art or décor?
                            </button>
                        </h2>
                        <div id="collapse1" class="accordion-collapse collapse show" aria-labelledby="heading1"
                            data-bs-parent="#accordion">
                            <div class="accordion-body">
                                <p>Yes — every piece is created to match your taste, colour palette and space requirements.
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
                                <span>2.</span> Do you offer on-site installations?
                            </button>
                        </h2>
                        <div id="collapse2" class="accordion-collapse collapse" aria-labelledby="heading2"
                            data-bs-parent="#accordion">
                            <div class="accordion-body">
                                <p>Absolutely. Whether it’s panelling, artwork or a home bar, our team handles the
                                    installation from start to finish.</p>
                            </div>
                        </div>
                    </div>
                    <!-- FAQ Item End -->

                    <!-- FAQ Item Start -->
                    <div class="accordion-item wow fadeInUp" data-wow-delay="0.4s">
                        <h2 class="accordion-header" id="heading3">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#collapse3" aria-expanded="false" aria-controls="collapse3">
                                <span>3.</span> Can you help me choose what type of décor or art fits my space?
                            </button>
                        </h2>
                        <div id="collapse3" class="accordion-collapse collapse" aria-labelledby="heading3"
                            data-bs-parent="#accordion">
                            <div class="accordion-body">
                                <p>Yes — we offer friendly guidance and creative suggestions based on your interiors and
                                    lifestyle.</p>
                            </div>
                        </div>
                    </div>
                    <!-- FAQ Item End -->

                    <!-- FAQ Item Start -->
                    <div class="accordion-item wow fadeInUp" data-wow-delay="0.6s">
                        <h2 class="accordion-header" id="heading4">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#collapse4" aria-expanded="false" aria-controls="collapse4">
                                <span>4.</span> Are bespoke home bars suitable for small spaces?
                            </button>
                        </h2>
                        <div id="collapse4" class="accordion-collapse collapse" aria-labelledby="heading4"
                            data-bs-parent="#accordion">
                            <div class="accordion-body">
                                <p>Definitely. Each bar is designed around your available space, ensuring it fits
                                    beautifully and functions well.</p>
                            </div>
                        </div>
                    </div>
                    <!-- FAQ Item End -->

                    <!-- FAQ Item Start -->
                    <div class="accordion-item wow fadeInUp" data-wow-delay="0.8s">
                        <h2 class="accordion-header" id="heading5">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#collapse5" aria-expanded="false" aria-controls="collapse5">
                                <span>5.</span> How long do custom décor or art pieces take to complete?
                            </button>
                        </h2>
                        <div id="collapse5" class="accordion-collapse collapse" aria-labelledby="heading5"
                            data-bs-parent="#accordion">
                            <div class="accordion-body">
                                <p>Timelines vary by project size and complexity, but we always provide a clear schedule
                                    before starting.</p>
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
                        <figure class="image-anime"><img src="{{ asset('website/images/faqs-image33.jpg')}}" class="img-fluid w-100"></figure>
                    </div>
                </div>
                <div class="col-xl-4 col-lg-4 col-md-12 col-12">
                    <div class="box-a p-5 text-center">
                        <div class="section-title">
                            <h3 class="wow fadeInUp">Style Your Space</h3>
                            <h2 class="text-anime-style-2" data-cursor="-opaque">Bring Your Walls to Life with <span>Bespoke
                                    Creativity</span></h2>
                            <p class="wow fadeInUp" data-wow-delay="0.2s">Whether you want a striking statement wall or a
                                collection of personalised artworks, our artists are here to create something truly
                                meaningful — crafted by hand, designed just for you.</p>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 col-lg-4 col-md-12 col-12">
                    <div class="box-a wow fadeInRight" data-wow-duration="5s" data-wow-delay="1s">
                        <figure class="image-anime"><img src="{{ asset('website/images/faqs-image553.jpg')}}" class="img-fluid w-100"></figure>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection