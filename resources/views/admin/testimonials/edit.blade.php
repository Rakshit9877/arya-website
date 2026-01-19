@extends('admin.layouts.layout')
@section('content')

<!-- BEGIN: Content-->
<div class="app-content content ">
    <div class="content-overlay"></div>
    <div class="header-navbar-shadow"></div>
    <div class="content-wrapper container-xxl p-0">
        <div class="content-body">

            <!-- Edit Testimonial Form -->
            <section id="basic-vertical-layouts">
                <div class="row">
                    <div class="col-md-12 col-12">
                        <div class="card">
                            <div class="card-header">
                                <h4 class="card-title">Edit Testimonial</h4>
                            </div>

                            <div class="card-body">
                                <form class="form form-vertical" method="POST"
                                      action="{{ url('admin/update-testimonials') }}" 
                                      enctype="multipart/form-data"
                                      autocomplete="off">

                                    @csrf
                                    
                                    <!-- Hidden ID -->
                                    <input type="hidden" name="id" value="{{ $testimonial->id }}">

                                    <div class="row">

                                        <!-- Review By -->
                                        <div class="col-12 mb-1">
                                            <label class="form-label">Review By</label>
                                            <select name="review_by" class="form-control" required>
                                                <option value="">Select Review Source</option>
                                                <option value="Trustpilot" {{ $testimonial->review_by == 'Trustpilot' ? 'selected' : '' }}>Trustpilot</option>
                                                <option value="Google" {{ $testimonial->review_by == 'Google' ? 'selected' : '' }}>Google</option>
                                            </select>
                                            @error('review_by')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>

                                        <!-- Name -->
                                        <div class="col-12 mb-1">
                                            <label class="form-label">Name</label>
                                            <input type="text" class="form-control" name="name" placeholder="Name"
                                                   value="{{ old('name', $testimonial->name) }}" required>
                                            @error('name')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>

                                        <!-- Message -->
                                        <div class="col-12 mb-1">
                                            <label class="form-label">Message</label>
                                            <textarea class="form-control" name="message" rows="4"
                                                      placeholder="Write testimonial message here..."
                                                      required>{{ old('message', $testimonial->message) }}</textarea>
                                            @error('message')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>

                                        <!-- Existing Image -->
                                        @if($testimonial->image)
                                            <div class="col-12 mb-1">
                                                <label class="form-label">Existing Image</label>
                                                <div class="mb-1">
                                                    <img src="{{ asset($testimonial->image) }}" width="100" alt="testimonial image">
                                                </div>
                                            </div>
                                        @endif

                                        <!-- Image Upload -->
                                        <div class="col-12 mb-1">
                                            <label class="form-label">Change Image</label>
                                            <input type="file" class="form-control" name="image" accept="image/*">
                                            <small>Leave blank to keep existing image</small>
                                            @error('image')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>

                                        <!-- Submit -->
                                        <div class="col-12">
                                            <button type="submit" class="btn btn-primary me-1">
                                                Update
                                            </button>
                                        </div>

                                    </div>
                                </form>
                            </div>

                        </div>
                    </div>
                </div>
            </section>
            <!-- Edit Testimonial Form End -->

        </div>
    </div>
</div>
<!-- END: Content-->

@endsection
