<!DOCTYPE html>
<html>
<head>
    <title>Invoice #{{ $order->id }}</title>
    <style>
        body { font-family: sans-serif; font-size: 14px; }
        .header { width: 100%; border-bottom: 2px solid #ddd; padding-bottom: 20px; margin-bottom: 20px; }
        .logo { font-size: 24px; font-weight: bold; color: #333; }
        .details { margin-bottom: 20px; }
        .table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        .table th, .table td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        .table th { background-color: #f2f2f2; }
        .total { text-align: right; font-weight: bold; margin-top: 20px; font-size: 16px; }
    </style>
</head>
<body>

    <div class="header">
        <div class="logo">Galaxy Sport Store</div>
        <p>Invoice ID: #{{ $order->id }}</p>
        <p>Tanggal: {{ $order->created_at->format('d M Y') }}</p>
    </div>

    <div class="details">
        <strong>Penerima:</strong><br>
        {{ $order->user->name }}<br>
        {{-- Kita bersihkan format JSON alamat biar rapi --}}
        {{ str_replace(['"', '{', '}'], '', $order->address_snapshot) }}
    </div>

    <table class="table">
        <thead>
            <tr>
                <th>Produk</th>
                <th>Size</th>
                <th>Qty</th>
                <th>Harga</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach($order->items as $item)
            <tr>
                <td>{{ $item->productVariant->product->name }}</td>
                <td>{{ $item->productVariant->size }}</td>
                <td>{{ $item->quantity }}</td>
                <td>Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                <td>Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="total">
        Status Pembayaran: {{ $order->status }}<br>
        Total Tagihan: Rp {{ number_format($order->total_amount, 0, ',', '.') }}
    </div>

</body>
</html>