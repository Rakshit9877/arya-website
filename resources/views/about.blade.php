@extends('layouts.app')

@section('title', 'About')

@section('content')

    <!-- Page Header Start -->
    <div class="page-header parallaxie">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <!-- Page Header Box Start -->
                    <div class="page-header-box">
                        <h1 class="text-anime-style-2" data-cursor="-opaque">About Us</h1>

                    </div>
                    <!-- Page Header Box End -->
                </div>
            </div>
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
                                <img src="{{ asset('website/images/about-img-3.jpg')}}" alt="">
                            </figure>
                        </div>
                        <!-- About Image 1 End -->

                        <!-- About Image 2 Start -->
                        <div class="about-img-2">
                            <figure class="image-anime reveal">
                                <img src="{{ asset('website/images/about-img-4.jpg')}}" alt="">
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
                            <h2 class="text-anime-style-2">We don’t just build homes. <span>We shape lifestyles.</span></h2>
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

                                </div>
                                <!-- About Us Content Button End -->
                            </div>
                            <!-- About Content Info End -->


                        </div>
                        <!-- About Us Content Body End -->
                    </div>
                    <!-- About Us Content End -->
                </div>
                <div class="col-lg-6 col-md-12 col-12">
                    <div class="section-title mt-4">
                        <h2 class="text-anime-style-2">Friendly Faces, <span>Skilled Hands</span></h2>
                        <p class="wow fadeInUp" data-wow-delay="0.2s">We’re a down-to-earth team who take pride in good work
                            and good communication. You’ll always know who’s doing what, when it’s happening, and why -
                            without any confusing jargon.</p>
                    </div>
                </div>
                <div class="col-lg-6 col-md-12 col-12">
                    <div class="section-title mt-4">
                        <h2 class="text-anime-style-2">Solutions That <span>Fit Real Life</span></h2>
                        <p class="wow fadeInUp" data-wow-delay="0.2s">We get that every home, business, and project is
                            different. That’s why we tailor our approach, making sure the end result works for your
                            day-to-day life, not just on paper.</p>
                    </div>
                </div>
                <div class="col-12">
                    <div class="section-title mt-4">
                        <h2 class="text-anime-style-2">Built to Last, <span>Done Properly</span></h2>
                        <p class="wow fadeInUp" data-wow-delay="0.2s">Quality matters to us. Whether it’s design, repairs,
                            or development, we focus on doing things the right way - safely, neatly, and built to stand
                            strong for years.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- About Us Section End -->

    <!-- Vision Mission Start -->
    <div class="how-we-work">
        <div class="container">
            <div class="row section-row align-items-center">
                <div class="col-lg-6">
                    <!-- Section Title Start -->
                    <div class="section-title dark-section">
                        <h3 class="wow fadeInUp">Our Purpose</h3>
                        <h2 class="text-anime-style-2" data-cursor="-opaque">Guided by Values That Make a Real Difference
                        </h2>
                    </div>
                    <!-- Section Title End -->
                </div>

                <div class="col-lg-6">
                    <!-- Section Title Content Start -->
                    <div class="section-title-content dark-section">
                        <p class="wow fadeInUp" data-wow-delay="0.2s">We believe great spaces come from clear intentions,
                            honest work, and a genuine commitment to the people we serve. Whether we’re designing,
                            developing, or supporting your project, our approach is built around trust, transparency, and
                            doing things properly.</p>
                    </div>
                    <!-- Section Title Content End -->
                </div>
            </div>

            <div class="row">
                <div class="col-lg-12">
                    <!-- Vision Mission Box Start -->
                    <div class="vision-mission-box">
                        <!-- Vision Mission Item Start -->
                        <div class="vision-mission-item wow fadeInUp">
                            <div class="icon-box">
                                <img src="{{ asset('website/images/icon-our-vision.svg')}}" alt="">
                            </div>
                            <div class="vision-mission-content">
                                <h3>Our Vision</h3>
                                <p>To create spaces people truly enjoy living and working in - places that feel welcoming,
                                    practical, and built with care. We aim to create spaces that feel considered,
                                    comfortable, and built for the future.</p>
                            </div>
                        </div>
                        <!-- Vision Mission Item End -->

                        <!-- Vision Mission Item Start -->
                        <div class="vision-mission-item wow fadeInUp" data-wow-delay="0.2s">
                            <div class="icon-box">
                                <img src="{{ asset('website/images/icon-our-mission.svg')}}" alt="">
                            </div>
                            <div class="vision-mission-content">
                                <h3>our mission</h3>
                                <p>Our mission is to support every client with clear advice, reliable service, and
                                    high-quality work. We aim to make each project smoother, easier, and delivered exactly
                                    as promised.</p>
                            </div>
                        </div>
                        <!-- Vision Mission Item End -->
                    </div>
                    <!-- Vision Mission Box End -->
                </div>
            </div>
        </div>
    </div>
    <!-- Vision Mission End -->

    <!-- Best Seeling Start -->
    <div class="our-services">
        <div class="container">
            <div class="row">
                <div class="col-lg-6">
                    <!-- Best Seeling Content Start -->
                    <div class="best-selling-content">
                        <!-- Best Seeling Content Image Start -->
                        <div class="best-selling-content-img">
                            <figure class="image-anime reveal">
                                <img src="{{ asset('website/images/best-selling-img-1.jpg')}}" alt="">
                            </figure>
                        </div>
                        <!-- Best Seeling Content Image End -->

                        <!-- Section Title Start -->
                        <div class="section-title">
                            <h3 class="wow fadeInUp">Our Standard</h3>
                            <h2 class="text-anime-style-2" data-cursor="-opaque">Raising the Bar for <span>Every
                                    Project</span></h2>
                            <p class="wow fadeInUp" data-wow-delay="0.2s">We bring a refined approach, organised workflows,
                                and a high level of craftsmanship that ensures every project is completed with excellence.
                            </p>
                        </div>
                        <!-- Section Title End -->
                    </div>
                    <!-- Best Seeling Content End -->
                </div>
                <div class="col-lg-6">
                    <!-- Best Seeling Image Start -->
                    <div class="best-selling-iamge">
                        <figure class="image-anime reveal">
                            <img src="{{ asset('website/images/best-selling-img-2.jpg')}}" alt="">
                        </figure>
                    </div>
                    <!-- Best Seeling Image End -->
                </div>
            </div>
        </div>
    </div>
    <!-- Best Seeling End -->


    <!-- Our Team Section Start -->
    <!--<div class="our-services">-->
    <!--   <div class="container">-->
    <!--       <div class="row section-row align-items-center">-->
    <!--           <div class="col-lg-5">-->
    <!-- Section Title Start -->
    <!--               <div class="section-title">-->
    <!--                   <h3 class="wow fadeInUp">Meet Our Team </h3>-->
    <!--                   <h2 class="text-anime-style-2" data-cursor="-opaque">Skilled Specialists  <span>Across Every Trade</span></h2>-->
    <!--               </div>-->
    <!-- Section Title End -->
    <!--           </div>-->

    <!--           <div class="col-lg-7">-->
    <!-- Section Title Content Start -->
    <!--               <div class="section-title-content">-->
    <!--                   <p class="wow fadeInUp" data-wow-delay="0.2s">We’re a group of designers, builders, advisors, and specialists who genuinely take pride in what we do.</p>-->
    <!--               </div>-->
    <!-- Section Title Content End -->
    <!--           </div>-->
    <!--       </div>-->

    <!--       <div class="row">-->
    <!--           <div class="col-lg-4 col-md-6">-->
    <!-- Team Member Item Start -->
    <!--<div class="team-member-item wow fadeInUp">-->
    <!-- Team Image Start -->
    <!--	<div class="team-image">-->
    <!--                       <a href="#" data-cursor-text="View">-->
    <!--                           <figure class="image-anime">-->
    <!--                               <img src="{{ asset('website/images/team-1.jpg')}}" alt="">-->
    <!--                           </figure>-->
    <!--                       </a>-->

    <!-- Team Readmore Button Start -->
    <!--                       <div class="team-readmore-btn">-->
    <!--                           <a href="#"><img src="{{ asset('website/images/arrow-white.svg')}}" alt=""></a>-->
    <!--                       </div>-->
    <!-- Team Readmore Button End -->
    <!--	</div>	-->
    <!-- Team Image End -->

    <!-- Team Body Start -->
    <!--                   <div class="team-body">-->
    <!-- Team Content Start -->
    <!--                       <div class="team-content">-->
    <!--                           <h3>harry R. blackston</h3>-->
    <!--                       </div>-->
    <!-- Team Content End -->

    <!--                   </div>-->
    <!-- Team Body End -->
    <!--</div>-->
    <!-- Team Member Item Start -->
    <!--           </div>-->

    <!--           <div class="col-lg-4 col-md-6">-->
    <!-- Team Member Item Start -->
    <!--<div class="team-member-item wow fadeInUp" data-wow-delay="0.2s">-->
    <!-- Team Image Start -->
    <!--	<div class="team-image">-->
    <!--                       <a href="#" data-cursor-text="View">-->
    <!--                           <figure class="image-anime">-->
    <!--                               <img src="{{ asset('website/images/team-2.jpg')}}" alt="">-->
    <!--                           </figure>-->
    <!--                       </a>-->

    <!-- Team Readmore Button Start -->
    <!--                       <div class="team-readmore-btn">-->
    <!--                           <a href="#"><img src="{{ asset('website/images/arrow-white.svg')}}" alt=""></a>-->
    <!--                       </div>-->
    <!-- Team Readmore Button End -->
    <!--	</div>	-->
    <!-- Team Image End -->

    <!-- Team Body Start -->
    <!--                   <div class="team-body">-->
    <!-- Team Content Start -->
    <!--                       <div class="team-content">-->
    <!--                           <h3>alexa brook</h3>-->
    <!--                       </div>-->
    <!-- Team Content End -->
    <!--                   </div>-->
    <!-- Team Body End -->
    <!--</div>-->
    <!-- Team Member Item Start -->
    <!--           </div>-->

    <!--           <div class="col-lg-4 col-md-6">-->
    <!-- Team Member Item Start -->
    <!--<div class="team-member-item wow fadeInUp" data-wow-delay="0.4s">-->
    <!-- Team Image Start -->
    <!--	<div class="team-image">-->
    <!--                       <a href="#" data-cursor-text="View">-->
    <!--                           <figure class="image-anime">-->
    <!--                               <img src="{{ asset('website/images/team-3.jpg')}}" alt="">-->
    <!--                           </figure>-->
    <!--                       </a>-->

    <!-- Team Readmore Button Start -->
    <!--                       <div class="team-readmore-btn">-->
    <!--                           <a href="#"><img src="{{ asset('website/images/arrow-white.svg')}}" alt=""></a>-->
    <!--                       </div>-->
    <!-- Team Readmore Button End -->
    <!--	</div>	-->
    <!-- Team Image End -->

    <!-- Team Body Start -->
    <!--                   <div class="team-body">-->
    <!-- Team Content Start -->
    <!--                       <div class="team-content">-->
    <!--                           <h3>suzen hilly</h3>-->
    <!--                       </div>-->
    <!-- Team Content End -->
    <!--                   </div>-->
    <!-- Team Body End -->
    <!--</div>-->
    <!-- Team Member Item Start -->
    <!--           </div>-->
    <!--       </div>-->
    <!--   </div>-->
    <!--</div>-->
    <!-- Our Team Section End -->

@endsection