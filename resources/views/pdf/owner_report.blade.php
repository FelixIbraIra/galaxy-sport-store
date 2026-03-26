<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Laporan Finansial</title>
    <style>
        body { font-family: sans-serif; color: #333; font-size: 14px; }
        .header { text-align: center; margin-bottom: 30px; border-bottom: 2px solid #000; padding-bottom: 10px; }
        .header h1 { margin: 0; font-size: 24px; text-transform: uppercase; color: #000; }
        .header p { margin: 5px 0 0 0; color: #666; font-size: 12px; }
        
        /* Kotak Ringkasan */
        .summary-box { width: 100%; border-collapse: collapse; margin-bottom: 30px; }
        .summary-box td { border: 1px solid #ddd; padding: 15px; text-align: center; width: 33.33%; background: #fafafa; }
        .summary-title { font-size: 12px; color: #666; text-transform: uppercase; margin-bottom: 5px; }
        .summary-value { font-size: 18px; font-weight: bold; color: #000; }
        
        /* Tabel Data */
        h3 { border-bottom: 1px solid #ddd; padding-bottom: 5px; margin-bottom: 15px; color: #000; }
        table.data-table { width: 100%; border-collapse: collapse; margin-bottom: 30px; }
        table.data-table th, table.data-table td { border: 1px solid #ddd; padding: 10px; text-align: left; font-size: 12px; }
        table.data-table th { background-color: #000; color: #fff; text-transform: uppercase; }
        .text-right { text-align: right !important; }
        .text-center { text-align: center !important; }
    </style>
</head>
<body>

    <div class="header">
        <h1>GALAXY SPORT STORE</h1>
        <p>Laporan Ringkasan Finansial & Penjualan</p>
        <p>Tanggal Cetak: {{ $date }}</p>
    </div>

    <table class="summary-box">
        <tr>
            <td>
                <div class="summary-title">Total Pendapatan</div>
                <div class="summary-value">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</div>
            </td>
            <td>
                <div class="summary-title">Pesanan Sukses</div>
                <div class="summary-value">{{ $totalOrders }} Transaksi</div>
            </td>
            <td>
                <div class="summary-title">Produk Terjual</div>
                <div class="summary-value">{{ $totalProductsSold }} Pcs</div>
            </td>
        </tr>
    </table>

    <h3>Top 5 Produk Paling Menghasilkan</h3>
    <table class="data-table">
        <thead>
            <tr>
                <th width="5%">No</th>
                <th>Nama Produk</th>
                <th width="15%" class="text-center">Terjual</th>
                <th width="25%" class="text-right">Total Pendapatan</th>
            </tr>
        </thead>
        <tbody>
            @foreach($topProducts as $index => $product)
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td>{{ $product->name }}</td>
                <td class="text-center">{{ $product->total_qty }} Pcs</td>
                <td class="text-right">Rp {{ number_format($product->total_revenue, 0, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    <h3>Top 5 Kategori Terbaik</h3>
    <table class="data-table">
        <thead>
            <tr>
                <th width="5%" class="text-center">No</th>
                <th>Nama Kategori</th>
                <th width="20%" class="text-center">Total Terjual</th>
                <th width="25%" class="text-right">Total Pendapatan</th>
            </tr>
        </thead>
        <tbody>
            @forelse($topCategories as $index => $category)
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td>{{ $category['name'] }}</td>
                <td class="text-center">{{ $category['qty'] }} Pcs</td>
                <td class="text-right">Rp {{ number_format($category['revenue'], 0, ',', '.') }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="4" class="text-center">Belum ada data kategori terjual.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <h3>Top 5 Pelanggan Loyal (Sultan)</h3>
    <table class="data-table">
        <thead>
            <tr>
                <th width="5%">No</th>
                <th>Nama Pelanggan</th>
                <th width="20%" class="text-center">Jml Transaksi</th>
                <th width="25%" class="text-right">Total Dibelanjakan</th>
            </tr>
        </thead>
        <tbody>
            @foreach($topCustomers as $index => $customer)
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td>{{ $customer->name }}</td>
                <td class="text-center">{{ $customer->total_orders }}x</td>
                <td class="text-right">Rp {{ number_format($customer->total_spent, 0, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

</body>
</html>