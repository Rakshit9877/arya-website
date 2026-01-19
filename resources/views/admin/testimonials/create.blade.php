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
                                    <h4 class="card-title">Add Testimonials</h4>
                                </div>

                                <div class="card-body">
                                    <form class="form form-vertical" method="POST"
                                        action="{{ url('admin/testimonials-create') }}" enctype="multipart/form-data"
                                        autocomplete="off">

                                        @csrf

                                        <div class="row">

                                            <!-- Review By -->
                                            <div class="col-12 mb-1">
                                                <label class="form-label">Review By</label>
                                                <select name="review_by" class="form-control" required>
                                                    <option value="">Select Review Source</option>
                                                    <option value="Trustpilot">Trustpilot</option>
                                                    <option value="Google">Google</option>
                                                </select>
                                            </div>

                                            <!-- Name -->
                                            <div class="col-12 mb-1">
                                                <label class="form-label">Name</label>
                                                <input type="text" class="form-control" name="name" placeholder="Name"
                                                    value="{{ old('name') }}" required>
                                                @error('name')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>

                                            <!-- Message -->
                                            <div class="col-12 mb-1">
                                                <label class="form-label">Message</label>
                                                <textarea class="form-control" name="message" rows="4"
                                                    placeholder="Write testimonial message here..."
                                                    required>{{ old('message') }}</textarea>
                                                @error('message')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>

                                            <!-- Image -->
                                            <div class="col-12 mb-1">
                                                <label class="form-label">Image</label>
                                                <input type="file" class="form-control" name="image" accept="image/*"
                                                    required>
                                                @error('image')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>

                                            <!-- Submit -->
                                            <div class="col-12">
                                                <button type="submit" class="btn btn-primary me-1">
                                                    Submit
                                                </button>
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