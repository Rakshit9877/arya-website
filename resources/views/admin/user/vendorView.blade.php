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
                                    <h4 class="card-title">Vendor Details</h4>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-6">
                                            <div class="mb-1">
                                                <label class="form-label" for="first-name-vertical">Business Name</label>
                                                <input type="text" readonly class="form-control"
                                                    value="{{ $user->business_name }}" />
                                            </div>
                                        </div>

                                        <div class="col-6">
                                            <div class="mb-1">
                                                <label class="form-label" for="first-name-vertical">Business Type</label>
                                                <input type="text" readonly class="form-control"
                                                    value="{{ $user->business_type }}" />
                                            </div>
                                        </div>

                                        <div class="col-6">
                                            <div class="mb-1">
                                                <label class="form-label" for="first-name-vertical">Owner Name</label>
                                                <input type="text" readonly class="form-control"
                                                    value="{{ $user->name }} {{ $user->last_name }}" />
                                            </div>
                                        </div>

                                        <div class="col-6">
                                            <div class="mb-1">
                                                <label class="form-label" for="first-name-vertical">Business Email</label>
                                                <input type="text" readonly class="form-control"
                                                    value="{{ $user->email }}" />
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="mb-1">
                                                <label class="form-label" for="first-name-vertical">Business Phone
                                                    Number</label>
                                                <input type="text" readonly class="form-control"
                                                    value="{{$user->phone_number}}" />
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="mb-1">
                                                <label class="form-label" for="first-name-vertical">Business Address</label>
                                                <input type="text" readonly class="form-control"
                                                    value="{{ $user->address_line_1 }}" />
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
                                                <label class="form-label" for="first-name-vertical">Business Image</label>
                                                @if ($user->image)
                                                    <img src="{{ asset($user->image) }}" alt="" width="80" height="80">
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="card">
                                <div class="card-header">
                                    <h4 class="card-title">Legal Documentation</h4>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-6">
                                            <div class="mb-1">
                                                <label class="form-label" for="first-name-vertical">GST Number</label>
                                                <input type="text" readonly class="form-control"
                                                    value="{{ $user->gst_number }}" />
                                            </div>
                                        </div>

                                        <div class="col-6">
                                            <div class="mb-1">
                                                <label class="form-label" for="first-name-vertical">Business PAN</label>
                                                <input type="text" readonly class="form-control"
                                                    value="{{ $user->business_license }}" />
                                            </div>
                                        </div>

                                        <div class="col-6">
                                            <div class="mb-1">
                                                <label class="form-label" for="first-name-vertical">Business License</label>
                                                <input type="text" readonly class="form-control"
                                                    value="{{ $user->fssai_number }}" />
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="card">
                                <div class="card-header">
                                    <h4 class="card-title">Business Banking</h4>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-6">
                                            <div class="mb-1">
                                                <label class="form-label" for="first-name-vertical">Business Bank
                                                    Account</label>
                                                <input type="text" readonly class="form-control"
                                                    value="{{ $user->bank_account }}" />
                                            </div>
                                        </div>

                                        <div class="col-6">
                                            <div class="mb-1">
                                                <label class="form-label" for="first-name-vertical">IFSC Code</label>
                                                <input type="text" readonly class="form-control"
                                                    value="{{ $user->ifsc }}" />
                                            </div>
                                        </div>

                                        <div class="col-6">
                                            <div class="mb-1">
                                                <label class="form-label" for="first-name-vertical">Upload Bank
                                                    Statement</label>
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