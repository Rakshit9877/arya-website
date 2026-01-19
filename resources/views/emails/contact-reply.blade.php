<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>{{ ucfirst($type) }}</title>
</head>

<body style="margin:0;padding:0;background-color:#eeeeee;font-family:Arial,Helvetica,sans-serif;">

<table width="100%" cellpadding="0" cellspacing="0" style="background-color:#eeeeee;padding:30px 0;">
<tr>
<td align="center">

<!-- MAIN CONTAINER -->
<table width="600" cellpadding="0" cellspacing="0" style="background-color:#ffffff;padding:30px;">

<!-- HEADER -->
<tr>
<td>
<table width="100%">
<tr>
<td align="left">
<img src="https://arya.org.uk/uploads/BrandMarklifestyle.PNG" width="180" alt="Logo">
</td>
<td align="right">
<div style="background-color:#7a654d;color:#fff;padding:15px 40px;font-size:24px;">
{{ strtoupper($type) }}
</div>
</td>
</tr>
</table>
</td>
</tr>

<!-- INVOICE INFO -->
<tr>
<td style="padding-top:25px;">
<table width="100%">
<tr>
<td width="50%" style="font-size:13px;">
<strong>Invoice To:</strong><br><br>
{{ $name }}<br>
{{ $phone }}<br>
{{ $email }}
</td>

<td width="50%" align="right" style="font-size:13px;">
<strong>Date</strong><br>
{{ $date }}<br><br>
<strong>{{ ucfirst($type) }} #</strong><br>
{{ $invoice_no }}
</td>
</tr>
</table>
</td>
</tr>

<!-- ITEMS -->
<tr>
<td style="padding-top:30px;">
<table width="100%" style="border-collapse:collapse;">
<tr style="background:#7a654d;color:#fff;">
<td style="padding:10px;">Property Description</td>
<td align="center">Qty</td>
<td align="right">Price</td>
</tr>

@foreach($items as $item)
<tr>
<td style="padding:10px;border-bottom:1px solid #ccc;">
{{ $item['description'] }}
</td>
<td align="center" style="border-bottom:1px solid #ccc;">
{{ $item['qty'] }}
</td>
<td align="right" style="border-bottom:1px solid #ccc;">
£{{ number_format($item['qty'] * $item['price'], 2) }}
</td>
</tr>
@endforeach

</table>
</td>
</tr>

<!-- TOTALS -->
<tr>
<td style="padding-top:20px;">
<table width="100%">
<tr>
<td width="60%"></td>
<td width="40%">
<table width="100%" style="font-size:13px;">
<tr>
<td>Subtotal</td>
<td align="right">£{{ number_format($subtotal, 2) }}</td>
</tr>
<tr>
<td>Tax (0%)</td>
<td align="right">£0.00</td>
</tr>
<tr>
<td style="border-top:2px solid #000;font-weight:bold;">Total</td>
<td align="right" style="border-top:2px solid #000;font-weight:bold;">
£{{ number_format($total, 2) }}
</td>
</tr>
</table>
</td>
</tr>
</table>
</td>
</tr>

<!-- THANK YOU -->
<tr>
<td style="padding-top:30px;font-size:13px;">
<strong>Thank You</strong><br>
For Your Purchase
</td>
</tr>

<!-- PAYMENT INFORMATION -->
<tr>
<td style="padding-top:30px;">
<table width="100%">
<tr>
<td style="background-color:#7a654d;color:#ffffff;padding:15px;">
<table>
<tr>
<td>
<img src="https://arya.org.uk/uploads/BrandMarklifestyle.PNG" width="32">
</td>
<td style="padding-left:10px;font-size:14px;">
<strong>Payment Information</strong>
</td>
</tr>
</table>
</td>
</tr>

<tr>
<td style="padding-top:15px;font-size:13px;line-height:20px;">
<strong>Bank Name:</strong> Monzo<br><br>
<strong>Bank Account:</strong><br>
HAL OPERATIONS LTD Trading as<br>
Arya Home and Lifestyle
</td>
</tr>
</table>
</td>
</tr>

<!-- NOTES -->
@if(!empty($notes))
<tr>
<td style="padding-top:25px;">
<div style="font-size:13px;font-weight:bold;margin-bottom:6px;">Notes</div>
<div style="border:1px solid #cccccc;padding:12px;font-size:12px;line-height:18px;color:#555555;">
{{ $notes }}
</div>
</td>
</tr>
@endif

</table>
<!-- END MAIN -->

</td>
</tr>
</table>

</body>
</html>
