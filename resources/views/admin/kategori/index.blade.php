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

/* WRAPPER */
.admin-wrapper{
    margin-left:290px;
    padding:35px;
    min-height:100vh;
}

/* TOP CARD */
.top-card{
    background:rgba(255,255,255,0.92);
    backdrop-filter:blur(10px);
    border-radius:35px;
    padding:35px;
    box-shadow:0 10px 40px rgba(0,0,0,0.08);
    border:1px solid #ffd6e7;
    margin-bottom:30px;
    animation:fadeUp 0.5s ease;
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

/* ADD BUTTON */
.add-btn{
    display:inline-block;
    margin-bottom:20px;
    padding:14px 22px;
    background:linear-gradient(135deg,#ff9ecf,#ff69b4);
    color:white;
    border-radius:18px;
    text-decoration:none;
    font-weight:700;
    box-shadow:0 10px 20px rgba(255,105,180,0.25);
    transition:0.3s;
}

.add-btn:hover{
    transform:translateY(-3px);
}

/* STATS */
.stats-card{
    background:linear-gradient(135deg,#ff9ecf,#ff69b4);
    color:white;
    padding:30px;
    border-radius:30px;
    margin-bottom:30px;
    box-shadow:0 10px 30px rgba(255,105,180,0.25);
}

.stats-card h1{
    font-size:55px;
    margin-top:10px;
    font-weight:800;
}

/* TABLE */
.table-card{
    background:white;
    border-radius:35px;
    padding:30px;
    box-shadow:0 10px 30px rgba(0,0,0,0.07);
    overflow-x:auto;
}

.table-title{
    font-size:28px;
    font-weight:800;
    margin-bottom:25px;
    color:#111827;
}

table{
    width:100%;
    border-collapse:collapse;
}

th{
    background:#fff1f7;
    color:#ff4fa3;
    padding:18px;
    text-transform:uppercase;
    font-size:14px;
}

td{
    padding:18px;
    border-top:1px solid #f3f4f6;
}

tr:hover{
    background:#fff7fb;
}

/* BUTTON */
.action-btn{
    padding:8px 14px;
    border-radius:12px;
    font-size:13px;
    font-weight:700;
    text-decoration:none;
    margin-right:5px;
    display:inline-block;
    border:none;
    cursor:pointer;
    transition:0.3s;
}

.action-btn:hover{
    transform:translateY(-2px);
}

.edit{
    background:#38bdf8;
    color:white;
}

.delete{
    background:#ef4444;
    color:white;
}

/* EMPTY */
.empty-text{
    text-align:center;
    color:#9ca3af;
    padding:30px;
    font-weight:600;
}

/* DELETE ALERT */
.delete-alert{
    position:fixed;
    top:0;
    left:0;
    width:100%;
    height:100%;
    background:rgba(255,255,255,0.65);
    backdrop-filter:blur(6px);
    display:none;
    justify-content:center;
    align-items:center;
    z-index:99999;
}

.delete-box{
    background:white;
    width:350px;
    padding:35px;
    border-radius:30px;
    text-align:center;
    box-shadow:0 10px 40px rgba(0,0,0,0.1);
    animation:popup 0.4s ease;
}

.delete-icon{
    font-size:60px;
}

.delete-title{
    margin-top:15px;
    font-size:24px;
    font-weight:800;
    color:#111827;
}

.delete-text{
    margin-top:10px;
    color:#6b7280;
    line-height:1.6;
}

.delete-action{
    margin-top:25px;
    display:flex;
    justify-content:center;
    gap:15px;
}

.btn-cancel{
    background:#f3f4f6;
    color:#374151;
    border:none;
    padding:12px 18px;
    border-radius:14px;
    font-weight:700;
    cursor:pointer;
}

.btn-delete{
    background:#ef4444;
    color:white;
    border:none;
    padding:12px 18px;
    border-radius:14px;
    font-weight:700;
    cursor:pointer;
}

/* ANIMATION */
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

@keyframes fadeUp{
    from{
        transform:translateY(20px);
        opacity:0;
    }
    to{
        transform:translateY(0);
        opacity:1;
    }
}

/* MOBILE */
@media(max-width:768px){

    .admin-wrapper{
        margin-left:0;
        padding:20px;
    }

    .top-title{
        font-size:32px;
    }

}

</style>

@include('layouts.admin-sidebar')

{{-- DELETE ALERT --}}
<div id="deleteAlert" class="delete-alert">

    <div class="delete-box">

        <div class="delete-icon">
            🗑️
        </div>

        <div class="delete-title">
            Hapus Kategori?
        </div>

        <div class="delete-text">
            Data kategori yang dihapus tidak bisa dikembalikan lagi.
        </div>

        <div class="delete-action">

            <button class="btn-cancel"
                    onclick="closeDeleteAlert()">
                Batal
            </button>

            <button class="btn-delete"
                    onclick="submitDelete()">
                Ya, Hapus
            </button>

        </div>

    </div>

</div>

<div class="admin-wrapper">

    {{-- TOP --}}
    <div class="top-card">

        <div class="top-title">
            📂 Data Kategori
        </div>

        <div class="top-sub">
            Daftar kategori produk di toko kamu ✨
        </div>

    </div>

    {{-- ADD BUTTON --}}
    <a href="{{ route('admin.kategori.create') }}"
       class="add-btn">
       ➕ Tambah Kategori
    </a>

    {{-- STATS --}}
    <div class="stats-card">

        <div>Total Kategori</div>

        <h1>{{ count($kategori) }}</h1>

    </div>

    {{-- TABLE --}}
    <div class="table-card">

        <div class="table-title">
            📁 List Kategori
        </div>

        <table>

            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama Kategori</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>

                @forelse($kategori as $item)

                <tr>

                    <td>{{ $item->id_kategori }}</td>

                    <td>
                        {{ $item->nama_kategori }}
                    </td>

                    <td>

                        {{-- EDIT --}}
                        <a href="{{ route('admin.kategori.edit', $item->id_kategori) }}"
                           class="action-btn edit">
                            ✏️ Edit
                        </a>

                        {{-- DELETE --}}
                        <form action="{{ route('admin.kategori.delete', $item->id_kategori) }}"
                              method="POST"
                              style="display:inline;"
                              class="delete-form">

                            @csrf
                            @method('DELETE')

                            <button type="button"
                                    class="action-btn delete"
                                    onclick="openDeleteAlert(this)">
                                🗑️ Hapus
                            </button>

                        </form>

                    </td>

                </tr>

                @empty

                <tr>
                    <td colspan="3" class="empty-text">
                        Belum ada kategori 😢
                    </td>
                </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

<script>

let selectedForm = null;

function openDeleteAlert(button){

    selectedForm = button.closest('.delete-form');

    document.getElementById('deleteAlert').style.display = 'flex';
}

function closeDeleteAlert(){

    document.getElementById('deleteAlert').style.display = 'none';
}

function submitDelete(){

    if(selectedForm){
        selectedForm.submit();
    }
}

</script>

</x-app-layout>