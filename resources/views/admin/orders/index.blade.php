{{-- resources/views/admin/orders.blade.php --}}

<x-app-layout>

    <style>
        nav{
            display:none !important;
        }

        main{
            padding:0 !important;
            margin:0 !important;
        }

        body{
            background: linear-gradient(to bottom right,#ffe4ef,#ffffff,#dff4ff);
            font-family:'Poppins',sans-serif;
        }

        .admin-wrapper{
            margin-left:290px;
            padding:35px;
            min-height:100vh;
        }

        .top-card{
            background:white;
            border-radius:35px;
            padding:35px;
            box-shadow:0 10px 40px rgba(0,0,0,0.08);
            border:1px solid #e9d5ff;
            margin-bottom:30px;
        }

        .top-title{
            font-size:40px;
            font-weight:800;
            color:#1f2937;
        }

        .top-sub{
            margin-top:10px;
            color:#6b7280;
        }

        .stats-card{
            background:linear-gradient(135deg,#a855f7,#7c3aed);
            color:white;
            padding:30px;
            border-radius:30px;
            margin-bottom:30px;
            box-shadow:0 10px 30px rgba(124,58,237,0.3);
        }

        .stats-card h1{
            font-size:55px;
            margin-top:10px;
            font-weight:800;
        }

        .table-card{
            background:white;
            border-radius:35px;
            padding:30px;
            box-shadow:0 10px 30px rgba(0,0,0,0.07);
        }

        .table-title{
            font-size:28px;
            font-weight:800;
            margin-bottom:25px;
        }

        table{
            width:100%;
            border-collapse:collapse;
        }

        th{
            background:#faf5ff;
            color:#9333ea;
            padding:18px;
            text-transform:uppercase;
            font-size:14px;
        }

        td{
            padding:18px;
            border-top:1px solid #f3f4f6;
        }

        tr:hover{
            background:#fcfaff;
        }

        .status{
            background:#ede9fe;
            color:#6d28d9;
            padding:8px 14px;
            border-radius:999px;
            font-size:13px;
            font-weight:700;
        }

        .btn-invoice{
            background:linear-gradient(135deg,#ff69b4,#38bdf8);
            color:white;
            padding:12px 18px;
            border-radius:14px;
            text-decoration:none;
            font-weight:700;
            display:inline-block;
        }
    </style>

    @include('layouts.admin-sidebar')

    <div class="admin-wrapper">

        {{-- HEADER --}}
        <div class="top-card">

            <div class="top-title">
                📦 Data Orders
            </div>

            <div class="top-sub">
                Daftar seluruh transaksi pembelian pelanggan ✨
            </div>

        </div>

        {{-- TOTAL --}}
        <div class="stats-card">

            <div>Total Orders</div>

            <h1>
                {{ count($orders) }}
            </h1>

        </div>

        {{-- TABLE --}}
        <div class="table-card">

            <div class="table-title">
                🧾 List Orders
            </div>

            <div style="overflow-x:auto;">

                <table>

                    <thead>

                        <tr>

                            <th>ID</th>
                            <th>Pelanggan</th>
                            <th>Detail</th>
                            <th>Total</th>

                            <th>Tanggal</th>
                            <th>Aksi</th>

                        </tr>

                    </thead>

                    <tbody>

                        @forelse($orders as $item)

                            <tr>

                                <td>{{ $item->id_transaksi }}</td>

                                <td>{{ $item->nama ?? '-' }}</td>
<td>

    <span style="
        background:#ecfeff;
        color:#0891b2;
        padding:8px 14px;
        border-radius:999px;
        font-size:13px;
        font-weight:700;
    ">
        {{ $item->jumlah }} Produk
    </span>

</td>

                                <td>
                                    Rp {{ number_format($item->total_harga ?? 0) }}
                                </td>

                               

                                <td>
                                    {{ $item->tanggal ?? '-' }}
                                </td>

                                <td>

                                    <a
                                        href="{{ route('admin.invoice', $item->id_transaksi) }}"
                                        target="_blank"
                                        class="btn-invoice">

                                        🧾 Invoice

                                    </a>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="6" style="text-align:center;padding:30px;color:#6b7280;">
                                    Belum ada order
                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</x-app-layout>