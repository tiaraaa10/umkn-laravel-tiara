<x-app-layout>

    <style>

        body{
            font-family:'Poppins',sans-serif;
            background:linear-gradient(to bottom right,#ffe4ef,#ffffff,#fff0f7);
        }

        .invoice-wrapper{
            padding:40px 20px;
        }

        .invoice-box{
            max-width:850px;
            margin:auto;
            background:white;
            border-radius:35px;
            padding:40px;
            box-shadow:0 10px 40px rgba(255,105,180,0.12);
            border:1px solid #ffd6e7;
        }

        .title{
            font-size:40px;
            font-weight:900;
            background:linear-gradient(135deg,#ff4fa3,#ff85c2);
            -webkit-background-clip:text;
            -webkit-text-fill-color:transparent;
            letter-spacing:3px;
        }

        .subtitle{
            color:#6b7280;
            margin-top:10px;
            font-size:14px;
        }

        .line{
            margin:30px 0;
            border:none;
            border-top:2px dashed #f9a8d4;
        }

        .info{
            margin-bottom:12px;
            color:#374151;
            font-size:15px;
        }

        .info strong{
            color:#111827;
        }

        table{
            width:100%;
            border-collapse:collapse;
            margin-top:25px;
            overflow:hidden;
            border-radius:20px;
        }

        thead{
            background:#fff0f6;
        }

        th{
            padding:16px;
            text-transform:uppercase;
            font-size:12px;
            letter-spacing:1px;
            color:#ec4899;
            text-align:left;
        }

        td{
            padding:18px 16px;
            border-bottom:1px solid #fce7f3;
            color:#374151;
        }

        tbody tr:hover{
            background:#fff7fb;
        }

        .text-center{
            text-align:center;
        }

        .text-right{
            text-align:right;
        }

        .total-box{
            width:320px;
            margin-left:auto;
            margin-top:35px;
            background:#fff0f6;
            border:1px solid #fbcfe8;
            border-radius:24px;
            padding:24px;
        }

        .total-row{
            display:flex;
            justify-content:space-between;
            margin-bottom:12px;
            color:#6b7280;
            font-size:15px;
        }

        .grand-total{
            display:flex;
            justify-content:space-between;
            font-size:26px;
            font-weight:900;
            color:#ff4fa3;
            margin-top:10px;
        }

        .button-group{
            display:flex;
            gap:15px;
            margin-top:35px;
        }

        .back-btn{
            flex:1;
            text-align:center;
            padding:15px;
            border-radius:18px;
            background:#f3f4f6;
            color:#111827;
            text-decoration:none;
            font-weight:700;
            transition:.2s;
        }

        .back-btn:hover{
            background:#e5e7eb;
        }

        .print-btn{
            flex:1;
            border:none;
            background:linear-gradient(135deg,#ff69b4,#ff4fa3);
            color:white;
            padding:15px;
            border-radius:18px;
            font-size:15px;
            font-weight:800;
            cursor:pointer;
            transition:.2s;
            box-shadow:0 10px 25px rgba(255,105,180,0.25);
        }

        .print-btn:hover{
            transform:translateY(-2px);
            box-shadow:0 14px 30px rgba(255,105,180,0.35);
        }

        .print-btn:active{
            transform:scale(.98);
        }

        @media print{

            header,
            footer,
            nav,
            .no-print{
                display:none !important;
            }

            body{
                background:white !important;
                padding:0;
            }

            .invoice-box{
                box-shadow:none;
                border:none;
            }

        }

    </style>

    <div class="invoice-wrapper">

        <div class="invoice-box">

            {{-- HEADER --}}
            <div class="title">
                🧾 PADDY STORE
            </div>

            <div class="subtitle">
                Invoice Belanja Resmi Customer
            </div>

            <hr class="line">

            {{-- INFO --}}
            <div class="info">
                <strong>Invoice ID :</strong>
                #{{ $transaksi->id_transaksi }}
            </div>

            <div class="info">
                <strong>Tanggal :</strong>
                {{ \Carbon\Carbon::parse($transaksi->tanggal)->format('d F Y') }}
            </div>

            {{-- TABLE --}}
            <table>

                <thead>

                    <tr>
                        <th>Produk</th>
                        <th class="text-center">Harga</th>
                        <th class="text-center">Qty</th>
                        <th class="text-right">Subtotal</th>
                    </tr>

                </thead>

                <tbody>

                    @foreach($details as $d)

                        <tr>

                            <td>
                                <strong>{{ $d->nama }}</strong>
                            </td>

                            <td class="text-center">
                                Rp{{ number_format($d->harga, 0, ',', '.') }}
                            </td>

                            <td class="text-center">
                                {{ $d->jumlah }}
                            </td>

                            <td class="text-right">
                                <strong>
                                    Rp{{ number_format($d->harga * $d->jumlah, 0, ',', '.') }}
                                </strong>
                            </td>

                        </tr>

                    @endforeach

                </tbody>

            </table>

            {{-- TOTAL --}}
            <div class="total-box">

                <div class="total-row">
                    <span>Total</span>

                    <span>
                        Rp{{ number_format($transaksi->total_harga, 0, ',', '.') }}
                    </span>
                </div>

                <div class="grand-total">

                    <span>Grand Total</span>

                    <span>
                        Rp{{ number_format($transaksi->total_harga, 0, ',', '.') }}
                    </span>

                </div>

            </div>

            {{-- BUTTON --}}
            <div class="button-group no-print">

                <a href="{{ route('user.profile') }}"
                   class="back-btn">

                    Kembali

                </a>

                <button onclick="window.print()" class="print-btn">

                    🖨️ CETAK INVOICE

                </button>

            </div>

        </div>

    </div>

</x-app-layout>