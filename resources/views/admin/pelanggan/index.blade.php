{{-- resources/views/admin/pelanggan.blade.php --}}

<x-app-layout>

    {{-- HIDE NAVBAR --}}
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
            background:rgba(255,255,255,0.82);
            backdrop-filter:blur(12px);
            border-radius:35px;
            padding:35px;
            border:1px solid #ffd6e7;
            box-shadow:0 10px 40px rgba(0,0,0,0.08);
            margin-bottom:30px;
        }

        .top-title{
            font-size:40px;
            font-weight:800;
            color:#1f2937;
        }

        .top-sub{
            color:#6b7280;
            margin-top:10px;
            font-size:17px;
        }

        .stats-card{
            background:linear-gradient(135deg,#ff69b4,#38bdf8);
            color:white;
            padding:30px;
            border-radius:30px;
            box-shadow:0 10px 30px rgba(255,105,180,0.25);
            margin-bottom:30px;
        }

        .stats-card h1{
            font-size:55px;
            font-weight:800;
            margin-top:10px;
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
            color:#1f2937;
            margin-bottom:25px;
        }

        table{
            width:100%;
            border-collapse:collapse;
        }

        th{
            background:#fdf2f8;
            color:#ec4899;
            padding:18px;
            font-size:14px;
            text-transform:uppercase;
        }

        td{
            padding:18px;
            border-top:1px solid #f3f4f6;
            color:#374151;
        }

        tr:hover{
            background:#fff8fc;
        }

        .badge{
            background:#dcfce7;
            color:#166534;
            padding:8px 15px;
            border-radius:999px;
            font-size:13px;
            font-weight:700;
        }

        .btn-reset{
            border:none;
            background:linear-gradient(135deg,#ff4d6d,#ff758f);
            color:white;
            padding:12px 18px;
            border-radius:14px;
            cursor:pointer;
            font-weight:700;
            transition:0.3s;
        }

        .btn-reset:hover{
            transform:translateY(-3px);
        }

        .success-alert{
            background:linear-gradient(135deg,#22c55e,#16a34a);
            color:white;
            padding:18px 24px;
            border-radius:20px;
            margin-bottom:25px;
            font-weight:700;
            box-shadow:0 10px 25px rgba(34,197,94,0.25);
        }
    </style>

    @include('layouts.admin-sidebar')

    <div class="admin-wrapper">

        @if(session('success'))

            <div class="success-alert">
                ✅ {{ session('success') }}
            </div>

        @endif

        {{-- HEADER --}}
        <div class="top-card">

            <div class="top-title">
                👥 Data Pelanggan
            </div>

            <div class="top-sub">
                Daftar semua pelanggan yang telah terdaftar di Paddy Play Store ✨
            </div>

        </div>

        {{-- TOTAL --}}
        <div class="stats-card">

            <div>Total Pelanggan</div>

            <h1>
                {{ count($pelanggan) }}
            </h1>

        </div>

        {{-- TABLE --}}
        <div class="table-card">

            <div class="table-title">
                📋 List Pelanggan
            </div>

            <div style="overflow-x:auto;">

                <table>

                    <thead>

                        <tr>

                            <th>ID</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Username</th>
                            <th>No HP</th>
                            <th>Alamat</th>
                            <th>Role</th>
                            <th>Aksi</th>

                        </tr>

                    </thead>

                    <tbody>

                        @forelse($pelanggan as $item)

                            <tr>

                                <td>{{ $item->id }}</td>

                                <td style="font-weight:700;">
                                    {{ $item->nama }}
                                </td>

                                <td>{{ $item->email }}</td>

                                <td>{{ $item->username }}</td>

                                <td>{{ $item->hp }}</td>

                                <td>{{ $item->alamat }}</td>

                                <td>
                                    <span class="badge">
                                        {{ $item->role }}
                                    </span>
                                </td>

                                <td>

                                    <form
                                        action="{{ route('admin.pelanggan.reset', $item->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Reset password akun ini menjadi 12345?')">

                                        @csrf
                                        @method('PUT')

                                        <button type="submit" class="btn-reset">
                                            Reset Password
                                        </button>

                                    </form>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="8" style="text-align:center;padding:30px;color:#6b7280;">
                                    Belum ada pelanggan
                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</x-app-layout>