{{-- resources/views/admin/product/index.blade.php --}}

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

.top-section{
    display:flex;
    justify-content:space-between;
    align-items:center;
    flex-wrap:wrap;
    gap:20px;
    margin-bottom:30px;
}

.title-box h1{
    font-size:40px;
    font-weight:800;
    color:#111827;
}

.title-box p{
    color:#6b7280;
    margin-top:10px;
    font-size:16px;
}

.add-btn{
    background:linear-gradient(135deg,#ff69b4,#38bdf8);
    color:white;
    padding:16px 28px;
    border-radius:18px;
    text-decoration:none;
    font-weight:bold;
    box-shadow:0 10px 25px rgba(255,105,180,0.25);
    transition:0.3s;
}

.add-btn:hover{
    transform:translateY(-4px);
}

.table-card{
    background:rgba(255,255,255,0.88);
    backdrop-filter:blur(10px);
    border-radius:35px;
    padding:30px;
    box-shadow:0 10px 40px rgba(0,0,0,0.07);
    overflow-x:auto;
}

table{
    width:100%;
    border-collapse:collapse;
}

thead{
    background:#fdf2f8;
}

th{
    padding:18px;
    font-size:15px;
    color:#374151;
    font-weight:700;
}

td{
    padding:20px 18px;
    border-bottom:1px solid #f3f4f6;
    vertical-align:top;
}

tr:hover{
    background:#fff7fb;
}

.product-img{
    width:80px;
    height:80px;
    object-fit:cover;
    border-radius:18px;
}

.product-name{
    font-weight:700;
    color:#111827;
}

.price{
    color:#ec4899;
    font-weight:700;
}

.stock{
    background:#dbeafe;
    color:#1d4ed8;
    padding:6px 12px;
    border-radius:999px;
    font-weight:bold;
    font-size:13px;
}

.action-box{
    display:flex;
    gap:10px;
}

.edit-btn{
    background:#facc15;
    color:#111827;
    padding:8px 14px;
    border-radius:10px;
    text-decoration:none;
    font-weight:700;
}

.delete-btn{
    background:#ef4444;
    color:white;
    padding:8px 14px;
    border:none;
    border-radius:10px;
    font-weight:700;
    cursor:pointer;
}

.empty-box{
    text-align:center;
    padding:40px;
    color:#9ca3af;
    font-weight:600;
}

/* DELETE ALERT */
.delete-alert{
    position:fixed;
    top:0;
    left:0;
    width:100%;
    height:100%;
    background:rgba(0,0,0,0.35);
    backdrop-filter:blur(5px);
    display:none;
    justify-content:center;
    align-items:center;
    z-index:99999;
}

.delete-box{
    width:360px;
    background:white;
    border-radius:30px;
    padding:35px;
    text-align:center;
    animation:popup 0.3s ease;
    box-shadow:0 15px 40px rgba(0,0,0,0.15);
}

.delete-icon{
    font-size:60px;
    margin-bottom:15px;
}

.delete-title{
    font-size:28px;
    font-weight:800;
    color:#111827;
}

.delete-text{
    margin-top:10px;
    color:#6b7280;
    line-height:1.6;
}

.delete-buttons{
    display:flex;
    gap:15px;
    margin-top:30px;
}

.cancel-btn{
    flex:1;
    border:none;
    background:#f3f4f6;
    color:#374151;
    padding:14px;
    border-radius:16px;
    font-weight:700;
    cursor:pointer;
}

.confirm-btn{
    flex:1;
    border:none;
    background:linear-gradient(135deg,#ff4d6d,#ef4444);
    color:white;
    padding:14px;
    border-radius:16px;
    font-weight:700;
    cursor:pointer;
}

@keyframes popup{
    from{
        transform:scale(0.7);
        opacity:0;
    }
    to{
        transform:scale(1);
        opacity:1;
    }
}
</style>

<div class="admin-wrapper">

    {{-- HEADER --}}
    <div class="top-section">

        <div class="title-box">
            <h1>📦 Data Produk</h1>
            <p>Kelola semua produk Paddy Play Store ✨</p>
        </div>

    </div>

    {{-- TABLE --}}
    <div class="table-card">

        <table>

            <thead>
                <tr>
                    <th>No</th>
                    <th>Foto</th>
                    <th>Nama</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th>Kategori</th>
                    <th>Deskripsi</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>

                @forelse($products as $item)

                <tr>

                    <td>{{ $loop->iteration }}</td>

                    {{-- FOTO --}}
                    <td>
                        <img src="{{ asset('images/' . $item->foto) }}"
                             class="product-img">
                    </td>

                    {{-- NAMA --}}
                    <td>
                        <div class="product-name">
                            {{ $item->nama }}
                        </div>
                    </td>

                    {{-- HARGA --}}
                    <td>
                        <div class="price">
                            Rp {{ number_format($item->harga) }}
                        </div>
                    </td>

                    {{-- STOK --}}
                    <td>
                        <span class="stock">
                            {{ $item->stok }}
                        </span>
                    </td>

                    {{-- KATEGORI --}}
                    <td>
                        {{ $item->kategori->nama_kategori ?? '-' }}
                    </td>

                    {{-- DESKRIPSI --}}
                    <td style="max-width:250px;">
                        {{ \Illuminate\Support\Str::limit($item->deskripsi, 80) }}
                    </td>

                    {{-- ACTION --}}
                    <td>

                        <div class="action-box">

                            <a href="{{ route('admin.product.edit', $item->id) }}"
                               class="edit-btn">
                               ✏️
                            </a>

                            <form action="{{ route('admin.product.delete', $item->id) }}"
                                  method="POST"
                                  onsubmit="showDeleteAlert(event, this)">

                                @csrf
                                @method('DELETE')

                                <button class="delete-btn">
                                    🗑️
                                </button>

                            </form>

                        </div>

                    </td>

                </tr>

                @empty

                <tr>
                    <td colspan="8" class="empty-box">
                        Belum ada produk 😢
                    </td>
                </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

{{-- DELETE ALERT --}}
<div id="deleteAlert" class="delete-alert">

    <div class="delete-box">

        <div class="delete-icon">
            🗑️
        </div>

        <div class="delete-title">
            Hapus Produk?
        </div>

        <div class="delete-text">
            Produk yang dihapus tidak bisa dikembalikan lagi.
        </div>

        <div class="delete-buttons">

            <button onclick="closeDeleteAlert()" class="cancel-btn">
                Batal
            </button>

            <button onclick="confirmDelete()" class="confirm-btn">
                Ya, Hapus
            </button>

        </div>

    </div>

</div>

<script>

    let deleteForm = null;

    function showDeleteAlert(event, form){

        event.preventDefault();

        deleteForm = form;

        document.getElementById('deleteAlert').style.display = 'flex';
    }

    function closeDeleteAlert(){

        document.getElementById('deleteAlert').style.display = 'none';
    }

    function confirmDelete(){

        document.querySelector('.confirm-btn').innerHTML = 'Menghapus...';

        deleteForm.submit();
    }

</script>