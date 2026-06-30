<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice {{ $order->invoice_number }}</title>
    <style>
        body {
            font-family: 'Helvetica Neue', 'Helvetica', Helvetica, Arial, sans-serif;
            color: #333;
            background-color: #f9fafb;
            margin: 0;
            padding: 20px;
        }
        .invoice-box {
            max-width: 800px;
            margin: auto;
            padding: 30px;
            border: 1px solid #eee;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.05);
            font-size: 14px;
            line-height: 24px;
            background-color: #fff;
        }
        .invoice-box table {
            width: 100%;
            line-height: inherit;
            text-align: left;
            border-collapse: collapse;
        }
        .invoice-box table td {
            padding: 10px;
            vertical-align: top;
        }
        .invoice-box table tr.top table td {
            padding-bottom: 20px;
        }
        .invoice-box table tr.top table td.title {
            font-size: 35px;
            line-height: 45px;
            color: #0d9488;
            font-weight: bold;
        }
        .invoice-box table tr.information table td {
            padding-bottom: 40px;
        }
        .invoice-box table tr.heading td {
            background: #f1f5f9;
            border-bottom: 1px solid #ddd;
            font-weight: bold;
            color: #1e293b;
        }
        .invoice-box table tr.details td {
            padding-bottom: 20px;
        }
        .invoice-box table tr.item td {
            border-bottom: 1px solid #eee;
        }
        .invoice-box table tr.item.last td {
            border-bottom: none;
        }
        .invoice-box table tr.total td:nth-child(2) {
            border-top: 2px solid #0d9488;
            font-weight: bold;
        }
        .text-right {
            text-align: right;
        }
        .status-badge {
            display: inline-block;
            padding: 5px 12px;
            border-radius: 4px;
            background-color: #dcfce7;
            color: #166534;
            font-weight: bold;
            font-size: 12px;
            border: 1px solid #86efac;
            text-transform: uppercase;
        }
        
        .print-btn {
            display: block;
            width: 200px;
            margin: 20px auto;
            padding: 10px 20px;
            background-color: #0d9488;
            color: white;
            text-align: center;
            border-radius: 6px;
            text-decoration: none;
            font-weight: bold;
            border: none;
            cursor: pointer;
        }
        .print-btn:hover {
            background-color: #0f766e;
        }

        /* Hilangkan tombol saat di-print */
        @media print {
            body { background-color: white; padding: 0; }
            .invoice-box { box-shadow: none; border: none; max-width: 100%; padding: 0; }
            .print-btn { display: none; }
        }
    </style>
</head>
<body>

    <button onclick="window.print()" class="print-btn">
        🖨️ Cetak / Simpan PDF
    </button>

    <div class="invoice-box">
        <table cellpadding="0" cellspacing="0">
            <tr class="top">
                <td colspan="2">
                    <table>
                        <tr>
                            <td class="title">
                                Sound Wave
                            </td>
                            
                            <td class="text-right">
                                Invoice: <strong>{{ $order->invoice_number }}</strong><br>
                                Tanggal: {{ $order->created_at->format('d M Y, H:i') }}<br>
                                Status: <span class="status-badge">{{ $order->payment_status }}</span>
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>
            
            <tr class="information">
                <td colspan="2">
                    <table>
                        <tr>
                            <td>
                                <strong>Ditagihkan Kepada:</strong><br>
                                {{ $order->user->name }}<br>
                                {{ $order->user->email }}
                            </td>
                            
                            <td class="text-right">
                                <strong>Alamat Pengiriman:</strong><br>
                                {!! nl2br(e($order->shipping_address)) !!}<br>
                                Kurir: {{ strtoupper($order->shipping_method) }}
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>
            
            <tr class="heading">
                <td>Item Pembelian</td>
                <td class="text-right">Subtotal</td>
            </tr>
            
            @foreach($order->items as $item)
            <tr class="item {{ $loop->last ? 'last' : '' }}">
                <td>
                    {{ $item->product->name }} <br>
                    <small style="color: #666;">{{ $item->quantity }}x @ Rp {{ number_format($item->price, 0, ',', '.') }}</small>
                </td>
                
                <td class="text-right">
                    Rp {{ number_format($item->quantity * $item->price, 0, ',', '.') }}
                </td>
            </tr>
            @endforeach
            
            <tr class="details">
                <td style="padding-top: 20px;">
                    Biaya Pengiriman ({{ strtoupper($order->shipping_method) }})
                </td>
                <td class="text-right" style="padding-top: 20px;">
                    Rp {{ number_format($order->shipping_cost, 0, ',', '.') }}
                </td>
            </tr>
            
            <tr class="total">
                <td></td>
                <td class="text-right">
                   Total Tagihan: <span style="font-size: 20px; color: #0d9488;">Rp {{ number_format($order->grand_total, 0, ',', '.') }}</span>
                </td>
            </tr>
        </table>

        <div style="margin-top: 50px; text-align: center; color: #64748b; font-size: 12px; border-top: 1px solid #eee; padding-top: 20px;">
            Terima kasih telah berbelanja alat musik di Sound Wave.<br>
            Dokumen ini sah sebagai bukti pembayaran digital.
        </div>
    </div>

    <!-- Script agar otomatis memunculkan dialog print saat halaman dibuka -->
    <script>
        window.onload = function() {
            setTimeout(function() {
                window.print();
            }, 500);
        }
    </script>
</body>
</html>
