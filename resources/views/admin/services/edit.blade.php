@extends('admin.layouts.layout')
@section('content')
<!-- BEGIN: Content-->
<div class="app-content content">
    <div class="content-overlay"></div>
    <div class="header-navbar-shadow"></div>
    <div class="content-wrapper container-xxl p-0">
        <div class="content-body">

            <!-- Edit Service Form -->
            <section id="basic-vertical-layouts">
                <div class="row">
                    <div class="col-md-12 col-12">
                        <div class="card">
                            <div class="card-header">
                                <h4 class="card-title">Edit Service</h4>
                            </div>
                            <div class="card-body">
                                <form class="form form-vertical" method="post" 
                                      action="{{ url('admin/update-service') }}" 
                                      enctype="multipart/form-data">
                                    @csrf

                                    <!-- Hidden ID -->
                                    <input type="hidden" name="id" value="{{ $service->id }}">

                                    <div class="row">
                                        <!-- Service Type -->
                                        <div class="col-12 mb-1">
                                            <label class="form-label">Service</label>
                                            <select name="service_type" id="bookingType" class="form-control" required>
                                                <option value="">Select Service</option>
                                                @php
                                                $servicesList = [
                                                    1 => 'Property Acquisition',
                                                    2 => 'Property Investment',
                                                    3 => 'DIY & Technical Support',
                                                    4 => '3D Sketches & Renders',
                                                    5 => 'CAD Drawings',
                                                    6 => 'Building',
                                                    7 => 'Landscape',
                                                    8 => 'Carpentry',
                                                    9 => 'Electrical Services',
                                                    10 => 'Plumbing & Heating',
                                                    11 => 'Kitchen Fitting',
                                                    12 => 'Bathroom',
                                                ];
                                                @endphp

                                                @foreach($servicesList as $key => $value)
                                                    <option value="{{ $key }}" 
                                                        {{ $service->service_type == $key ? 'selected' : '' }}>
                                                        {{ $value }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error('service_type')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>

                                        <!-- Title -->
                                        <div class="col-12 mb-1">
                                            <label class="form-label">Title</label>
                                            <input type="text" name="title" class="form-control" 
                                                   value="{{ old('title', $service->title) }}" placeholder="Title" required />
                                            @error('title')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>

                                        <!-- Image -->
                                        <div class="col-12 mb-1">
                                            <label class="form-label">Image</label>
                                            @if($service->image)
                                                <div class="mb-1">
                                                    <img src="{{ asset($service->image) }}" 
                                                         alt="service image" width="100">
                                                </div>
                                            @endif
                                            @if($service->image)
                                            <input type="file" name="image" class="form-control" accept="image/*" />
                                            @else
                                            <input type="file" name="image" class="form-control" accept="image/*"  required />
                                            @endif
                                            <small>Leave blank to keep existing image</small>
                                            @error('image')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>

                                        <!-- Submit Button -->
                                        <div class="col-12">
                                            <button type="submit" class="btn btn-primary">Update</button>
                                        </div>

                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <!-- Edit Service Form End -->

        </div>
    </div>
</div>
<!-- END: Content-->
@endsection
