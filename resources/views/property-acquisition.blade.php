@extends('layouts.app')

@section('title', 'Property Acquisition')

@section('content')

<!-- Page Header Start -->
    <div class="page-header dd parallaxie">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <!-- Page Header Box Start -->
                    <div class="page-header-box">
                        <h1 class="text-anime-style-2" data-cursor="-opaque">Property Acquisition</h1>
                    </div>
                    <!-- Page Header Box End -->
                </div>
            </div>
        </div>
    </div>
    <!-- Page Header End -->

     <!-- Photo Gallery Section Start -->
    <div class="page-gallery">
        <div class="container">
            <!-- gallery section start -->
            <div class="row gallery-items page-gallery-box">
               <div class="col-lg-4 col-6">
                    <!-- image gallery start -->
                    <div class="photo-gallery wow fadeInUp" data-wow-delay="1.6s" data-cursor-text="View">
                        <a href="{{ asset('website/images/gallery-13.JPG')}}">
                            <figure class="image-anime">
                                <img src="{{ asset('website/images/gallery-13.JPG')}}" alt="">
                            </figure>
                        </a>
                        <h3 class="text-center mt-3">Before</h3>
                    </div>
                    <!-- image gallery end -->
                </div>
                <div class="col-lg-4 col-6">
                    <!-- image gallery start -->
                    <div class="photo-gallery wow fadeInUp" data-wow-delay="1.6s" data-cursor-text="View">
                        <a href="{{ asset('website/images/gallery-14.JPG')}}">
                            <figure class="image-anime">
                                <img src="{{ asset('website/images/gallery-14.JPG')}}" alt="">
                            </figure>
                        </a>
                        <h3 class="text-center mt-3">During</h3>
                    </div>
                    <!-- image gallery end -->
                </div>
                <div class="col-lg-4 col-6">
                    <!-- image gallery start -->
                    <div class="photo-gallery wow fadeInUp" data-wow-delay="1.6s" data-cursor-text="View">
                        <a href="{{ asset('website/images/gallery-15.JPG')}}">
                            <figure class="image-anime">
                                <img src="{{ asset('website/images/gallery-15.JPG')}}" alt="">
                            </figure>
                        </a>
                        <h3 class="text-center mt-3">Completed</h3>
                    </div>
                    <!-- image gallery end -->
                </div>
                <div class="col-lg-4 col-6">
                    <!-- image gallery start -->
                    <div class="photo-gallery wow fadeInUp" data-wow-delay="1.6s" data-cursor-text="View">
                        <a href="{{ asset('website/images/gallery-13.JPG')}}">
                            <figure class="image-anime">
                                <img src="{{ asset('website/images/gallery-13.JPG')}}" alt="">
                            </figure>
                        </a>
                        <h3 class="text-center mt-3">Before</h3>
                    </div>
                    <!-- image gallery end -->
                </div>
                <div class="col-lg-4 col-6">
                    <!-- image gallery start -->
                    <div class="photo-gallery wow fadeInUp" data-wow-delay="1.6s" data-cursor-text="View">
                        <a href="{{ asset('website/images/gallery-14.JPG')}}">
                            <figure class="image-anime">
                                <img src="{{ asset('website/images/gallery-14.JPG')}}" alt="">
                            </figure>
                        </a>
                        <h3 class="text-center mt-3">During</h3>
                    </div>
                    <!-- image gallery end -->
                </div>
                <div class="col-lg-4 col-6">
                    <!-- image gallery start -->
                    <div class="photo-gallery wow fadeInUp" data-wow-delay="1.6s" data-cursor-text="View">
                        <a href="{{ asset('website/images/gallery-15.JPG')}}">
                            <figure class="image-anime">
                                <img src="{{ asset('website/images/gallery-15.JPG')}}" alt="">
                            </figure>
                        </a>
                        <h3 class="text-center mt-3">Completed</h3>
                    </div>
                    <!-- image gallery end -->
                </div>
            </div>
            <!-- gallery section end -->
        </div>
    </div>
    <!-- Photo Gallery Section End -->

@endsection




