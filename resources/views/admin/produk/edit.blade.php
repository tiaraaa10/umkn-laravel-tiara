<x-app-layout>

@include('layouts.admin-sidebar')

{{-- LOADING ALERT --}}
<div id="loadingAlert" class="loading-alert">

    <div class="loading-box">

        <div class="spinner"></div>

        <div class="loading-title">
            Mengupdate Produk...
        </div>

        <div class="loading-text">
            Mohon tunggu sebentar ✨
        </div>

    </div>

</div>

<style>

body{
    background: linear-gradient(to bottom right,#ffe4ef,#ffffff,#dff4ff);
    font-family:'Poppins',sans-serif;
}

/* HIDE NAV BAWAH BREEZE / LARAVEL DEFAULT */
nav{
    display:none !important;
}

main{
    padding:0 !important;
    margin:0 !important;
}

.admin-wrapper{
    margin-left:290px;
    padding:35px;
    min-height:100vh;
}

/* HEADER */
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

/* FORM CARD */
.form-card{
    background:white;
    border-radius:35px;
    padding:35px;
    box-shadow:0 10px 40px rgba(0,0,0,0.07);
}

/* INPUT */
input, textarea, select{
    width:100%;
    border-radius:20px;
    padding:14px 18px;
    border:1px solid #e5e7eb;
    outline:none;
    transition:0.2s;
    background:#fafafa;
}

input:focus, textarea:focus, select:focus{
    border-color:#ec4899;
    box-shadow:0 0 0 3px rgba(236,72,153,0.15);
    background:white;
}

label{
    font-weight:700;
    color:#374151;
    margin-bottom:10px;
    display:block;
}

/* GRID */
.grid-2{
    display:grid;
    grid-template-columns:repeat(2,1fr);
    gap:25px;
}

@media(max-width:768px){
    .grid-2{
        grid-template-columns:1fr;
    }
}

/* BUTTON */
.btn{
    padding:14px 22px;
    border-radius:18px;
    font-weight:700;
    text-decoration:none;
    display:inline-block;
    transition:0.3s;
    border:none;
    cursor:pointer;
}

.btn-save{
    background:linear-gradient(135deg,#ec4899,#38bdf8);
    color:white;
}

.btn-save:hover{
    transform:translateY(-3px);
}

.btn-back{
    background:#e5e7eb;
    color:#374151;
}

.btn-back:hover{
    background:#d1d5db;
}

/* IMAGE */
.preview-img{
    width:180px;
    height:180px;
    object-fit:cover;
    border-radius:25px;
    margin-top:10px;
    border:4px solid white;
    box-shadow:0 10px 25px rgba(0,0,0,0.08);
}

/* LOADING ALERT */
.loading-alert{
    position:fixed;
    top:0;
    left:0;
    width:100%;
    height:100%;
    background:rgba(255,255,255,0.6);
    backdrop-filter:blur(6px);
    display:none;
    justify-content:center;
    align-items:center;
    z-index:99999;
}

.loading-box{
    background:white;
    padding:35px;
    border-radius:30px;
    text-align:center;
    box-shadow:0 10px 40px rgba(0,0,0,0.1);
    width:320px;
    animation:popUp 0.4s ease;
}

.spinner{
    width:65px;
    height:65px;
    border:6px solid #fce7f3;
    border-top:6px solid #ff69b4;
    border-radius:50%;
    margin:auto;
    animation:spin 1s linear infinite;
}

.loading-title{
    margin-top:22px;
    font-size:22px;
    font-weight:800;
    color:#111827;
}

.loading-text{
    margin-top:8px;
    color:#6b7280;
    font-size:15px;
}

@keyframes spin{
    100%{
        transform:rotate(360deg);
    }
}

@keyframes popUp{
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
    <div class="top-card">

        <div class="top-title">
            ✏️ Edit Produk
        </div>

        <div class="top-sub">
            Update data produk kamu dengan mudah ✨
        </div>

    </div>

    {{-- FORM --}}
    <div class="form-card">

        <form action="{{ route('admin.product.update', $product->id) }}"
              method="POST"
              enctype="multipart/form-data"
              onsubmit="showLoading()">

            @csrf
            @method('PUT')

            <div class="grid-2">

                {{-- NAMA --}}
                <div>
                    <label>Nama Produk</label>
                    <input type="text" name="nama" value="{{ $product->nama }}">
                </div>

                {{-- HARGA --}}
                <div>
                    <label>Harga</label>
                    <input type="number" name="harga" value="{{ $product->harga }}">
                </div>

                {{-- STOK --}}
                <div>
                    <label>Stok</label>
                    <input type="number" name="stok" value="{{ $product->stok }}">
                </div>

                {{-- KATEGORI --}}
                <div>
                    <label>Kategori</label>
                    <select name="id_kategori">

                        @foreach($kategori as $item)
                            <option value="{{ $item->id_kategori }}"
                                {{ $product->id_kategori == $item->id_kategori ? 'selected' : '' }}>
                                {{ $item->nama_kategori }}
                            </option>
                        @endforeach

                    </select>
                </div>

            </div>

            {{-- DESKRIPSI --}}
            <div style="margin-top:25px;">
                <label>Deskripsi</label>
                <textarea name="deskripsi" rows="5">{{ $product->deskripsi }}</textarea>
            </div>

            {{-- FOTO --}}
            <div style="margin-top:25px;">
                <label>Foto Baru</label>
                <input type="file" name="foto">
            </div>

            {{-- FOTO LAMA --}}
            <div style="margin-top:25px;">
                <label>Foto Saat Ini</label>
                <img src="{{ asset('images/' . $product->foto) }}"
                     class="preview-img">
            </div>

            {{-- BUTTON --}}
            <div style="margin-top:30px; display:flex; gap:15px;">

                <button type="submit" class="btn btn-save">
                    💾 Update Produk
                </button>

                <a href="{{ route('admin.product.index') }}" class="btn btn-back">
                    Kembali
                </a>

            </div>

        </form>

    </div>

</div>

<script>

function showLoading(){
    document.getElementById('loadingAlert').style.display = 'flex';
}

</script>

</x-app-layout>