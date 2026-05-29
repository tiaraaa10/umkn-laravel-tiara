<x-app-layout>

<style>
    body{
        background:#f3f4f6;
    }

    .dashboard-wrapper{
        max-width:1300px;
        margin:auto;
        padding:40px 20px;
    }

    .dashboard-card{
        background:#f7f7f7;
        border-radius:40px;
        padding:30px;
        box-shadow:
            0 25px 60px rgba(0,0,0,0.06),
            inset 0 1px 0 rgba(255,255,255,0.7);
    }

    .topbar{
        display:flex;
        justify-content:space-between;
        align-items:center;
        margin-bottom:30px;
    }

    .topbar h1{
        font-size:40px;
        font-weight:900;
        color:#111827;
        margin:0;
    }

    .topbar p{
        color:#9ca3af;
        font-size:14px;
        margin-top:5px;
        font-weight:600;
    }

    .main-grid{
        display:grid;
        grid-template-columns:1.1fr 1fr;
        gap:25px;
    }

    .glass-box{
        background:white;
        border-radius:35px;
        padding:30px;
        box-shadow:0 10px 35px rgba(0,0,0,0.05);
        border:1px solid rgba(0,0,0,0.04);
    }

    .profile-image{
        width:100%;
        height:320px;
        object-fit:cover;
        border-radius:30px;
        margin-bottom:25px;
        background:#eee;
    }

    .section-title{
        font-size:28px;
        font-weight:900;
        color:#111827;
        margin-bottom:20px;
    }

    .mini-label{
        font-size:11px;
        text-transform:uppercase;
        letter-spacing:3px;
        color:#9ca3af;
        font-weight:900;
        margin-bottom:10px;
    }

    .info-item{
        padding:18px 0;
        border-bottom:1px solid #f1f1f1;
    }

    .info-item:last-child{
        border-bottom:none;
    }

    .info-value{
        font-size:17px;
        color:#111827;
        font-weight:700;
    }

    .status-row{
        display:flex;
        align-items:center;
        justify-content:space-between;
        margin-top:25px;
    }

    .dot{
        width:14px;
        height:14px;
        background:#22c55e;
        border-radius:999px;
        box-shadow:0 0 15px rgba(34,197,94,.5);
    }

    .save-btn{
        margin-top:30px;
        width:100%;
        border:none;
        padding:18px;
        border-radius:999px;
        background:linear-gradient(90deg,#f59e0b,#ec4899,#7c3aed);
        color:white;
        font-size:14px;
        font-weight:900;
        letter-spacing:2px;
        cursor:pointer;
        transition:.3s;
        box-shadow:0 15px 30px rgba(236,72,153,.25);
    }

    .save-btn:hover{
        transform:translateY(-3px);
    }

    .right-side{
        display:flex;
        flex-direction:column;
        gap:25px;
    }

    .account-card-header{
        display:flex;
        justify-content:space-between;
        align-items:center;
        margin-bottom:25px;
    }

    .account-card-header h3{
        font-size:24px;
        font-weight:900;
        color:#111827;
    }

    .soft-btn{
        border:none;
        background:#f3f4f6;
        color:#6b7280;
        padding:10px 20px;
        border-radius:999px;
        font-size:12px;
        font-weight:800;
    }

    .account-row{
        display:flex;
        justify-content:space-between;
        align-items:center;
        padding:18px 0;
        border-bottom:1px solid #f3f4f6;
    }

    .account-row:last-child{
        border-bottom:none;
    }

    .account-title{
        font-size:16px;
        font-weight:800;
        color:#111827;
    }

    .account-number{
        font-size:13px;
        color:#9ca3af;
        margin-top:4px;
        font-weight:600;
    }

    .pill{
        border:none;
        padding:10px 18px;
        border-radius:999px;
        color:white;
        font-size:11px;
        font-weight:900;
    }

    .pill-red{
        background:linear-gradient(90deg,#ff6a88,#ff006e);
    }

    .pill-green{
        background:linear-gradient(90deg,#84cc16,#22c55e);
    }

    .bill-row{
        display:flex;
        justify-content:space-between;
        align-items:center;
        padding:16px 0;
    }

    .bill-left{
        display:flex;
        align-items:center;
        gap:14px;
    }

    .bill-dot{
        width:12px;
        height:12px;
        border-radius:999px;
    }

    .green{
        background:#22c55e;
    }

    .pink{
        background:#ec4899;
    }

    .bill-text{
        font-size:15px;
        color:#374151;
        font-weight:700;
    }

    .history-table{
        width:100%;
        margin-top:10px;
        border-collapse:collapse;
    }

    .history-table th{
        text-align:left;
        padding:18px;
        font-size:12px;
        text-transform:uppercase;
        color:#9ca3af;
        letter-spacing:2px;
    }

    .history-table td{
        padding:22px 18px;
        border-top:1px solid #f3f4f6;
        font-weight:700;
        color:#111827;
    }

    .history-table tr:hover{
        background:#faf5ff;
    }

    .detail-btn{
        background:linear-gradient(90deg,#ec4899,#8b5cf6);
        color:white;
        padding:12px 20px;
        border-radius:999px;
        font-size:11px;
        font-weight:900;
        text-decoration:none;
        display:inline-block;
    }

    .logout-btn{
        margin-top:30px;
        background:#111827;
        color:white;
        border:none;
        padding:16px 28px;
        border-radius:999px;
        font-size:12px;
        font-weight:900;
        letter-spacing:2px;
        cursor:pointer;
    }

    @media(max-width:900px){

        .main-grid{
            grid-template-columns:1fr;
        }

        .topbar{
            flex-direction:column;
            align-items:flex-start;
            gap:20px;
        }

        .topbar h1{
            font-size:30px;
        }
    }
</style>

<div class="dashboard-wrapper">

    <div class="topbar">
        <div>
            <h1>My finance dashboard</h1>
            <p>Welcome to xPay payment portal</p>
        </div>

        <a href="{{ route('profile.edit') }}" class="soft-btn">
            Edit Profile
        </a>
    </div>

    {{-- ALERT --}}
    @if(session('success'))
        <div class="glass-box mb-6" style="margin-bottom:25px;">
            <strong style="color:#22c55e;">✔</strong>
            {{ session('success') }}
        </div>
    @endif

    <div class="dashboard-card">

        <div class="main-grid">

            {{-- LEFT --}}
            <div class="glass-box">

                <img
                    class="profile-image"
                    src="{{ $user->foto ? asset($user->foto) : 'https://ui-avatars.com/api/?name='.$user->nama.'&background=be185d&color=fff' }}"
                    alt="Profile">

                <div class="section-title">
                    My profile
                </div>

                <div class="info-item">
                    <div class="mini-label">Nama</div>
                    <div class="info-value">{{ $user->nama }}</div>
                </div>

                <div class="info-item">
                    <div class="mini-label">Email</div>
                    <div class="info-value">{{ $user->email }}</div>
                </div>

                <div class="info-item">
                    <div class="mini-label">Username</div>
                    <div class="info-value">{{ $user->username }}</div>
                </div>

                <div class="info-item">
                    <div class="mini-label">Nomor WhatsApp</div>
                    <div class="info-value">{{ $user->hp }}</div>
                </div>

                <div class="info-item">
                    <div class="mini-label">Alamat</div>
                    <div class="info-value">{{ $user->alamat }}</div>
                </div>

              

            </div>

            {{-- RIGHT --}}
            <div class="right-side">



                {{-- RIWAYAT --}}
                <div class="glass-box">

                    <div class="account-card-header">
                        <h3>Riwayat Belanja</h3>
                    </div>

                    @if($riwayat->isEmpty())

                        <div style="
                            padding:40px;
                            text-align:center;
                            color:#9ca3af;
                            font-weight:800;
                        ">
                            Belum ada transaksi
                        </div>

                    @else

                        <table class="history-table">

                            <thead>
                                <tr>
                                    <th>Invoice</th>
                                    <th>Tanggal</th>
                                    <th>Total</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>

                            <tbody>

                                @foreach($riwayat as $item)

                                <tr>

                                    <td>
                                        #TRX-{{ $item->id_transaksi }}
                                    </td>

                                    <td>
                                        {{ \Carbon\Carbon::parse($item->tanggal)->format('d/m/Y') }}
                                    </td>

                                    <td>
                                        Rp{{ number_format($item->total_harga, 0, ',', '.') }}
                                    </td>

                                    <td>

                                        <a href="{{ route('user.riwayat.detail', $item->id_transaksi) }}"
                                           class="detail-btn">

                                            Lihat Detail

                                        </a>

                                    </td>

                                </tr>

                                @endforeach

                            </tbody>

                        </table>

                    @endif

                </div>

            </div>

        </div>

    </div>

    {{-- LOGOUT --}}
    <div style="text-align:center;">

        <form method="POST" action="{{ route('logout') }}">
            @csrf

            <button type="submit" class="logout-btn">
                Keluar Akun
            </button>

        </form>

    </div>

</div>

</x-app-layout>