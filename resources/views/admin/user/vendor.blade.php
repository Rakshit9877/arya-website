@extends('admin.layouts.layout')
@section('content')

    <!-- BEGIN: Content-->
    <div class="app-content content ">
        <div class="content-overlay"></div>
        <div class="header-navbar-shadow"></div>
        <div class="content-wrapper container-xxl p-0">
            <div class="content-header row">
                <div class="content-header-left col-md-9 col-12 mb-2">
                    <div class="row breadcrumbs-top">
                        <div class="col-12">
                            <h2 class="float-start mb-0">Vendor</h2>
                        </div>
                    </div>
                </div>
            </div>
            <div class="content-body">

                <!-- Responsive tables start -->
                <div class="row" id="">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-datatable table-responsive card-body">
                                <table class="table mb-0 data_table">
                                    <thead>
                                        <tr>
                                            <th scope="col" class="text-nowrap">Sr.No</th>
                                            <th scope="col" class="text-nowrap">Name</th>
                                            <th scope="col" class="text-nowrap">Email</th>
                                            {{-- <th scope="col" class="text-nowrap">Phone No.</th> --}}
                                            <!-- <th scope="col" class="text-nowrap">Gender</th> -->
                                            <th scope="col" class="text-nowrap">Image</th>
                                            <th scope="col" class="text-nowrap">Status</th>
                                            <!-- <th scope="col" class="text-nowrap">Location</th> -->
                                            <th scope="col" class="text-nowrap">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @if ($users)
                                            @foreach ($users as $key => $user)
                                                <tr>
                                                    <td class="text-nowrap">{{ $key + 1 }}</td>
                                                    <td class="text-nowrap">{{ $user->name }}</td>
                                                    <td class="text-nowrap">{{ $user->email }}</td>
                                                    {{-- <td class="text-nowrap">{{ $user->country_code }}
                                                        {{ $user->phone_number }}</td> --}}
                                                    <!-- <td class="text-nowrap">Male</td> -->
                                                    <td class="text-nowrap">
                                                        @if ($user->image)
                                                            <img src="{{ asset($user->image) }}" alt=""
                                                                width="80" height="80">
                                                        @else
                                                            <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcReriDdeolSfL_BPwDCIU1k1HXgrSVnDlktXg&usqp=CAU"
                                                                alt="" width="80" height="80">
                                                        @endif
                                                    </td>
                                                    <td class="text-nowrap">
                                                        @if ($user->status == 1)
                                                            <a href="{{ url('admin/vendor/status/update/0/' . $user->id) }}"
                                                                class="btn btn-primary">Active</a>
                                                        @else
                                                            <a href="{{ url('admin/vendor/status/update/1/' . $user->id) }}"
                                                                class="btn btn-danger">InActive</a>
                                                        @endif
                                                    </td>
                                                    <td class="text-nowrap">
                                                        <a href="{{ url('admin/vendor/view/' . $user->id) }}"
                                                            class="btn btn-info"><i class="ph-duotone ph-eye"></i></a>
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


@endsection
