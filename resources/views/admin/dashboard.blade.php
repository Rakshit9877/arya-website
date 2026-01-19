@extends('admin.layouts.layout')
@section('content')

    <!-- BEGIN: Content-->
    <div class="app-content content ">
        <div class="content-overlay"></div>
        <div class="header-navbar-shadow"></div>
        <div class="content-wrapper container-xxl p-0">
            <div class="content-header row">
            </div>
            <div class="content-body">
                <!-- Dashboard Analytics Start -->
                <section id="dashboard-analytics">
                    <div class="row" id="">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                    <h4 class="card-title">Latest Enquiry</h4>
                                </div>
                                <div class="card-datatable table-responsive card-body">
                                    <table class="table mb-0">
                                        <thead>
                                            <tr>
                                                <th scope="col" class="text-nowrap">Name</th>
                                                <th scope="col" class="text-nowrap">Email</th>
                                                <th scope="col" class="text-nowrap">Phone No.</th>
                                                <th scope="col" class="text-nowrap">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @if ($users)
                                                @foreach ($users as $user)
                                                    <tr>
                                                        <td class="text-nowrap">{{ $user->name }} {{ $user->last_name }}</td>
                                                        <td class="text-nowrap">{{ $user->email }}</td>
                                                        <td class="text-nowrap">{{ $user->phone }}</td>
                                                        <td class="text-nowrap">
                                                            <button class="btn btn-sm btn-primary viewUserBtn"
                                                                data-name="{{ $user->name }} {{ $user->last_name }}"
                                                                data-email="{{ $user->email }}" data-phone="{{ $user->phone }}"
                                                                data-message="{{ $user->message }}">
                                                                View Details
                                                            </button>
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
                </section>
                <!-- Dashboard Analytics end -->

            </div>
        </div>
    </div>
    <!-- END: Content-->

    <!-- Modal -->
    <div class="modal fade" id="userModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title">User Details</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <p><strong>Name:</strong> <span id="modalUserName"></span></p>
                    <p><strong>Email:</strong> <span id="modalUserEmail"></span></p>
                    <p><strong>Phone:</strong> <span id="modalUserPhone"></span></p>
                    <p><strong>Message:</strong></p>
                    <p id="modalMessage" class="border p-2"></p>
                </div>

            </div>
        </div>
    </div>

    <script>
        $(document).on('click', '.viewUserBtn', function () {
            $('#modalUserName').text($(this).data('name'));
            $('#modalUserEmail').text($(this).data('email'));
            $('#modalUserPhone').text($(this).data('phone'));
            $('#modalMessage').text($(this).data('message'));
            $('#userModal').modal('show');
        });
    </script>

@endsection