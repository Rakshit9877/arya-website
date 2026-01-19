<!-- Footer Start -->
<footer class="main-footer">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <!-- Footer Header Start -->
                <div class="footer-header">
                    <div class="row align-items-center">
                        <div class="col-md-6">
                            <!-- Footer Logo Start -->
                            <div class="footer-logo">
                                <img src="{{ asset('website/images/foote-white-logo.png')}}" alt="">
                            </div>
                            <!-- Footer Logo End -->
                        </div>

                        <div class="col-md-6">
                            <!-- Footer Social Link Start -->
                            <!-- <div class="footer-social-links"> -->
                            <!-- <div class="footer-social-link-title"> -->
                            <!-- <h3>follow our socials</h3> -->
                            <!-- </div> -->
                            <!-- <ul> -->
                            <!-- <li><a href="#"><i class="fa-brands fa-facebook-f"></i></a></li> -->
                            <!-- <li><a href="#"><i class="fa-brands fa-dribbble"></i></a></li> -->
                            <!-- <li><a href="#"><i class="fa-brands fa-instagram"></i></a></li> -->
                            <!-- </ul> -->
                            <!-- </div> -->
                            <!-- Footer Social Link End -->
                        </div>
                    </div>
                </div>
                <!-- Footer Header End -->
            </div>

            <div class="col-lg-3 col-md-6">
                <!-- Footer Links Start -->
                <div class="footer-links">
                    <h3>information</h3>
                    <ul>
                        <li><a href="{{ url('about') }}">about Us</a></li>
                        <!--<li><a href="{{ url('gallery') }}">Our Gallery</a></li>-->
                        <li><a href="{{ url('privacy-policy') }}">Privacy Policy</a></li>
                        <li><a href="{{url('terms-conditions')}}">Terms & Conditions</a></li>
                    </ul>
                </div>
                <!-- Footer Links End -->
            </div>

            <div class="col-lg-3 col-md-6">
                <!-- Footer Links Start -->
                <div class="footer-links">
                    <h3>Our Services</h3>
                    <ul>
                        <li><a href="{{ url('architectural-advisory') }}">Architectural & Advisory</a></li>
                        <li><a href="{{ url('property-development') }}">Property Development</a></li>
                        <li><a href="{{ url('lifestyle-services') }}">Lifestyle Services </a></li>
                    </ul>
                </div>
                <!-- Footer Links End -->
            </div>

            <div class="col-lg-3 col-md-6">
                <!-- Footer Contact Box Start -->
                <div class="footer-contact-box footer-links">
                    <h3>contact us</h3>
                    <!-- Footer Contact Item Start -->
                    <div class="footer-contact-item">
                        <div class="icon-box">
                            <i class="fa-solid fa-mobile-screen-button"></i>
                        </div>
                        <div class="footer-contact-content">
                            <p><a href="https://api.whatsapp.com/send?phone=447730336501" class="text-white" target="_blank">+44 7730 336501</a></p>
                        </div>
                    </div>
                    <!-- Footer Contact Item End -->
                    
                    <div class="footer-contact-item">
                        <div class="icon-box">
                            <i class="fa-solid fa-phone"></i>
                        </div>
                        <div class="footer-contact-content">
                            <p><a href="tel:03301337888" class="text-white">0330 133 7888</a></p>
                        </div>
                    </div>

                    <!-- Footer Contact Item Start -->
                    <div class="footer-contact-item">
                        <div class="icon-box">
                            <i class="fa-solid fa-envelope"></i>
                        </div>
                        <div class="footer-contact-content">
                            <p><a href="mailto:info@arya.org.uk" class="text-white">info@arya.org.uk</a></p>
                        </div>
                    </div>
                    <!-- Footer Contact Item End -->
                    <div class="footer-contact-item">
                        <div class="icon-box">
                            <i class="fa-solid fa-location-dot"></i>
                        </div>
                        <div class="footer-contact-content">
                            <p>Mottingham, London, SE9</p>
                        </div>
                    </div>
                </div>
                <!-- Footer Contact Box End -->
            </div>

            <div class="col-lg-3 col-md-6">
                <!-- Footer Newsletter Form Start -->
                <div class="footer-latest-news footer-links">
                    <h3>Work With Us</h3>
                    <div class="footer-newsletter-form">
                        <p>Start your next project with a team you can trust from day one.</p>
                        <!--<form id="newslettersForm" action="{{ route('newsletter.submit') }}" method="POST">-->
                        <!--    @csrf-->
                        <!--    <div class="form-group">-->
                        <!--        <input type="email" name="email" class="form-control" id="mail"-->
                        <!--            placeholder="Enter your email" required>-->
                        <!--        <button type="submit"><i class="fa-solid fa-arrow-right-long"></i> </button>-->
                        <!--    </div>-->
                        <!--</form>-->
                    </div>
                </div>
                <!-- Footer Newsletter Form End -->
            </div>
        </div>

        <!-- Footer Copyright Section Start -->
        <div class="footer-copyright">
            <div class="row">
                <div class="col-md-12">
                    <!-- Footer Copyright Start -->
                    <div class="footer-copyright-text">
                        <p>Copyright © 2025 All Rights Reserved. <span style="font-size: 14px;"><br>Developed By <a href="https://thewebfutura.com" target="_blank" class="text-white"><strong>thewebfutura</strong></span></a></p>
                    </div>
                    <!-- Footer Copyright End -->
                </div>
            </div>
        </div>
        <div id="whatsapp" class="header-btn d-inline-flex" style="position: fixed; z-index: 2147483647;">
            <a href="https://api.whatsapp.com/send?phone=447730336501" class="" target="_blank">
                <img src="{{ asset('website/images/whatsapp.png')}}" alt=""></a>
        </div>
        <a id="scrollUp" href="#top" style="position: fixed; z-index: 2147483647;"><i class="fa-solid fa-angle-up"></i></a>
        <!-- Footer Copyright Section End -->
    </div>
</footer>
<!-- Footer End -->