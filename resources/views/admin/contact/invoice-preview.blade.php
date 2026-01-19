{{-- Invoice Preview Template - Used for preview modal and PDF generation --}}
<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>{{ ucfirst($type ?? 'Invoice') }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            background-color: #eeeeee;
            padding: 30px;
        }

        .invoice-container {
            max-width: 600px;
            margin: 0 auto;
            background-color: #ffffff;
            padding: 30px;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        .header img {
            width: 180px;
        }

        .type-badge {
            background-color: #7a654d;
            color: #fff;
            padding: 15px 40px;
            font-size: 24px;
        }

        .info-section {
            display: flex;
            justify-content: space-between;
            margin-bottom: 30px;
            font-size: 13px;
        }

        .info-section strong {
            display: block;
            margin-bottom: 8px;
        }

        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        .items-table th {
            background: #7a654d;
            color: #fff;
            padding: 10px;
            text-align: left;
        }

        .items-table th:nth-child(2),
        .items-table th:nth-child(3) {
            text-align: center;
        }

        .items-table th:last-child {
            text-align: right;
        }

        .items-table td {
            padding: 10px;
            border-bottom: 1px solid #ccc;
        }

        .items-table td:nth-child(2) {
            text-align: center;
        }

        .items-table td:last-child {
            text-align: right;
        }

        .totals-section {
            display: flex;
            justify-content: flex-end;
        }

        .totals-table {
            width: 40%;
            font-size: 13px;
        }

        .totals-table td {
            padding: 5px 0;
        }

        .totals-table td:last-child {
            text-align: right;
        }

        .totals-table .total-row td {
            border-top: 2px solid #000;
            font-weight: bold;
            padding-top: 10px;
        }

        .thank-you {
            margin-top: 30px;
            font-size: 13px;
        }

        .payment-info {
            margin-top: 30px;
        }

        .payment-header {
            background-color: #7a654d;
            color: #ffffff;
            padding: 15px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .payment-header img {
            width: 32px;
        }

        .payment-details {
            padding-top: 15px;
            font-size: 13px;
            line-height: 20px;
        }

        .notes-section {
            margin-top: 25px;
        }

        .notes-section .label {
            font-size: 13px;
            font-weight: bold;
            margin-bottom: 6px;
        }

        .notes-section .content {
            border: 1px solid #cccccc;
            padding: 12px;
            font-size: 12px;
            line-height: 18px;
            color: #555555;
        }

        /* Print styles */
        @media print {
            body {
                background: white;
                padding: 0;
            }

            .invoice-container {
                box-shadow: none;
            }

            .no-print {
                display: none !important;
            }
        }
    </style>
</head>

<body>

    <div class="invoice-container" id="invoice-content">
        <!-- HEADER -->
        <div class="header">
            <img src="https://arya.org.uk/uploads/BrandMarklifestyle.PNG" alt="Logo">
            <div class="type-badge">{{ strtoupper($type ?? 'INVOICE') }}</div>
        </div>

        <!-- INVOICE INFO -->
        <div class="info-section">
            <div>
                <strong>Invoice To:</strong>
                {{ $name ?? 'Customer' }}<br>
                {{ $phone ?? '' }}<br>
                {{ $email ?? '' }}
            </div>
            <div style="text-align: right;">
                <strong>Date</strong>
                {{ $date ?? now()->format('l, d F Y') }}<br><br>
                <strong>{{ ucfirst($type ?? 'Invoice') }} #</strong>
                {{ $invoice_no ?? rand(10000, 99999) }}
            </div>
        </div>

        <!-- ITEMS TABLE -->
        <table class="items-table">
            <thead>
                <tr>
                    <th>Property Description</th>
                    <th>Qty</th>
                    <th>Price</th>
                </tr>
            </thead>
            <tbody>
                @foreach($items ?? [] as $item)
                    <tr>
                        <td>{{ $item['description'] ?? '' }}</td>
                        <td>{{ $item['qty'] ?? 0 }}</td>
                        <td>£{{ number_format(($item['qty'] ?? 0) * ($item['price'] ?? 0), 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <!-- TOTALS -->
        <div class="totals-section">
            <table class="totals-table">
                <tr>
                    <td>Subtotal</td>
                    <td>£{{ number_format($subtotal ?? 0, 2) }}</td>
                </tr>
                <tr>
                    <td>Tax (0%)</td>
                    <td>£0.00</td>
                </tr>
                <tr class="total-row">
                    <td>Total</td>
                    <td>£{{ number_format($total ?? 0, 2) }}</td>
                </tr>
            </table>
        </div>

        <!-- THANK YOU -->
        <div class="thank-you">
            <strong>Thank You</strong><br>
            For Your Purchase
        </div>

        <!-- PAYMENT INFORMATION -->
        <div class="payment-info">
            <div class="payment-header">
                <img src="https://arya.org.uk/uploads/BrandMarklifestyle.PNG" alt="">
                <strong>Payment Information</strong>
            </div>
            <div class="payment-details">
                <strong>Bank Name:</strong> Monzo<br><br>
                <strong>Bank Account:</strong><br>
                HAL OPERATIONS LTD Trading as<br>
                Arya Home and Lifestyle
            </div>
        </div>

        <!-- NOTES -->
        @if(!empty($notes))
            <div class="notes-section">
                <div class="label">Notes</div>
                <div class="content">{{ $notes }}</div>
            </div>
        @endif
    </div>

    @if(!empty($autoPrint))
    <script>
        // Auto-trigger print dialog for PDF download
        window.onload = function() {
            setTimeout(function() {
                window.print();
            }, 500);
        };
    </script>
    @endif

</body>

</html>