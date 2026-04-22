<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Receipt #{{ $transaction->id }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 12px;
            line-height: 1.6;
            color: #333;
            padding: 20px;
        }
        .receipt {
            max-width: 400px;
            margin: 0 auto;
            border: 2px solid #000;
            padding: 20px;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px dashed #000;
            padding-bottom: 15px;
        }
        .header h1 {
            font-size: 24px;
            font-weight: bold;
            margin-bottom: 5px;
        }
        .header p {
            font-size: 10px;
            color: #666;
        }
        .info {
            margin-bottom: 20px;
            font-size: 11px;
        }
        .info-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 5px;
        }
        .info-label {
            font-weight: bold;
        }
        .items {
            margin-bottom: 20px;
        }
        .items table {
            width: 100%;
            border-collapse: collapse;
        }
        .items th {
            text-align: left;
            border-bottom: 1px solid #000;
            padding: 8px 0;
            font-size: 11px;
        }
        .items td {
            padding: 8px 0;
            border-bottom: 1px dashed #ccc;
            font-size: 11px;
        }
        .items .item-name {
            font-weight: bold;
        }
        .items .text-right {
            text-align: right;
        }
        .totals {
            margin-top: 20px;
            border-top: 2px solid #000;
            padding-top: 10px;
        }
        .total-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 8px;
            font-size: 12px;
        }
        .total-row.grand-total {
            font-size: 16px;
            font-weight: bold;
            margin-top: 10px;
            padding-top: 10px;
            border-top: 2px dashed #000;
        }
        .footer {
            text-align: center;
            margin-top: 30px;
            padding-top: 15px;
            border-top: 2px dashed #000;
            font-size: 10px;
        }
        .footer p {
            margin-bottom: 5px;
        }
    </style>
</head>
<body>
    <div class="receipt">
        <!-- Header -->
        <div class="header">
            <h1>SmartCashier</h1>
            <p>Point of Sale System for UMKM</p>
            <p>Jl. Contoh No. 123, Jakarta</p>
            <p>Tel: (021) 1234-5678</p>
        </div>

        <!-- Transaction Info -->
        <div class="info">
            <div class="info-row">
                <span class="info-label">Receipt No:</span>
                <span>#{{ $transaction->id }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Date:</span>
                <span>{{ $transaction->created_at->format('d/m/Y H:i:s') }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Cashier:</span>
                <span>{{ $transaction->user->name }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Payment:</span>
                <span style="text-transform: capitalize;">{{ $transaction->payment_method }}</span>
            </div>
        </div>

        <!-- Items -->
        <div class="items">
            <table>
                <thead>
                    <tr>
                        <th>Item</th>
                        <th class="text-right">Qty</th>
                        <th class="text-right">Price</th>
                        <th class="text-right">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($transaction->transactionItems as $item)
                        <tr>
                            <td>
                                <div class="item-name">{{ $item->product->name }}</div>
                                <div style="font-size: 9px; color: #666;">{{ $item->product->category }}</div>
                            </td>
                            <td class="text-right">{{ $item->quantity }}</td>
                            <td class="text-right">{{ number_format($item->unit_price, 0, ',', '.') }}</td>
                            <td class="text-right">{{ number_format($item->subtotal, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Totals -->
        <div class="totals">
            <div class="total-row">
                <span>Subtotal:</span>
                <span>Rp {{ number_format($transaction->total_amount / 1.1, 0, ',', '.') }}</span>
            </div>
            <div class="total-row">
                <span>Tax (10%):</span>
                <span>Rp {{ number_format($transaction->total_amount - ($transaction->total_amount / 1.1), 0, ',', '.') }}</span>
            </div>
            <div class="total-row grand-total">
                <span>TOTAL:</span>
                <span>Rp {{ number_format($transaction->total_amount, 0, ',', '.') }}</span>
            </div>
        </div>

        <!-- Footer -->
        <div class="footer">
            <p><strong>Thank you for your purchase!</strong></p>
            <p>Please keep this receipt for your records</p>

            <!-- QR Code -->
            <div style="text-align: center; margin-top: 20px;">
                <p style="font-size: 10px; margin-bottom: 10px;">Scan for digital receipt:</p>
                {!! QrCode::size(120)->generate(route('transactions.show', $transaction->id)) !!}
            </div>

            <p style="margin-top: 10px;">Powered by SmartCashier POS</p>
        </div>
    </div>
</body>
</html>
