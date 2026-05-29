{{-- resources/views/admin/dashboard.blade.php --}}

@include('layouts.admin-sidebar')

<style>
    body{
        background: linear-gradient(to bottom right,#ffe4ef,#ffffff,#dff4ff);
        font-family: 'Poppins', sans-serif;
    }

    .admin-wrapper{
        margin-left: 290px;
        padding: 35px;
        min-height: 100vh;
    }

    .top-card{
        background: rgba(255,255,255,0.75);
        backdrop-filter: blur(12px);
        border-radius: 35px;
        padding: 35px;
        box-shadow: 0 10px 40px rgba(0,0,0,0.08);
        border: 1px solid #ffd5e5;
        margin-bottom: 35px;
    }

    .top-title{
        font-size: 40px;
        font-weight: 800;
        color: #1f2937;
    }

    .top-sub{
        margin-top: 10px;
        color: #6b7280;
        font-size: 17px;
    }

    .mini-badge{
        background: linear-gradient(135deg,#ff69b4,#38bdf8);
        color: white;
        padding: 14px 24px;
        border-radius: 20px;
        font-weight: bold;
        display: inline-block;
        margin-top: 20px;
        box-shadow: 0 10px 25px rgba(255,105,180,0.25);
    }

    .stats-grid{
        display: grid;
        grid-template-columns: repeat(auto-fit,minmax(260px,1fr));
        gap: 25px;
    }

    .stats-card{
        background: rgba(255,255,255,0.9);
        border-radius: 30px;
        padding: 30px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.07);
        transition: 0.3s;
        position: relative;
        overflow: hidden;
    }

    .stats-card:hover{
        transform: translateY(-6px);
    }

    .stats-card::before{
        content:'';
        position:absolute;
        top:0;
        left:0;
        width:100%;
        height:7px;
    }

    .blue::before{
        background:#38bdf8;
    }

    .pink::before{
        background:#ff69b4;
    }

    .green::before{
        background:#22c55e;
    }

    .stats-title{
        font-size:18px;
        font-weight:700;
        color:#6b7280;
        margin-bottom:15px;
    }

    .stats-number{
        font-size:55px;
        font-weight:800;
        color:#111827;
    }

    .stats-icon{
        position:absolute;
        right:25px;
        bottom:20px;
        font-size:55px;
        opacity:0.15;
    }

    .riwayat-card{
        margin-top:35px;
        background:white;
        border-radius:30px;
        padding:30px;
        box-shadow:0 10px 30px rgba(0,0,0,0.06);
    }

    .riwayat-title{
        font-size:28px;
        font-weight:800;
        color:#1f2937;
        margin-bottom:20px;
    }

    .riwayat-item{
        display:flex;
        justify-content:space-between;
        align-items:center;
        padding:18px 22px;
        border-radius:18px;
        background:#fdf2f8;
        margin-bottom:15px;
        transition:0.3s;
    }

    .riwayat-item:hover{
        background:#fce7f3;
    }

    .riwayat-left{
        display:flex;
        flex-direction:column;
    }

    .riwayat-name{
        font-weight:700;
        color:#111827;
    }

    .riwayat-date{
        font-size:14px;
        color:#6b7280;
        margin-top:4px;
    }

    .riwayat-status{
        background:#dcfce7;
        color:#166534;
        padding:8px 16px;
        border-radius:999px;
        font-size:14px;
        font-weight:bold;
    }

</style>

<div class="admin-wrapper">

    {{-- TOP --}}
    <div class="top-card">

        <div class="top-title">
            👋 Halo Admin Paddy
        </div>

        <div class="top-sub">
            Selamat datang kembali di dashboard management Paddy Play Store ✨
        </div>

        <div class="mini-badge">
            Admin Dashboard
        </div>

    </div>

    {{-- STATS --}}
    <div class="stats-grid">

        <div class="stats-card blue">

            <div class="stats-title">
                Total Produk
            </div>

            <div class="stats-number">
                {{ $produk }}
            </div>

            <div class="stats-icon">
                📦
            </div>

        </div>

        <div class="stats-card green">

            <div class="stats-title">
                Total Transaksi
            </div>

            <div class="stats-number">
                {{ $transaksi }}
            </div>

            <div class="stats-icon">
                🧾
            </div>

        </div>

        <div class="stats-card pink">

            <div class="stats-title">
                Total Pelanggan
            </div>

            <div class="stats-number">
                {{ $pelanggan }}
            </div>

            <div class="stats-icon">
                👥
            </div>

        </div>

    </div>



</div>