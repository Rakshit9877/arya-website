@extends('admin.layouts.layout')
@section('content')
    <!-- BEGIN: Content-->
    <div class="app-content content ">
        <div class="content-overlay"></div>
        <div class="header-navbar-shadow"></div>
        <div class="content-wrapper container-xxl p-0">
            <div class="content-body">

                <!-- Basic Vertical form layout section start -->
                <section id="basic-vertical-layouts">
                    <div class="row">
                        <div class="col-md-12 col-12">
                            <div class="card">
                                <div class="card-header">
                                    <h4 class="card-title">Add Service</h4>
                                </div>
                                <div class="card-body">
                                    <form class="form form-vertical" method="post" action="{{ url('admin/create-services') }}"
                                        autocomplete="off" enctype="multipart/form-data">
                                        @csrf
                                        <div class="row">
                                            <div class="col-12 mb-1">
                                                <label class="form-label">Service</label>
                                                <select name="service_type" id="bookingType" class="form-control" required>
                                                    <option value="">Select Service</option>
                                                    <option value="1">Property Acquisition</option>
                                                    <option value="2">Property Investment</option>
                                                    <option value="3">DIY & Technical Support</option>
                                                    <option value="4">3D Sketches & Renders</option>
                                                    <option value="5">CAD Drawings</option>
                                                    <option value="6">Building</option>
                                                    <option value="7">Landscape</option>
                                                    <option value="8">Carpentry</option>
                                                    <option value="9">Electrical Services</option>
                                                    <option value="10">Plumbing & Heating</option>
                                                    <option value="11">Kitchen Fitting</option>
                                                    <option value="12">Bathroom</option>
                                                </select>
                                            </div>
                                            
                                            <div class="col-12">
                                                <div class="mb-1">
                                                    <label class="form-label" for="first-name-vertical">Title</label>
                                                    <input type="text" id="" class="form-control" name="title"
                                                        placeholder="Title" />
                                                </div>
                                                @error('title')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                            <div class="col-12">
                                                <div class="mb-1">
                                                    <label class="form-label" for="first-name-vertical">Image</label>
                                                    <input class="form-control" type="file" name="image[]" multiple id="files" required
                                                        accept="image/*" required />
                                                </div>
                                                @error('image')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror

                                            </div>

                                            <div class="col-12">
                                                <button type="submit" class="btn btn-primary me-1">Submit</button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
                <!-- Basic Vertical form layout section end -->

            </div>
        </div>
    </div>
    <!-- END: Content-->
@endsection