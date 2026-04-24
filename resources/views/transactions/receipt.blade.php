<!DOCTYPE html>
<html>
<head>
    <title>Receipt</title>
    <style>
        body { font-family: sans-serif; font-size: 14px; }
        .header { text-align: center; border-bottom: 1px solid #ccc; padding-bottom: 10px; margin-bottom: 20px; }
        .details { margin-bottom: 20px; }
        table { w-full: 100%; width: 100%; border-collapse: collapse; }
        th, td { text-align: left; padding: 8px; border-bottom: 1px solid #eee; }
        .total { font-weight: bold; font-size: 18px; }
    </style>
</head>
<body>
    <div class="header">
        <h2>Gressoy POS</h2>
        <p>Receipt #{{ $transaction->order_id }}</p>
    </div>

    <div class="details">
        <p><strong>Date:</strong> {{ $transaction->created_at->format('Y-m-d H:i') }}</p>
        <p><strong>Cashier:</strong> {{ $transaction->user->name ?? 'System' }}</p>
        <p><strong>Payment Method:</strong> {{ strtoupper($transaction->payment_method) }}</p>
        <p><strong>Status:</strong> {{ strtoupper($transaction->status) }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>Item</th>
                <th>Qty</th>
                <th style="text-align: right">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach($transaction->details as $detail)
            <tr>
                <td>{{ $detail->product->name }}</td>
                <td>x{{ $detail->quantity }}</td>
                <td style="text-align: right">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <td colspan="2" style="text-align: right;" class="total">Total:</td>
                <td style="text-align: right;" class="total">Rp {{ number_format($transaction->total_price, 0, ',', '.') }}</td>
            </tr>
            @if($transaction->payment_method === 'cash')
            <tr>
                <td colspan="2" style="text-align: right;">Tunai:</td>
                <td style="text-align: right;">Rp {{ number_format($transaction->cash_received, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td colspan="2" style="text-align: right;">Kembalian:</td>
                <td style="text-align: right;">Rp {{ number_format($transaction->change_amount, 0, ',', '.') }}</td>
            </tr>
            @endif
        </tfoot>
    </table>
    
    <div style="text-align: center; margin-top: 40px; font-size: 12px; color: #777;">
        Thank you for shopping at Gressoy!
    </div>

    <script>
        window.onload = function() {
            window.print();
        };
    </script>
</body>
</html>
