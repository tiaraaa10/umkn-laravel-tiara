<x-app-layout>

    {{-- HILANGKAN NAVBAR --}}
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
            font-family: 'Poppins', sans-serif;
        }

        .admin-wrapper{
            margin-left: 290px;
            padding: 35px;
            min-height: 100vh;
        }

        .top-card{
            background: rgba(255,255,255,0.78);
            backdrop-filter: blur(12px);
            border-radius: 35px;
            padding: 35px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.08);
            border: 1px solid #ffd6e7;
            margin-bottom: 35px;
        }

        .top-label{
            color:#ff4fa3;
            font-size:14px;
            font-weight:700;
            letter-spacing:4px;
            text-transform:uppercase;
        }

        .top-title{
            font-size:42px;
            font-weight:800;
            color:#1f2937;
            margin-top:12px;
        }

        .top-sub{
            margin-top:12px;
            color:#6b7280;
            font-size:17px;
            line-height:1.7;
        }

        .top-box{
            width:110px;
            height:110px;
            border-radius:30px;
            background: linear-gradient(135deg,#ff69b4,#38bdf8);
            display:flex;
            align-items:center;
            justify-content:center;
            font-size:50px;
            color:white;
            box-shadow:0 15px 30px rgba(255,105,180,0.25);
        }

        .form-card{
            background: rgba(255,255,255,0.92);
            border-radius:35px;
            padding:40px;
            border:1px solid #d9f1ff;
            box-shadow:0 10px 35px rgba(0,0,0,0.07);
        }

        .grid-form{
            display:grid;
            grid-template-columns:repeat(auto-fit,minmax(280px,1fr));
            gap:28px;
        }

        .input-group label{
            display:block;
            margin-bottom:12px;
            font-weight:700;
            color:#374151;
        }

        .pink-input,
        .blue-input,
        .textarea-input,
        select{
            width:100%;
            border:none;
            outline:none;
            border-radius:22px;
            padding:18px 22px;
            font-size:15px;
            transition:0.3s;
        }

        .pink-input{
            background:#fff1f7;
            border:2px solid #ffd4e7;
        }

        .blue-input{
            background:#eef9ff;
            border:2px solid #cdefff;
        }

        select{
            background:#eef9ff;
            border:2px solid #cdefff;
        }

        .textarea-input{
            background:#fff1f7;
            border:2px solid #ffd4e7;
            resize:none;
            min-height:180px;
        }

        .file-input{
            width:100%;
            background:#eef9ff;
            border:2px solid #cdefff;
            border-radius:22px;
            padding:14px;
        }

        .file-input::file-selector-button{
            border:none;
            background:linear-gradient(135deg,#ff69b4,#38bdf8);
            color:white;
            padding:12px 18px;
            border-radius:14px;
            margin-right:15px;
            font-weight:700;
            cursor:pointer;
        }

        .button-wrap{
            display:flex;
            gap:18px;
            margin-top:35px;
            flex-wrap:wrap;
        }

        .btn-save{
            background:linear-gradient(135deg,#ff69b4,#38bdf8);
            color:white;
            padding:16px 30px;
            border:none;
            border-radius:20px;
            font-weight:700;
            font-size:16px;
            cursor:pointer;
        }

        .btn-back{
            background:#f3f4f6;
            color:#374151;
            padding:16px 30px;
            border-radius:20px;
            font-weight:700;
            text-decoration:none;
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
                Menyimpan Produk...
            </div>

            <div class="loading-text">
                Mohon tunggu sebentar ✨
            </div>

        </div>

    </div>

    <div class="admin-wrapper">

        {{-- HEADER --}}
        <div class="top-card">

            <div style="display:flex;justify-content:space-between;align-items:center;gap:25px;flex-wrap:wrap;">

                <div>

                    <div class="top-label">
                        Paddy Play Store
                    </div>

                    <div class="top-title">
                        ➕ Tambah Produk
                    </div>

                    <div class="top-sub">
                        Tambahkan produk baru ✨
                    </div>

                </div>

                <div class="top-box">📦</div>

            </div>

        </div>

        {{-- FORM --}}
        <div class="form-card">

            <form action="{{ route('admin.product.store') }}"
                  method="POST"
                  enctype="multipart/form-data"
                  onsubmit="showLoading()">

                @csrf

                <div class="grid-form">

                    <div class="input-group">
                        <label>Nama Produk</label>
                        <input type="text" name="nama" class="pink-input" required>
                    </div>

                    <div class="input-group">
                        <label>Harga</label>
                        <input type="number" name="harga" class="blue-input" required>
                    </div>

                    <div class="input-group">
                        <label>Stok</label>
                        <input type="number" name="stok" class="pink-input" required>
                    </div>

                    <div class="input-group">
                        <label>Kategori</label>

                        <select name="id_kategori" required>

                            <option value="">-- Pilih Kategori --</option>

                            @foreach($kategori as $item)
                                <option value="{{ $item->id_kategori }}">
                                    {{ $item->nama_kategori }}
                                </option>
                            @endforeach

                        </select>

                    </div>

                    <div class="input-group">
                        <label>Foto</label>
                        <input type="file" name="foto" class="file-input" required>
                    </div>

                </div>

                <div class="input-group" style="margin-top:28px;">
                    <label>Deskripsi</label>
                    <textarea name="deskripsi" class="textarea-input" required></textarea>
                </div>

                <div class="button-wrap">

                    <button type="submit" class="btn-save">
                        💾 Simpan Produk
                    </button>

                    <a href="{{ route('admin.product.index') }}" class="btn-back">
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