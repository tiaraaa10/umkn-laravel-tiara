{{-- resources/views/admin/invoice.blade.php --}}

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Invoice Paddy</title>

    <style>

        body{
            font-family:'Poppins',sans-serif;
            background:linear-gradient(to bottom right,#ffe4ef,#ffffff,#dff4ff);
            padding:40px;
        }

        .invoice-box{
            max-width:750px;
            margin:auto;
            background:white;
            border-radius:35px;
            padding:40px;
            box-shadow:0 10px 40px rgba(0,0,0,0.08);
            border:1px solid #ffd6e7;
        }

        .title{
            font-size:40px;
            font-weight:800;
            background:linear-gradient(135deg,#ff69b4,#38bdf8);
            -webkit-background-clip:text;
            -webkit-text-fill-color:transparent;
        }

        .subtitle{
            color:#6b7280;
            margin-top:10px;
        }

        .line{
            margin:30px 0;
            border:none;
            border-top:2px dashed #fbcfe8;
        }

        .info{
            margin-bottom:15px;
            color:#374151;
            font-size:16px;
        }

        .info strong{
            color:#111827;
        }

        table{
            width:100%;
            border-collapse:collapse;
            margin-top:30px;
        }

        td{
            padding:18px;
            border-bottom:1px solid #f3f4f6;
        }

        .label{
            font-weight:700;
            color:#6b7280;
            width:40%;
        }

        .total{
            color:#ff4fa3;
            font-size:24px;
            font-weight:800;
        }

        .print-btn{
            margin-top:35px;
            border:none;
            background:linear-gradient(135deg,#ff69b4,#38bdf8);
            color:white;
            padding:15px 24px;
            border-radius:18px;
            font-size:15px;
            font-weight:700;
            cursor:pointer;
            box-shadow:0 10px 25px rgba(255,105,180,0.25);
        }

        @media print{

            .print-btn{
                display:none;
            }

            body{
                background:white;
                padding:0;
            }

            .invoice-box{
                box-shadow:none;
                border:none;
            }

        }

    </style>

</head>
<body>

    <div class="invoice-box">

        <div class="title">
            🧾 Paddy Play Store
        </div>

        <div class="subtitle">
            Invoice Pembayaran Customer
        </div>

        <hr class="line">

        <div class="info">
            <strong>ID Transaksi :</strong>
            {{ $transaksi->id_transaksi }}
        </div>

        <p>
            <strong>Nama Customer:</strong>
            {{ $transaksi->nama_pelanggan }}
        </p>

        <p>
            <strong>Tanggal:</strong>

            @if(isset($transaksi->created_at))
                {{ $transaksi->created_at->format('d M Y H:i') }}
            @else
                {{ $transaksi->tanggal ?? '-' }}
            @endif
        </p>

        <table>

            <tr>
                <td class="label">
                    Produk
                </td>

                <td>
                    {{ $transaksi->nama_produk ?? '-' }}
                    ({{ $transaksi->jumlah ?? '-' }})
                </td>
            </tr>

            <tr>
                <td class="label">
                    Jumlah
                </td>

                <td>
                    {{ $transaksi->jumlah ?? '-' }}
                </td>
            </tr>

            <tr>
                <td class="label">
                    Total Bayar
                </td>

                <td class="total">
                    Rp {{ number_format($transaksi->total_harga) }}
                </td>
            </tr>

        </table>

        <button onclick="window.print()" class="print-btn">
            🖨️ Print Invoice
        </button>

    </div>

</body>
</html>