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

/* CARD */
.form-card{
    background:rgba(255,255,255,0.92);
    backdrop-filter:blur(10px);
    border-radius:35px;
    padding:40px;
    box-shadow:0 10px 40px rgba(0,0,0,0.08);
    border:1px solid #ffd6e7;
    animation:fadeUp 0.5s ease;
}

/* TITLE */
.title{
    font-size:38px;
    font-weight:800;
    margin-bottom:10px;
    color:#111827;
}

.sub-title{
    color:#6b7280;
    margin-bottom:30px;
    font-size:15px;
}

/* INPUT */
.input-box{
    margin-bottom:25px;
}

.input-box label{
    display:block;
    margin-bottom:10px;
    font-weight:700;
    color:#374151;
}

input{
    width:100%;
    padding:18px 20px;
    border-radius:20px;
    border:2px solid #ffd6e7;
    background:#fff1f7;
    font-size:16px;
    outline:none;
    transition:0.3s;
}

input:focus{
    border-color:#ff69b4;
    background:white;
    box-shadow:0 0 0 5px rgba(255,105,180,0.12);
}

/* BUTTON */
button{
    background:linear-gradient(135deg,#ff9ecf,#ff69b4);
    color:white;
    border:none;
    padding:16px 26px;
    border-radius:18px;
    font-weight:800;
    cursor:pointer;
    transition:0.3s;
    font-size:15px;
    box-shadow:0 10px 20px rgba(255,105,180,0.25);
}

button:hover{
    transform:translateY(-3px);
    opacity:0.95;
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
    margin-top:20px;
    font-size:22px;
    font-weight:800;
    color:#111827;
}

.loading-text{
    margin-top:8px;
    color:#6b7280;
}

/* ANIMATION */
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

    .form-card{
        padding:25px;
    }

    .title{
        font-size:30px;
    }

}

</style>

@include('layouts.admin-sidebar')

{{-- LOADING ALERT --}}
<div id="loadingAlert" class="loading-alert">

    <div class="loading-box">

        <div class="spinner"></div>

        <div class="loading-title">
            Menyimpan Kategori...
        </div>

        <div class="loading-text">
            Mohon tunggu sebentar ✨
        </div>

    </div>

</div>

<div class="admin-wrapper">

    <div class="form-card">

        <div class="title">
            ➕ Tambah Kategori
        </div>

        <div class="sub-title">
            Tambahkan kategori baru untuk produk Paddy Store 💖
        </div>

        <form method="POST"
              action="{{ route('admin.kategori.store') }}"
              onsubmit="showLoading()">

            @csrf

            <div class="input-box">

                <label>Nama Kategori</label>

                <input type="text"
                       name="nama_kategori"
                       placeholder="Masukkan nama kategori..."
                       required>

            </div>

            <button type="submit">
                💾 Simpan Kategori
            </button>

        </form>

    </div>

</div>

<script>

function showLoading(){
    document.getElementById('loadingAlert').style.display = 'flex';
}

</script>

</x-app-layout>