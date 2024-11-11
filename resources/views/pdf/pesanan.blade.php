<!DOCTYPE html>
<html>
<head>
    <title>Daftar Pesanan</title>
    <style>
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #000; padding: 8px; text-align: left; }
    </style>
</head>
<body>
    <h1>Daftar Pesanan</h1>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Meja</th>
                <th>Tanggal</th>
                <th>Total Harga</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($pesanan as $key => $order)
            <tr>
                <td>{{ $key + 1 }}</td>
                <td>{{ $order->meja->nomor_meja }}</td>
                <td>{{ $order->tanggal_pesanan }}</td>
                <td>{{ number_format($order->total_harga, 0, ',', '.') }}</td>
                <td>{{ ucfirst($order->status_pesanan) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
