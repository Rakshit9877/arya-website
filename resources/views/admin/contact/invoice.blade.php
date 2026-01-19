@extends('admin.layouts.layout')
@section('content')

    <!-- BEGIN: Content-->
    <div class="app-content content ">
        <div class="content-overlay"></div>
        <div class="header-navbar-shadow"></div>

        <div class="content-wrapper container-xxl p-0">
            <div class="content-body">

                <section id="basic-vertical-layouts">
                    <div class="row">
                        <div class="col-md-12 col-12">

                            <div class="card">
                                <div class="card-header">
                                    <h4 class="card-title">Create Invoice / Quotation</h4>
                                </div>

                                <div class="card-body">
                                    <form class="form form-vertical" method="POST"
                                        action="{{ route('admin.contact.sendInvoice') }}">
                                        @csrf

                                        <!-- Hidden -->
                                        <input type="hidden" name="email" value="{{ $contact->email }}">
                                        <input type="hidden" name="id" value="{{ $contact->id }}">

                                        <div class="row">

                                            <!-- Name -->
                                            <div class="col-12">
                                                <div class="mb-1">
                                                    <label class="form-label">Name</label>
                                                    <input type="text" class="form-control" value="{{ $contact->name }}"
                                                        readonly>
                                                </div>
                                            </div>

                                            <!-- Email -->
                                            <div class="col-12">
                                                <div class="mb-1">
                                                    <label class="form-label">Email</label>
                                                    <input type="text" class="form-control" value="{{ $contact->email }}"
                                                        readonly>
                                                </div>
                                            </div>

                                            <!-- Type -->
                                            <div class="col-12">
                                                <div class="mb-1">
                                                    <label class="form-label">Type</label>
                                                    <select name="type" class="form-select">
                                                        <option value="quotation">Quotation</option>
                                                        <option value="invoice">Invoice</option>
                                                    </select>
                                                </div>
                                            </div>

                                            <!-- ITEMS -->
                                            <div class="col-12">
                                                <div class="mb-1">
                                                    <label class="form-label">Items</label>

                                                    <table class="table table-bordered table-striped">
                                                        <thead class="table-light">
                                                            <tr>
                                                                <th>Description</th>
                                                                <th width="90">Qty</th>
                                                                <th width="120">Price</th>
                                                                <th width="120">Total</th>
                                                                <th width="40"></th>
                                                            </tr>
                                                        </thead>

                                                        <tbody id="itemRows">
                                                            <tr>
                                                                <td>
                                                                    <input type="text" name="items[0][description]"
                                                                        class="form-control" required>
                                                                </td>
                                                                <td>
                                                                    <input type="number" name="items[0][qty]"
                                                                        class="form-control qty" value="1" min="1">
                                                                </td>
                                                                <td>
                                                                    <input type="number" name="items[0][price]"
                                                                        class="form-control price" value="0" min="0">
                                                                </td>
                                                                <td class="itemTotal pt-2 text-end">0.00</td>
                                                                <td></td>
                                                            </tr>
                                                        </tbody>
                                                    </table>

                                                    <button type="button" id="addRow" class="btn btn-secondary btn-sm">
                                                        Add Item
                                                    </button>
                                                </div>
                                            </div>

                                            <!-- Notes -->
                                            <div class="col-12">
                                                <div class="mb-1">
                                                    <label class="form-label">Notes</label>
                                                    <textarea name="notes" class="form-control" rows="3"></textarea>
                                                </div>
                                            </div>

                                            <!-- Total -->
                                            <div class="col-12">
                                                <div class="mb-1">
                                                    <h5>Total : <span id="grandTotal">0.00</span></h5>
                                                    <input type="hidden" name="total" id="totalInput">
                                                </div>
                                            </div>

                                            <!-- Submit Buttons -->
                                            <div class="col-12">
                                                <button type="button" class="btn btn-info me-1" id="previewBtn">
                                                    <i data-feather="eye"></i> Preview
                                                </button>
                                                <button type="button" class="btn btn-secondary me-1" id="downloadBtn">
                                                    <i data-feather="download"></i> Download PDF
                                                </button>
                                                <button type="submit" class="btn btn-primary me-1">
                                                    <i data-feather="send"></i> Send Email
                                                </button>
                                            </div>

                                        </div>
                                    </form>

                                    <!-- Hidden forms for Preview and Download -->
                                    <form id="previewForm" method="POST"
                                        action="{{ route('admin.contact.previewInvoice') }}" target="_blank"
                                        style="display:none;">
                                        @csrf
                                        <input type="hidden" name="email" value="{{ $contact->email }}">
                                        <input type="hidden" name="id" value="{{ $contact->id }}">
                                        <input type="hidden" name="type" id="previewType">
                                        <input type="hidden" name="total" id="previewTotal">
                                        <input type="hidden" name="notes" id="previewNotes">
                                        <div id="previewItemsContainer"></div>
                                    </form>

                                    <form id="downloadForm" method="POST"
                                        action="{{ route('admin.contact.downloadInvoice') }}" target="_blank"
                                        style="display:none;">
                                        @csrf
                                        <input type="hidden" name="email" value="{{ $contact->email }}">
                                        <input type="hidden" name="id" value="{{ $contact->id }}">
                                        <input type="hidden" name="type" id="downloadType">
                                        <input type="hidden" name="total" id="downloadTotal">
                                        <input type="hidden" name="notes" id="downloadNotes">
                                        <div id="downloadItemsContainer"></div>
                                    </form>
                                </div>
                            </div>

                        </div>
                    </div>
                </section>

            </div>
        </div>
    </div>
    <!-- END: Content-->

    <style>
        /* Make QTY input wider and aligned */
        table input.qty {
            width: 70px;
            text-align: center;
        }

        /* Price and total styling */
        table input.price {
            width: 100px;
            text-align: right;
        }

        /* Total column alignment */
        .itemTotal {
            text-align: right;
            font-weight: 500;
        }

        /* Optional: Add spacing for buttons */
        table button.remove {
            padding: 0 6px;
            font-size: 14px;
        }
    </style>

    <script>
        let index = 1;

        // Add row
        document.getElementById('addRow').onclick = function () {
            document.getElementById('itemRows').insertAdjacentHTML('beforeend', `
            <tr>
                <td><input class="form-control" name="items[${index}][description]" required></td>
                <td><input type="number" class="form-control qty" name="items[${index}][qty]" value="1" min="1"></td>
                <td><input type="number" class="form-control price" name="items[${index}][price]" value="0" min="0"></td>
                <td class="itemTotal pt-2 text-end">0.00</td>
                <td>
                    <button type="button" class="btn btn-danger btn-sm remove">×</button>
                </td>
            </tr>
        `);
            index++;
        };

        // Calculate totals
        document.addEventListener('input', function (e) {
            if (e.target.classList.contains('qty') ||
                e.target.classList.contains('price')) {
                calc();
            }
        });

        // Remove row
        document.addEventListener('click', function (e) {
            if (e.target.classList.contains('remove')) {
                e.target.closest('tr').remove();
                calc();
            }
        });

        function calc() {
            let total = 0;
            document.querySelectorAll('#itemRows tr').forEach(tr => {
                let q = parseFloat(tr.querySelector('.qty')?.value || 0);
                let p = parseFloat(tr.querySelector('.price')?.value || 0);
                let t = q * p;
                tr.querySelector('.itemTotal').innerText = t.toFixed(2);
                total += t;
            });
            document.getElementById('grandTotal').innerText = total.toFixed(2);
            document.getElementById('totalInput').value = total.toFixed(2);
        }

        // Helper function to copy items to hidden form
        function copyItemsToForm(targetContainerId) {
            const container = document.getElementById(targetContainerId);
            container.innerHTML = '';
            
            let index = 0;
            document.querySelectorAll('#itemRows tr').forEach(tr => {
                const desc = tr.querySelector('input[name*="description"]')?.value || '';
                const qty = tr.querySelector('.qty')?.value || 0;
                const price = tr.querySelector('.price')?.value || 0;
                
                if (desc.trim() !== '') {
                    container.innerHTML += `
                        <input type="hidden" name="items[${index}][description]" value="${desc}">
                        <input type="hidden" name="items[${index}][qty]" value="${qty}">
                        <input type="hidden" name="items[${index}][price]" value="${price}">
                    `;
                    index++;
                }
            });
        }

        // Preview button handler
        document.getElementById('previewBtn').addEventListener('click', function() {
            // Validate that at least one item exists
            const items = document.querySelectorAll('#itemRows tr');
            if (items.length === 0) {
                alert('Please add at least one item.');
                return;
            }
            
            // Copy values to preview form
            document.getElementById('previewType').value = document.querySelector('select[name="type"]').value;
            document.getElementById('previewTotal').value = document.getElementById('totalInput').value;
            document.getElementById('previewNotes').value = document.querySelector('textarea[name="notes"]').value;
            
            // Copy items
            copyItemsToForm('previewItemsContainer');
            
            // Submit preview form (opens in new tab)
            document.getElementById('previewForm').submit();
        });

        // Download button handler
        document.getElementById('downloadBtn').addEventListener('click', function() {
            // Validate that at least one item exists
            const items = document.querySelectorAll('#itemRows tr');
            if (items.length === 0) {
                alert('Please add at least one item.');
                return;
            }
            
            // Copy values to download form
            document.getElementById('downloadType').value = document.querySelector('select[name="type"]').value;
            document.getElementById('downloadTotal').value = document.getElementById('totalInput').value;
            document.getElementById('downloadNotes').value = document.querySelector('textarea[name="notes"]').value;
            
            // Copy items
            copyItemsToForm('downloadItemsContainer');
            
            // Submit download form (opens in new tab with print dialog)
            document.getElementById('downloadForm').submit();
        });
    </script>

@endsection