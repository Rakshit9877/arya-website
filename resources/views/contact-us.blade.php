@extends('layouts.app')

@section('title', 'Contact Us')

@section('content')
    <style>
        /* Remove arrows in Chrome, Edge, Safari */
        input[type=number]::-webkit-inner-spin-button,
        input[type=number]::-webkit-outer-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }

        /* Remove arrows in Firefox */
        input[type=number] {
            -moz-appearance: textfield;
        }
    </style>

    <!-- Page Header Start -->
    <div class="page-header bb parallaxie">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <!-- Page Header Box Start -->
                    <div class="page-header-box">
                        <h1 class="text-anime-style-2" data-cursor="-opaque">Contact Us</h1>
                    </div>
                    <!-- Page Header Box End -->
                </div>
            </div>
        </div>
    </div>
    <!-- Page Header End -->

    <!-- Page Contact Us Start -->
    <div class="page-contact-us">
        <div class="container">
            <div class="row">
                <div class="col-lg-6">
                    <!-- Contact Us Image Start -->
                    <div class="contact-us-image">
                        <figure class="image-anime reveal">
                            <img src="{{ asset('website/images/contact-us-image.jpg')}}" alt="">
                        </figure>
                    </div>
                    <!-- Contact Us Image End -->
                </div>

                <div class="col-lg-6">
                    <!-- Contact Us Form Start -->
                    <div class="contact-us-form">
                        <!-- Section Title Start -->
                        <div class="section-title">
                            <h3 class="wow fadeInUp">Say Hello</h3>
                            <h2 class="text-anime-style-2" data-cursor="-opaque">We’re Here When <span>You Need Us</span>
                            </h2>
                            <p class="wow fadeInUp" data-wow-delay="0.2s">Got a question, an idea, or a project you’d like
                                to chat about? Pop your details in the form and we’ll get back to you soon.</p>
                        </div>
                        <!-- Section Title End -->

                        <!-- Contact Form Start -->
                        <div class="contact-form">
                            <!-- Contact Form Start -->
                            <form id="contactForm" action="{{ url('contact-us') }}" method="POST" class="wow fadeInUp">
                                @csrf

                                <div class="row">
                                    <div class="form-group col-md-6 mb-4">
                                        <input type="text" name="name"
                                            class="form-control @error('name') is-invalid @enderror"
                                            value="{{ old('name') }}" placeholder="Name*" required>
                                        @error('name')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>

                                    <div class="form-group col-md-6 mb-4">
                                        <input type="email" name="email"
                                            class="form-control @error('email') is-invalid @enderror"
                                            value="{{ old('email') }}" placeholder="Email Address*" required>
                                        @error('email')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>

                                    <div class="form-group col-md-12 mb-4">
                                        <input type="number" name="phone"
                                            class="form-control @error('phone') is-invalid @enderror"
                                            value="{{ old('phone') }}"
                                            placeholder="Your Phone" required>
                                        @error('phone')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>

                                    <div class="form-group col-md-12 mb-5">
                                        <textarea name="message" class="form-control @error('message') is-invalid @enderror"
                                            rows="4" placeholder="Your Message">{{ old('message') }}</textarea>
                                        @error('message')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>

                                    {{-- reCAPTCHA --}}
                                    <div class="g-recaptcha" data-sitekey="{{ env('RECAPTCHA_SITE_KEY') }}"></div>
                                    @error('g-recaptcha-response')
                                        <small class="text-danger">Please verify that you are not a robot.</small>
                                    @enderror

                                    @if ($errors->has('captcha_error'))
                                        <small class="text-danger">{{ $errors->first('captcha_error') }}</small>
                                    @endif

                                    <div class="col-md-12 mt-3">
                                        <button type="submit" class="btn-default">Submit</button>
                                    </div>
                                </div>
                            </form>

                            <!-- Contact Form End -->
                        </div>
                        <!-- Contact Form End -->
                    </div>
                    <!-- Contact Us Form End -->
                </div>
            </div>
        </div>
    </div>
    <!-- Page Contact Us End -->

    <!-- Google Map Section Start -->
    <div class="google-map">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <!-- Section Title Start -->
                    <div class="section-title">
                        <h3 class="wow fadeInUp">Drop By</h3>
                        <h2 class="text-anime-style-2" data-cursor="-opaque">Let’s Get the Conversation Rolling</h2>
                        <p class="wow fadeInUp" data-wow-delay="0.2s">Whether you’re planning something big or just fancy a
                            quick chat about your ideas, we’re all ears. Reach out however you prefer - call, email, or a
                            simple message - and we’ll get back to you in no time.</p>
                    </div>
                    <!-- Section Title End -->
                </div>

                <div class="col-lg-12">
                    <!-- Google Map IFrame Start -->
                    <div class="google-map-iframe">
                        <iframe
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2487.138727762297!2d0.04052432696624578!3d51.43724611582551!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x47d8a9814e0d8517%3A0x7e61c0bb5cb746e2!2sMottingham%2C%20London%2C%20UK!5e0!3m2!1sen!2sin!4v1764938702931!5m2!1sen!2sin"
                            width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
                    <!-- Google Map IFrame End -->
                </div>
            </div>

            <div class="row">
                <div class="col-lg-12">
                    <!-- Contact Info Box Start -->
                    <div class="contact-info-box">
                        <!-- Conatct Info Item Start -->
                        <div class="contact-info-item wow fadeInUp">
                            <!-- Icon Box Start -->
                            <div class="icon-box">
                                
                                <i class="fa-solid fa-mobile-screen-button"></i>
                            </div>
                            <!-- Icon Box End -->

                            <!-- Contact Info Content Start -->
                            <div class="contact-info-content">
                                <h3>Mobile number</h3>
                                <p><a href="tel:+447730336501" class="text-dark" target="_blank">+44 7730 336501</a></p>
                            </div>
                            <!-- Contact Info Content End -->
                        </div>
                        <!-- Conatct Info Item End -->
                         <div class="contact-info-item wow fadeInUp" data-wow-delay="0.4s">
                            <div class="icon-box">
                                <i class="fa-solid fa-phone"></i>
                            </div>
                            <div class="contact-info-content">
                                <h3>landline</h3>
                                <p><a href="tel:03301337888" class="text-dark">0330 133 7888</a></p>
                            </div>

                        </div>

                        <!-- Conatct Info Item Start -->
                        <div class="contact-info-item wow fadeInUp" data-wow-delay="0.2s">
                            <!-- Icon Box Start -->
                            <div class="icon-box">
                                <i class="fa-regular fa-envelope"></i>
                            </div>
                            <!-- Icon Box End -->

                            <!-- Contact Info Content Start -->
                            <div class="contact-info-content">
                                <h3>e-mail</h3>
                                <p><a href="mailto:info@arya.org.uk" class="text-dark">info@arya.org.uk</a></p>
                            </div>
                            <!-- Contact Info Content End -->
                        </div>
                        <!-- Conatct Info Item End -->

                        <!-- Conatct Info Item Start -->
                        <div class="contact-info-item wow fadeInUp" data-wow-delay="0.4s">
                            <div class="icon-box">
                               <i class="fa-brands fa-whatsapp"></i>
                            </div>
                            <div class="contact-info-content">
                                <h3>let's chat</h3>
                                <p><a href="https://api.whatsapp.com/send?phone=447730336501" class="text-dark" target="_blank">+44 7730 336501</a></p>
                            </div>

                        </div>
                        <!-- Conatct Info Item End -->
                       
                    </div>
                    <!-- Contact Info Box End -->
                </div>
            </div>
        </div>
    </div>
    <!-- Google Map Section End -->

@endsection