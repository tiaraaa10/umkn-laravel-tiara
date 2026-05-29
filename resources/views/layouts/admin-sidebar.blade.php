<style>
    /* ===== ADMIN SIDEBAR ===== */

    .admin-sidebar {
        position: fixed;
        top: 0;
        left: 0;
        width: 290px;
        height: 100vh;
        z-index: 999;

        display: flex;
        flex-direction: column;

        background: linear-gradient(
            180deg,
            #ffe4f1 0%,
            #ffffff 50%,
            #dff4ff 100%
        );

        border-right: 2px solid #ffd4ea;
        box-shadow: 0 10px 40px rgba(0,0,0,0.08);
    }

    .admin-sidebar-header {
        padding: 28px;
        border-bottom: 1px solid #ffd4ea;

        background: rgba(255,255,255,0.75);
        backdrop-filter: blur(14px);
    }

    .admin-sidebar-title {
        font-size: 30px;
        font-weight: 800;
        color: #ec4899;
        letter-spacing: 1px;
    }

    .admin-sidebar-subtitle {
        margin-top: 8px;
        font-size: 14px;
        font-weight: 500;
        color: #38bdf8;
    }

    .admin-sidebar-menu {
        flex: 1;
        overflow-y: auto;
        padding: 20px;
    }

    .admin-sidebar-menu::-webkit-scrollbar {
        width: 6px;
    }

    .admin-sidebar-menu::-webkit-scrollbar-thumb {
        background: #f9a8d4;
        border-radius: 999px;
    }

    .sidebar-link {
        display: flex;
        align-items: center;
        gap: 16px;

        padding: 16px 18px;
        margin-bottom: 16px;

        border-radius: 24px;

        background: rgba(255,255,255,0.9);

        font-weight: 700;
        text-decoration: none;

        transition: 0.3s ease;

        border: 1px solid transparent;

        box-shadow: 0 6px 16px rgba(0,0,0,0.05);
    }

    .sidebar-link:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 24px rgba(0,0,0,0.08);
    }

    .sidebar-icon {
        width: 46px;
        height: 46px;

        border-radius: 16px;

        display: flex;
        align-items: center;
        justify-content: center;

        font-size: 20px;
    }

    .dashboard-link { color:#0284c7; border-color:#bae6fd; }
    .dashboard-link:hover { background:#38bdf8; color:white; }
    .dashboard-link .sidebar-icon { background:#e0f2fe; }

    .produk-link { color:#ec4899; border-color:#fbcfe8; }
    .produk-link:hover { background:#ec4899; color:white; }
    .produk-link .sidebar-icon { background:#fce7f3; }

    .tambah-link { color:#10b981; border-color:#bbf7d0; }
    .tambah-link:hover { background:#10b981; color:white; }
    .tambah-link .sidebar-icon { background:#dcfce7; }

    .orders-link { color:#eab308; border-color:#fde68a; }
    .orders-link:hover { background:#facc15; color:white; }
    .orders-link .sidebar-icon { background:#fef9c3; }

    .pelanggan-link { color:#9333ea; border-color:#e9d5ff; }
    .pelanggan-link:hover { background:#a855f7; color:white; }
    .pelanggan-link .sidebar-icon { background:#f3e8ff; }

    .admin-sidebar-footer {
        padding: 20px;
        border-top: 1px solid #ffd4ea;
    }

    .admin-footer-card {
        background: white;
        border-radius: 26px;
        padding: 18px;

        text-align: center;

        border: 1px solid #fbcfe8;

        box-shadow: 0 10px 25px rgba(0,0,0,0.06);
    }

    .admin-footer-card h2 {
        color: #ec4899;
        font-size: 18px;
        font-weight: 800;
    }

    .admin-footer-card p {
        color: #9ca3af;
        font-size: 12px;
        margin-top: 4px;
    }

    @media (max-width: 768px) {
        .admin-sidebar {
            width: 100%;
            height: auto;
            position: relative;
        }
    }
</style>

<div class="admin-sidebar">

    <div class="admin-sidebar-header">
        <h1 class="admin-sidebar-title">🛍️ Paddy Admin</h1>
        <p class="admin-sidebar-subtitle">Management Dashboard</p>
    </div>

    <div class="admin-sidebar-menu">

        <a href="{{ route('admin.dashboard') }}" class="sidebar-link dashboard-link">
            <div class="sidebar-icon">📊</div>
            <span>Dashboard</span>
        </a>

        <a href="{{ route('admin.product.index') }}" class="sidebar-link produk-link">
            <div class="sidebar-icon">📦</div>
            <span>Data Produk</span>
        </a>

        <a href="{{ route('admin.product.create') }}" class="sidebar-link tambah-link">
            <div class="sidebar-icon">➕</div>
            <span>Tambah Produk</span>
        </a>
<a href="{{ route('admin.kategori') }}"
   class="sidebar-link kategori-link">

    <div class="sidebar-icon">
        📂
    </div>

    <span>Kategori</span>

</a>

        <a href="{{ route('admin.orders') }}" class="sidebar-link orders-link">
            <div class="sidebar-icon">🧾</div>
            <span>Orders</span>
        </a>

        <a href="{{ route('admin.pelanggan') }}" class="sidebar-link pelanggan-link">
            <div class="sidebar-icon">👥</div>
            <span>Pelanggan</span>
        </a>

    </div>

    <div class="admin-sidebar-footer">
        <div class="admin-footer-card">
            <h2>Paddy Play Store ✨</h2>
            <p>Admin Panel Version</p>
        </div>
    </div>
{{-- LOGOUT --}}
<form method="POST" action="{{ route('logout') }}" style="margin-top:10px;">
    @csrf

    <button type="submit"
        class="sidebar-link"
        style="
            width:100%;
            text-align:left;
            background:#fee2e2;
            color:#ef4444;
            border:1px solid #fecaca;
            cursor:pointer;
            font-weight:700;
        "
    >

        <div class="sidebar-icon" style="background:#fecaca;">
            🚪
        </div>

        <span>Logout</span>

    </button>

</form>
</div>