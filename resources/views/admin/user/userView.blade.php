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
                                    <h4 class="card-title">User Details</h4>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-6">
                                            <div class="mb-1">
                                                <label class="form-label" for="first-name-vertical">Name</label>
                                                <input type="text" readonly class="form-control"
                                                    value="{{ $user->name }} {{ $user->last_name }}" />
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="mb-1">
                                                <label class="form-label" for="first-name-vertical">Email</label>
                                                <input type="text" readonly class="form-control"
                                                    value="{{ $user->email }}" />
                                            </div>
                                        </div>
                                        {{-- <div class="col-6">
                                            <div class="mb-1">
                                                <label class="form-label" for="first-name-vertical">Country Code</label>
                                                <input type="text" readonly class="form-control"
                                                    value="{{$user->country_code}}" />
                                            </div>
                                        </div> --}}
                                        <div class="col-6">
                                            <div class="mb-1">
                                                <label class="form-label" for="first-name-vertical">Phone Number</label>
                                                <input type="text" readonly class="form-control"
                                                    value="{{$user->phone_number}}" />
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="mb-1">
                                                <label class="form-label" for="first-name-vertical">Address</label>
                                                <input type="text" readonly class="form-control"
                                                    value="{{ $user->address_line_1 }}" />
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="mb-1">
                                                <label class="form-label" for="first-name-vertical">Date Of Birth</label>
                                                <input type="text" readonly class="form-control" value="{{ $user->dob }}" />
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="mb-1">
                                                <label class="form-label" for="first-name-vertical">State</label>
                                                <input type="text" readonly class="form-control"
                                                    value="{{ $user->state }}" />
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="mb-1">
                                                <label class="form-label" for="first-name-vertical">City</label>
                                                <input type="text" readonly class="form-control"
                                                    value="{{ $user->city }}" />
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="mb-1">
                                                <label class="form-label" for="first-name-vertical">Zip Code</label>
                                                <input type="text" readonly class="form-control"
                                                    value="{{ $user->zip_code }}" />
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="mb-1">
                                                <label class="form-label" for="first-name-vertical">Image</label>
                                                @if ($user->image)
                                                    <img src="{{ asset($user->image) }}" alt="" width="80" height="80">
                                                @else
                                                    <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcReriDdeolSfL_BPwDCIU1k1HXgrSVnDlktXg&usqp=CAU"
                                                        alt="" width="80" height="80">
                                                @endif
                                            </div>
                                        </div>
                                        {{-- <div class="col-12">
                                            <div class="mb-1">
                                                <label class="form-label" for="first-name-vertical">About</label>
                                                <textarea name="" id="" disabled class="form-control" cols="30"
                                                    rows="3">{{ $user->about }}</textarea>
                                            </div>
                                        </div> --}}
                                    </div>
                                </div>
                            </div>

                            <div class="card">
                                <div class="card-header">
                                    <h4 class="card-title">Identity Verification</h4>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-6">
                                            <div class="mb-1">
                                                <label class="form-label" for="first-name-vertical">PAN Number</label>
                                                <input type="text" readonly class="form-control"
                                                    value="{{ $user->pan_number }}" />
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="mb-1">
                                                <label class="form-label" for="first-name-vertical">Aadhar Number</label>
                                                <input type="text" readonly class="form-control"
                                                    value="{{ $user->aadhar_number }}" />
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="mb-1">
                                                <label class="form-label" for="first-name-vertical">Pan Image</label>
                                                @if ($user->pan_file)
                                                    <img src="{{ asset($user->pan_file) }}" alt="" width="80" height="80">
                                                @endif
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="mb-1">
                                                <label class="form-label" for="first-name-vertical">Aadhar Image</label>
                                                @if ($user->aadhar_file)
                                                    <img src="{{ asset($user->aadhar_file) }}" alt="" width="80" height="80">
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="card">
                                <div class="card-header">
                                    <h4 class="card-title">Banking Information</h4>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-6">
                                            <div class="mb-1">
                                                <label class="form-label" for="first-name-vertical">Bank Account
                                                    Number</label>
                                                <input type="text" readonly class="form-control"
                                                    value="{{ $user->bank_account }}" />
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="mb-1">
                                                <label class="form-label" for="first-name-vertical">IFSC</label>
                                                <input type="text" readonly class="form-control"
                                                    value="{{ $user->ifsc }}" />
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="mb-1">
                                                <label class="form-label" for="first-name-vertical">Bank Statement</label>
                                                @if ($user->pan_file)
                                                    <img src="{{ asset($user->bank_statement) }}" alt="" width="80" height="80">
                                                @endif
                                            </div>
                                        </div>
                                    </div>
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
