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

.card{
    background:white;
    border-radius:35px;
    padding:35px;
    box-shadow:0 10px 40px rgba(0,0,0,0.08);
    border:1px solid #ffd6e7;
}

.title{
    font-size:35px;
    font-weight:800;
    margin-bottom:20px;
    color:#111827;
}

label{
    font-weight:700;
    color:#374151;
}

input{
    width:100%;
    padding:16px;
    border-radius:18px;
    border:2px solid #ffd6e7;
    margin-top:10px;
    margin-bottom:20px;
    background:#fff7fb;
    outline:none;
    transition:0.3s;
    font-size:15px;
}

input:focus{
    border-color:#ff69b4;
    background:white;
    box-shadow:0 0 0 4px rgba(255,105,180,0.15);
}

button{
    margin-top:10px;
    padding:14px 24px;
    background:linear-gradient(135deg,#ff69b4,#ff9acb);
    color:white;
    border:none;
    border-radius:16px;
    font-weight:700;
    cursor:pointer;
    transition:0.3s;
    box-shadow:0 10px 25px rgba(255,105,180,0.25);
}

button:hover{
    transform:translateY(-3px);
}

.back{
    display:inline-block;
    margin-top:20px;
    color:#6b7280;
    text-decoration:none;
    font-weight:600;
}

/* ALERT LOADING */
.loading-alert{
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

.loading-box{
    background:white;
    padding:35px;
    border-radius:30px;
    text-align:center;
    width:320px;
    box-shadow:0 10px 40px rgba(0,0,0,0.1);
    animation:popup 0.4s ease;
}

.spinner{
    width:65px;
    height:65px;
    border:6px solid #ffe4ef;
    border-top:6px solid #ff69b4;
    border-radius:50%;
    margin:auto;
    animation:spin 1s linear infinite;
}

.loading-title{
    margin-top:22px;
    font-size:24px;
    font-weight:800;
    color:#111827;
}

.loading-text{
    margin-top:8px;
    color:#6b7280;
}

@keyframes spin{
    100%{
        transform:rotate(360deg);
    }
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

@media(max-width:768px){
    .admin-wrapper{
        margin-left:0;
    }
}
</style>

@include('layouts.admin-sidebar')

{{-- LOADING ALERT --}}
<div id="loadingAlert" class="loading-alert">

    <div class="loading-box">

        <div class="spinner"></div>

        <div class="loading-title">
            Mengupdate Kategori...
        </div>

        <div class="loading-text">
            Mohon tunggu sebentar ✨
        </div>

    </div>

</div>

<div class="admin-wrapper">

    <div class="card">

        <div class="title">
            ✏️ Edit Kategori
        </div>

        <form action="{{ route('admin.kategori.update', $kategori->id_kategori) }}"
              method="POST"
              onsubmit="showLoading()">

            @csrf
            @method('PUT')

            <label>Nama Kategori</label>

            <input type="text"
                   name="nama_kategori"
                   value="{{ $kategori->nama_kategori }}"
                   required>

            <button type="submit">
                💾 Update Kategori
            </button>

        </form>

        <a href="{{ route('admin.kategori') }}" class="back">
            ← Kembali
        </a>

    </div>

</div>

<script>

function showLoading(){
    document.getElementById('loadingAlert').style.display = 'flex';
}

</script>

</x-app-layout>