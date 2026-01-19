@extends('admin.layouts.layout')
@section('content')

@php
    // Service Type Mapping
    $serviceTypes = [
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

<!-- BEGIN: Content-->
<div class="app-content content ">
    <div class="content-overlay"></div>
    <div class="header-navbar-shadow"></div>
    <div class="content-wrapper container-xxl p-0">
        <div class="content-header row">
            <div class="content-header-left col-md-12 col-12 mb-2">
                <div class="row breadcrumbs-top">
                    <div class="col-10">
                        <h2 class="float-start mb-0">Services</h2>
                    </div>
                    <div class="col-2 text-end">
                        <a href="{{ url('admin/create-services') }}" class="btn btn-primary"> + Add</a>
                    </div>
                </div>
            </div>
        </div>
        <div class="content-body">

            <!-- Responsive tables start -->
            <div class="row" id="table-responsive">
                <div class="col-12">
                    <div class="card">
                        <div class="card-datatable table-responsive card-body">
                            <table class="table mb-0 data_table">
                                <thead>
                                    <tr>
                                        <th scope="col" class="text-nowrap">Sr.No</th>
                                        <th scope="col" class="text-nowrap">Service Type</th>
                                        <th scope="col" class="text-nowrap">Title</th>
                                        <th scope="col" class="text-nowrap">Image</th>
                                        <th scope="col" class="text-nowrap">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if($services)
                                        @foreach($services as $key => $service)
                                            <tr>
                                                <td class="text-nowrap">{{ $key + 1 }}</td>

                                                {{-- Show Service Type Name --}}
                                                <td class="text-nowrap">
                                                    {{ $serviceTypes[$service->service_type] ?? 'N/A' }}
                                                </td>

                                                <td class="text-nowrap">{{ $service->title }}</td>

                                                <td class="text-nowrap">
                                                    <img 
                                                        src="{{ asset($service->image) }}"
                                                        alt="Service Image"
                                                        height="100" 
                                                        width="150"
                                                        style="cursor:pointer; background-color: var(--theme);"
                                                        onerror="this.src='{{ asset('assets/website/images/placeholder.png') }}'"
                                                        onclick="openImageModal('{{ asset($service->image) }}')"
                                                    />
                                                </td>

                                                <td>
                                                    <a href="{{url('admin/edit-service/'.$service->id)}}" class="btn btn-xs btn-info btn-info"><i class="ph-duotone ph-pencil-simple"></i></a>
                                                    <form method="post" action="{{ url('admin/delete-services') }}">
                                                        @csrf
                                                        <input name="_method" type="hidden" value="POST">
                                                        <input type="hidden" name="id" value="{{ $service->id }}">

                                                        <button type="submit"
                                                            class="btn btn-xs btn-danger btn-flat show_confirm"
                                                            data-toggle="tooltip" title='Delete'>
                                                            <i class="ph-duotone ph-trash"></i>
                                                        </button>
                                                    </form>
                                                </td>
                                            </tr>
                                        @endforeach
                                    @endif
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Responsive tables end -->

        </div>
    </div>
</div>
<!-- END: Content-->

<!-- Image Preview Modal -->
<div class="modal fade" id="imagePreviewModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Service Image</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body text-center">
                <img id="modalPreviewImage" src="" class="img-fluid rounded">
            </div>
        </div>
    </div>
</div>

<script>
    function openImageModal(imageUrl) {
        document.getElementById('modalPreviewImage').src = imageUrl;
        let modal = new bootstrap.Modal(document.getElementById('imagePreviewModal'));
        modal.show();
    }
</script>


@endsection
