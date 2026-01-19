@extends('admin.layouts.layout')
@section('content')

<div class="app-content content ">
    <div class="content-overlay"></div>
    <div class="header-navbar-shadow"></div>

    <div class="content-wrapper container-xxl p-0">
        <div class="content-header row">
            <div class="content-header-left col-md-9 col-12 mb-2">
                <h2>Contact-us</h2>
            </div>
        </div>

        <div class="content-body">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body table-responsive">
                            <table class="table data_table">
                                <thead>
                                    <tr>
                                        <th>Sr.No</th>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Phone</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($contacts as $key => $contact)
                                        <tr>
                                            <td>{{ $key + 1 }}</td>
                                            <td>{{ $contact->name }}</td>
                                            <td>{{ $contact->email }}</td>
                                            <td>{{ $contact->phone }}</td>
                                            <td>
                                                <!-- View Message Button -->
                                                <button class="btn btn-sm btn-primary viewMessageBtn"
                                                    data-name="{{ $contact->name }}"
                                                    data-email="{{ $contact->email }}"
                                                    data-phone="{{ $contact->phone }}"
                                                    data-message="{{ $contact->message }}">
                                                    <i class="ph ph-eye"></i>
                                                </button>

                                                <!-- Reply Button -->
                                                <!--<button class="btn btn-sm btn-success replyBtn"-->
                                                <!--    data-email="{{ $contact->email }}"-->
                                                <!--    data-name="{{ $contact->name }}"-->
                                                <!--    data-phone="{{ $contact->phone }}">-->
                                                <!--    Reply-->
                                                <!--</button>-->
                                                
                                                    <form method="post" action="{{ url('admin/contact-delete') }}">
                                                        @csrf
                                                        <input name="_method" type="hidden" value="POST">
                                                        <input type="hidden" name="id" value="{{ $contact->id }}">

                                                        <button type="submit"
                                                            class="btn btn-xs btn-danger btn-flat show_confirm"
                                                            data-toggle="tooltip" title='Delete'>
                                                            <i class="ph-duotone ph-trash"></i>
                                                        </button>
                                                    </form>
                                                    
                                                <a href="{{ url('admin/contact/invoice/'.$contact->id) }}"
                                                   class="btn btn-sm btn-success">
                                                   Create Invoice
                                                </a>
                                                
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- View Message Modal -->
    <div class="modal fade" id="messageModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title">Contact Message</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <p><b>Name:</b> <span id="modalName"></span></p>
                    <p><b>Email:</b> <span id="modalEmail"></span></p>
                    <p><b>Phone:</b> <span id="modalPhone"></span></p>
                    <p><b>Message:</b></p>
                    <p id="modalMessage" class="border p-2"></p>
                </div>

            </div>
        </div>
    </div>

    <!-- Reply Modal -->
    <div class="modal fade" id="replyModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">

                <form method="POST" action="{{ route('admin.contact.reply') }}">
                    @csrf

                    <div class="modal-header">
                        <h5 class="modal-title">Reply to User</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>

                    <div class="modal-body">

                        <!-- Hidden inputs -->
                        <input type="hidden" name="email" id="replyEmail">
                        <input type="hidden" name="name" id="replyName">
                        <input type="hidden" name="phone" id="replyPhone">

                        <!-- Type -->
                        <div class="mb-1">
                            <label>Type</label>
                            <select name="type" class="form-control" required>
                                <option value="quotation">Quotation</option>
                                <option value="invoice">Invoice</option>
                            </select>
                        </div>
                        
                        <!-- Message -->
                        <div class="mb-1">
                            <label>Message</label>
                            <textarea name="message" class="form-control" rows="4" required></textarea>
                        </div>

                        <!-- Price -->
                        <div class="mb-1">
                            <label>Price</label>
                            <input type="number" name="price" class="form-control" required>
                        </div>

                    </div>

                    <div class="modal-footer">
                        <button class="btn btn-primary">Send Reply</button>
                    </div>

                </form>

            </div>
        </div>
    </div>

</div>

<!-- JS for Modals -->
<script>
    $(document).on('click', '.viewMessageBtn', function () {
        $('#modalName').text($(this).data('name'));
        $('#modalEmail').text($(this).data('email'));
        $('#modalPhone').text($(this).data('phone'));
        $('#modalMessage').text($(this).data('message'));
        $('#messageModal').modal('show');
    });

    $(document).on('click', '.replyBtn', function () {
        $('#replyEmail').val($(this).data('email'));
        $('#replyName').val($(this).data('name'));
        $('#replyPhone').val($(this).data('phone'));
        $('#replyModal').modal('show');
    });
</script>

@endsection
