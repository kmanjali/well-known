<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice #{{ $order->id }}</title>
    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 12px;
            color: #333;
            margin: 0;
            padding: 10px;
            background-color: #fff;
        }
        .invoice-container {
            width: 100%;
            max-width: 800px;
            border: 1px solid #ccc;
            padding: 10px;
            margin: 0 auto;
        }
        h1 {
            font-size: 20px;
            color: #0056b3;
            margin-bottom: 5px;
        }
        .header {
            border-bottom: 2px solid #0056b3;
            padding-bottom: 5px;
            margin-bottom: 10px;
        }
        .header div {
            margin: 2px 0;
        }
        .status-badge {
            display: inline-block;
            padding: 2px 6px;
            border-radius: 4px;
            font-size: 10px;
            font-weight: bold;
            margin-left: 5px;
        }
        .status-paid { background-color: #d1fae5; color: #059669; }
        .address-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
        }
        .address-table td {
            padding: 5px;
            border: 1px solid #eee;
            vertical-align: top;
        }
        .address-title {
            font-weight: bold;
            color: #0056b3;
            margin-bottom: 3px;
        }
        table {
            width: 100%;
            table-layout: fixed;
            border-collapse: collapse;
            margin-bottom: 10px;
        }
        th, td {
            border: 1px solid #eee;
            padding: 4px;
            text-align: left;
            word-wrap: break-word;
            max-width: 0;
        }
        th {
            background-color: #f5f5f5;
            font-weight: bold;
        }
        th:nth-child(1), td:nth-child(1) { width: 5%; } /* # column */
        th:nth-child(2), td:nth-child(2) { width: 40%; } /* Item column */
        th:nth-child(3), td:nth-child(3) { width: 15%; } /* Price column */
        th:nth-child(4), td:nth-child(4) { width: 15%; } /* Qty column */
        th:nth-child(5), td:nth-child(5) { width: 15%; } /* Amount column */
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .summary {
            width: 100%;
            padding: 10px;
            border: 1px solid #eee;
            margin-bottom: 10px;
        }
        .summary-row {
            margin: 3px 0;
            display: block;
        }
        .summary-row.total {
            font-weight: bold;
            border-top: 1px solid #eee;
            padding-top: 5px;
        }
        .payment-info {
            padding: 10px;
            border: 1px solid #eee;
            margin-bottom: 10px;
        }
        .footer {
            text-align: center;
            font-size: 10px;
            color: #666;
            border-top: 1px solid #ccc;
            padding-top: 10px;
        }
    </style>
</head>
<body>
    <div class="invoice-container">
        <div class="header">
            <div><h1>INVOICE</h1></div>
            <div>Order #{{ $order->id }}
                <span class="status-badge status-{{ $order->status }}">{{ ucfirst($order->status) }}</span>
            </div>
            <div>Invoice Date: {{ now()->format('F d, Y') }}</div>
            <div>Due Date: {{ now()->addDays(7)->format('F d, Y') }}</div>
        </div>

        <table class="address-table">
            <tr>
                <td style="width: 50%">
                    <div class="address-title">BILL TO</div>
                    <p><strong>{{ $order->first_name }} {{ $order->last_name }}</strong><br>
                    {{ $order->address_line1 }}<br>
                    @if($order->address_line2) {{ $order->address_line2 }}<br> @endif
                    {{ $order->city }}, {{ $order->state }} {{ $order->zip_code }}<br>
                    {{ $order->country }}<br>
                    Phone: {{ $order->phone }}<br>
                    Email: {{ $order->email }}</p>
                </td>
                <td style="width: 50%">
                    <div class="address-title">FROM</div>
                    <p><strong>{{ config('app.name') }}</strong><br>
                    123 Business Street<br>
                    Commerce City, CA 90210<br>
                    United States<br>
                    Phone: (123) 456-7890<br>
                    Email: billing@example.com</p>
                </td>
            </tr>
        </table>

        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Item</th>
                    <th class="text-right">Price</th>
                    <th class="text-center">Qty</th>
                    <th class="text-right">Amount</th>
                </tr>
            </thead>
            <tbody>
                @foreach($order->items as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td><strong>{{ $item->product->name ?? 'N/A' }}</strong><br><small>SKU: {{ $item->product->sku ?? 'N/A' }}</small></td>
                    <td class="text-right">${{ number_format($item->price, 2) }}</td>
                    <td class="text-center">{{ $item->quantity }}</td>
                    <td class="text-right">${{ number_format($item->price * $item->quantity, 2) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="summary">
            <div class="summary-row">Subtotal: ${{ number_format($order->total_amount - $order->shipping_cost, 2) }}</div>
            <div class="summary-row">Shipping: ${{ number_format($order->shipping_cost, 2) }}</div>
            @if($order->discount_amount > 0)
            <div class="summary-row">Discount: -${{ number_format($order->discount_amount, 2) }}</div>
            @endif
            <div class="summary-row">Tax: $0.00</div>
            <div class="summary-row total">TOTAL: ${{ number_format($order->total_amount, 2) }}</div>
        </div>

        <div class="payment-info">
            <p><strong>Payment Method:</strong> {{ ucfirst(str_replace('_', ' ', $order->payment_method)) }}</p>
            <p><strong>Payment Status:</strong> Paid</p>
        </div>

        <div class="footer">
            <p>Thank you for your business!</p>
            <p>{{ config('app.name') }} | {{ config('app.url') }} | support@example.com</p>
            <p>This is a computer-generated invoice and does not require a signature.</p>
        </div>
    </div>
</body>
</html>
