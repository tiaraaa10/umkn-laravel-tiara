<x-app-layout>

<style>

body{
    background:#f3f4f6;
}

.edit-wrapper{
    max-width:1200px;
    margin:auto;
    padding:40px 20px;
}

.edit-card{
    background:#f7f7f7;
    border-radius:40px;
    padding:30px;
    box-shadow:
        0 25px 60px rgba(0,0,0,0.06),
        inset 0 1px 0 rgba(255,255,255,0.7);
}

.edit-container{
    background:white;
    border-radius:35px;
    overflow:hidden;
    box-shadow:0 10px 35px rgba(0,0,0,0.05);
    border:1px solid rgba(0,0,0,0.04);
}

.edit-header{
    padding:50px;
    background:linear-gradient(135deg,#ec4899,#db2777,#7c3aed);
    color:white;
    position:relative;
    overflow:hidden;
}

.edit-header::before{
    content:'';
    position:absolute;
    width:300px;
    height:300px;
    border-radius:999px;
    background:rgba(255,255,255,.08);
    top:-120px;
    right:-80px;
}

.edit-title{
    font-size:44px;
    font-weight:900;
    line-height:1;
    margin:0;
    text-shadow:0 4px 15px rgba(0,0,0,.2);
    position:relative;
    z-index:2;
}

.edit-subtitle{
    margin-top:14px;
    font-size:13px;
    letter-spacing:3px;
    text-transform:uppercase;
    color:#ffe4e6;
    font-weight:800;
    position:relative;
    z-index:2;
}

.edit-body{
    padding:50px;
}

.success-alert{
    margin-bottom:25px;
    background:linear-gradient(135deg,#22c55e,#16a34a);
    color:white;
    padding:18px 24px;
    border-radius:22px;
    font-weight:800;
    box-shadow:0 15px 35px rgba(34,197,94,.2);
}

.profile-preview{
    text-align:center;
    margin-bottom:45px;
}

.profile-preview img{
    width:120px;
    height:120px;
    border-radius:999px;
    object-fit:cover;
    border:5px solid white;
    box-shadow:
        0 15px 40px rgba(236,72,153,.25),
        0 0 0 8px #fce7f3;
}

.upload-box{
    margin-top:20px;
}

.upload-box input{
    background:#f3f4f6;
    padding:14px;
    border-radius:16px;
    width:260px;
    font-size:13px;
    font-weight:700;
}

.form-grid{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:25px;
}

.form-group{
    margin-bottom:28px;
}

.form-group.full{
    grid-column:1 / -1;
}

.form-label{
    display:block;
    margin-bottom:12px;
    color:#db2777;
    font-size:11px;
    font-weight:900;
    text-transform:uppercase;
    letter-spacing:3px;
}

.form-input,
.form-textarea{
    width:100%;
    border:none;
    background:#f9fafb;
    padding:20px 24px;
    border-radius:24px;
    font-size:15px;
    font-weight:700;
    color:#111827;
    transition:.3s;
    box-shadow:inset 0 0 0 2px transparent;
}

.form-input:focus,
.form-textarea:focus{
    outline:none;
    background:white;
    box-shadow:
        inset 0 0 0 2px #ec4899,
        0 10px 25px rgba(236,72,153,.12);
}

.form-textarea{
    min-height:160px;
    resize:none;
}

.save-btn{
    margin-top:15px;
    border:none;
    padding:20px 35px;
    border-radius:24px;
    background:linear-gradient(135deg,#ec4899,#db2777,#7c3aed);
    color:white;
    font-size:13px;
    font-weight:900;
    letter-spacing:2px;
    text-transform:uppercase;
    cursor:pointer;
    box-shadow:
        0 18px 40px rgba(219,39,119,.25),
        inset 0 1px 0 rgba(255,255,255,.25);
    transition:.35s ease;
}

.save-btn:hover{
    transform:translateY(-4px);
    box-shadow:
        0 25px 45px rgba(219,39,119,.35),
        inset 0 1px 0 rgba(255,255,255,.35);
}

@media(max-width:768px){

    .edit-body{
        padding:30px 22px;
    }

    .edit-header{
        padding:35px 25px;
    }

    .edit-title{
        font-size:32px;
    }

    .form-grid{
        grid-template-columns:1fr;
        gap:0;
    }

    .upload-box input{
        width:100%;
    }
}

</style>

<div class="edit-wrapper">

    {{-- SUCCESS --}}
    @if (session('status') === 'profile-updated')
        <div class="success-alert">
            ✅ Profil berhasil diperbarui
        </div>
    @endif

    <div class="edit-card">

        <div class="edit-container">

            {{-- HEADER --}}
            <div class="edit-header">

                <h1 class="edit-title">
                    ✨ Edit Profile
                </h1>

                <p class="edit-subtitle">
                    Update informasi akun kamu
                </p>

            </div>

            {{-- FORM --}}
            <div class="edit-body">

                <form method="post" action="{{ route('profile.update') }}" enctype="multipart/form-data">
                    @csrf
                    @method('patch')

                    {{-- FOTO --}}
                    <div class="profile-preview">

                        <img
                            src="{{ auth()->user()->foto
                                ? asset(auth()->user()->foto)
                                : 'https://ui-avatars.com/api/?name='.auth()->user()->nama.'&background=be185d&color=fff' }}">

                        <div class="upload-box">
                            <input type="file" name="foto">
                        </div>

                    </div>

                    <div class="form-grid">

                        {{-- NAMA --}}
                        <div class="form-group">

                            <label class="form-label">
                                Nama Lengkap
                            </label>

                            <input type="text"
                                name="name"
                                value="{{ old('name', auth()->user()->nama) }}"
                                class="form-input">

                        </div>

                        {{-- USERNAME --}}
                        <div class="form-group">

                            <label class="form-label">
                                Username
                            </label>

                            <input type="text"
                                name="username"
                                value="{{ old('username', auth()->user()->username) }}"
                                class="form-input">

                        </div>

                        {{-- EMAIL --}}
                        <div class="form-group">

                            <label class="form-label">
                                Email
                            </label>

                            <input type="email"
                                name="email"
                                value="{{ old('email', auth()->user()->email) }}"
                                class="form-input">

                        </div>

                        {{-- NO HP --}}
                        <div class="form-group">

                            <label class="form-label">
                                Nomor WhatsApp
                            </label>

                            <input type="text"
                                name="no_hp"
                                value="{{ old('no_hp', auth()->user()->hp) }}"
                                class="form-input">

                        </div>

                        {{-- ALAMAT --}}
                        <div class="form-group full">

                            <label class="form-label">
                                Alamat Pengiriman
                            </label>

                            <textarea name="alamat"
                                class="form-textarea">{{ old('alamat', auth()->user()->alamat) }}</textarea>

                        </div>

                        {{-- PASSWORD --}}
                        <div class="form-group">

                            <label class="form-label">
                                Password Baru
                            </label>

                            <input type="password"
                                name="password"
                                class="form-input">

                        </div>

                        {{-- CONFIRM --}}
                        <div class="form-group">

                            <label class="form-label">
                                Konfirmasi Password
                            </label>

                            <input type="password"
                                name="password_confirmation"
                                class="form-input">

                        </div>

                    </div>

                    {{-- BUTTON --}}
                    <button type="submit" class="save-btn">

                        💾 Simpan Perubahan

                    </button>

                </form>

            </div>

        </div>

    </div>

</div>

</x-app-layout>