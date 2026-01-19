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
                    <h1 class="text-anime-style-2" data-cursor="-opaque">{{ $serviceTitle }}</h1>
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

           @if($service && $service->count() > 0)
            @foreach($service as $data)
            <div class="col-lg-4 col-6">
                <div class="photo-gallery wow fadeInUp" data-wow-delay="1.6s" data-cursor-text="View">
                    <a href="{{ asset($data->image) }}">
                        <figure class="image-anime">
                            <img src="{{ asset($data->image) }}" alt="">
                        </figure>
                    </a>
                    <h3 class="text-center mt-3">{{ $data->title }}</h3>
                </div>
            </div>
            @endforeach
        @else
            <div class="col-12 text-center">
                <p>No images available for this service.</p>
            </div>
        @endif


        </div>
        <!-- gallery section end -->
    </div>
</div>
<!-- Photo Gallery Section End -->

@endsection