<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Invoice {{ $order->invoice_id }}</title>
    <style>
        body {
            font-family: 'Plus Jakarta Sans', Arial, sans-serif;
            color: #0f172a;
            font-size: 14px;
            margin: 0;
            padding: 0;
        }
        .invoice-box {
            max-width: 800px;
            margin: auto;
            padding: 30px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.05);
            border-radius: 8px;
        }
        .header {
            border-bottom: 2px solid #e2e8f0;
            padding-bottom: 20px;
            margin-bottom: 20px;
        }
        .logo {
            font-size: 28px;
            font-weight: 800;
            color: #4f46e5;
            letter-spacing: -0.5px;
        }
        .company-info {
            text-align: right;
            font-size: 12px;
            color: #64748b;
            margin-top: -35px;
        }
        .invoice-details {
            margin-bottom: 25px;
        }
        .invoice-details td {
            padding: 4px 0;
            vertical-align: top;
        }
        .details-title {
            font-weight: bold;
            color: #4f46e5;
            font-size: 16px;
            margin-bottom: 10px;
        }
        .table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }
        .table th {
            background-color: #f1f5f9;
            color: #0f172a;
            font-weight: bold;
            text-align: left;
            padding: 12px;
            border-bottom: 2px solid #e2e8f0;
        }
        .table td {
            padding: 12px;
            border-bottom: 1px solid #e2e8f0;
        }
        .totals-table {
            width: 40%;
            margin-left: 60%;
            border-collapse: collapse;
            font-size: 13px;
        }
        .totals-table td {
            padding: 6px 12px;
        }
        .grand-total {
            font-size: 16px;
            font-weight: 800;
            color: #4f46e5;
            background-color: #e0e7ff;
        }
        .footer {
            text-align: center;
            margin-top: 40px;
            font-size: 12px;
            color: #64748b;
            border-top: 1px solid #e2e8f0;
            padding-top: 20px;
        }
    </style>
</head>
<body>
    <div class="invoice-box">
        <div class="header">
            <div class="logo">ALYONA</div>
            <div class="company-info">
                <strong>Alyona E-Bookstore</strong><br>
                Jl. Imajinasi No. 123, Jakarta<br>
                hello@alyona.com | +62 812-3456-7890
            </div>
        </div>

        <table style="width: 100%;" class="invoice-details">
            <tr>
                <td style="width: 50%;">
                    <div class="details-title">Pembeli</div>
                    <strong>{{ $order->buyer_name }}</strong><br>
                    Telp: {{ $order->buyer_phone }}<br>
                    Email: {{ $order->buyer_email }}<br>
                    Alamat: {{ $order->buyer_address }}
                </td>
                <td style="width: 50%; text-align: right;">
                    <div class="details-title">Transaksi</div>
                    <strong>Invoice ID:</strong> {{ $order->invoice_id }}<br>
                    <strong>Tanggal:</strong> {{ $order->created_at->format('d M Y H:i') }}<br>
                    <strong>Status Pembayaran:</strong> Lunas<br>
                    <strong>Metode:</strong> {{ $order->payment_method }}
                </td>
            </tr>
        </table>

        <table class="table">
            <thead>
                <tr>
                    <th>Buku</th>
                    <th>Penulis</th>
                    <th style="text-align: center;">Qty</th>
                    <th style="text-align: right;">Harga Satuan</th>
                    <th style="text-align: right;">Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($order->items as $item)
                    <tr>
                        <td><strong>{{ $item->book->title }}</strong></td>
                        <td>{{ $item->book->author }}</td>
                        <td style="text-align: center;">{{ $item->qty }}</td>
                        <td style="text-align: right;">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                        <td style="text-align: right;">Rp {{ number_format($item->price * $item->qty, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <table class="totals-table">
            <tr>
                <td>Subtotal:</td>
                <td style="text-align: right;">Rp {{ number_format($order->subtotal, 0, ',', '.') }}</td>
            </tr>
            @if($order->discount > 0)
                <tr>
                    <td style="color: #f43f5e;">Diskon Kupon:</td>
                    <td style="text-align: right; color: #f43f5e;">- Rp {{ number_format($order->discount, 0, ',', '.') }}</td>
                </tr>
            @endif
            <tr>
                <td>Ongkos Kirim:</td>
                <td style="text-align: right;">{{ $order->shipping == 0 ? 'Gratis' : 'Rp ' . number_format($order->shipping, 0, ',', '.') }}</td>
            </tr>
            <tr class="grand-total">
                <td><strong>Total:</strong></td>
                <td style="text-align: right;"><strong>Rp {{ number_format($order->grand_total, 0, ',', '.') }}</strong></td>
            </tr>
        </table>

        <div class="footer">
            Terima kasih telah berbelanja di Alyona E-Bookstore!<br>
            Jika Anda memiliki pertanyaan mengenai invoice ini, silakan hubungi kami.
        </div>
    </div>
</body>
</html>
