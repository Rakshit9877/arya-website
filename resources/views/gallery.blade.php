@extends('layouts.app')

@section('title', 'Our Gallery')

@section('content')
<style>
.nav-pills .nav-link {
    margin: 5px;
    border-radius: 30px;
    padding: 8px 20px;
    font-weight: 600;
}

.nav-pills .nav-link.active {
    background-color: #684040;
}

.nav-link
{
    color:#000;
}
.nav-link:hover {
    color: #674344;
}

</style>
<!-- Page Header Start -->
    <div class="page-header aa parallaxie">
        <div class="container">
            <!-- Page Header Box Start -->
            <div class="page-header-box">
                <h1 class="text-anime-style-2" data-cursor="-opaque">Our Gallery</h1>
            </div>
            <!-- Page Header Box End -->
        </div>
    </div>
    <!-- Page Header End -->

<div class="page-gallery py-5">
    <div class="container">

        <!-- Tabs -->
        <ul class="nav nav-pills justify-content-center mb-4" id="galleryTab" role="tablist">
            @foreach($gallery as $category => $images)
                <li class="nav-item" role="presentation">
                    <button class="nav-link @if($loop->first) active @endif"
                            id="tab-{{ $loop->index }}"
                            data-bs-toggle="pill"
                            data-bs-target="#content-{{ $loop->index }}"
                            type="button"
                            role="tab">
                        {{ $category }}
                    </button>
                </li>
            @endforeach
        </ul>

        <!-- Tab Content -->
        <div class="tab-content" id="galleryTabContent">
            @foreach($gallery as $category => $images)
                <div class="tab-pane fade @if($loop->first) show active @endif"
                     id="content-{{ $loop->index }}"
                     role="tabpanel">

                    <div class="row">
                        @foreach($images as $img)
                            <div class="col-lg-4 col-6 mb-4">
                                <div class="photo-gallery wow fadeInUp" data-cursor-text="View">
                                    <a href="{{ url($img['web_link']) }}">
                                        <figure class="image-anime">
                                            <img src="{{ asset('website/images/'.$img['image']) }}"
                                                 class="img-fluid rounded"
                                                 alt="{{ $img['title'] }}">
                                        </figure>
                                    </a>
                                    <h5 class="text-center mt-2">{{ $img['title'] }}</h5>
                                </div>
                            </div>
                        @endforeach
                    </div>

                </div>
            @endforeach
        </div>

    </div>
</div>

@endsection
