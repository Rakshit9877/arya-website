@extends('admin.layouts.layout')
@section('content')

    <!-- BEGIN: Content -->
    <div class="app-content content">
        <div class="content-overlay"></div>
        <div class="header-navbar-shadow"></div>

        <div class="content-wrapper container-xxl p-0">
            <div class="content-header row">
                <div class="content-header-left col-md-12 col-12 mb-2">
                    <div class="row breadcrumbs-top align-items-center">
                        <div class="col-10">
                            <h2 class="mb-0">{{ $pageTitle ?? 'Testimonials' }}</h2>
                        </div>
                        <div class="col-2 text-end">
                            <a href="{{ route('admin.testimonials.create') }}" class="btn btn-primary">
                                + Add
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="content-body">
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-datatable table-responsive card-body">

                                <table class="table table-bordered data_table mb-0">
                                    <thead>
                                        <tr>
                                            <th>Sr.No</th>
                                            <th>Name</th>
                                            <th>Message</th>
                                            <th>Review By</th>
                                            <th>Image</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        @forelse($testimonials as $key => $testimonial)
                                            <tr>
                                                <td>{{ $key + 1 }}</td>

                                                <td>
                                                    {{ $testimonial->name ?? 'N/A' }}
                                                </td>

                                                <td>
                                                    {{ Str::limit($testimonial->message, 80) }}
                                                </td>

                                                <td>
                                                    {{ $testimonial->review_by ?? 'N/A' }}
                                                </td>

                                                <td>
                                                    <img src="{{ asset($testimonial->image) }}" alt="testimonial" width="120"
                                                        height="80"
                                                        onerror="this.src='{{ asset('assets/website/images/placeholder.png') }}'"
                                                        style="object-fit: cover; border-radius: 6px;">
                                                </td>

                                                <td>
                                                    <a href="{{url('admin/edit-testimonials/'.$testimonial->id)}}" class="btn btn-xs btn-info btn-info"><i class="ph-duotone ph-pencil-simple"></i></a>
                                                    <form method="POST" action="{{ route('admin.testimonials.delete') }}"
                                                        class="d-inline">
                                                        @csrf
                                                        <input type="hidden" name="id" value="{{ $testimonial->id }}">
                                                        <button type="submit" class="btn btn-sm btn-danger show_confirm">
                                                            <i class="ph-duotone ph-trash"></i>
                                                        </button>
                                                    </form>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="6" class="text-center">
                                                    No testimonials found
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>

                                </table>

                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
    <!-- END: Content -->

@endsection