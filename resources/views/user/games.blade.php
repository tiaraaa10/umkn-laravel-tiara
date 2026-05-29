<x-app-layout>
    <section class="py-5 text-center bg-white border-bottom shadow-sm">
        <div class="container py-lg-4">
            <h1 class="display-5 fw-bold text-dark">🎮 Game Vouchers</h1>
            <p class="lead text-muted mx-auto" style="max-width: 600px;">
                Top up game favoritmu dengan harga terbaik.
            </p>
        </div>
    </section>

    <section id="koleksi" class="py-5">
        <div class="container">
            <div class="row g-4">
                @forelse($products as $p)
                <div class="col-lg-3 col-md-4 col-6">
                    <div class="card border-0 shadow-sm h-100 rounded-4 overflow-hidden">
                        {{-- Gambar Produk --}}
                        <div style="height: 200px; background: #f1f1f1; overflow: hidden;">
                            <img src="{{ asset('images/' . ($p->foto ?? 'default.jpg')) }}" 
                                 class="w-100 h-100" 
                                 style="object-fit: cover;" 
                                 alt="{{ $p->nama }}">
                        </div>

                        {{-- Info Produk --}}
                        <div class="card-body text-center d-flex flex-column">
                            <h5 class="card-title fs-6 fw-bold text-truncate mb-1">{{ $p->nama }}</h5>
                            <p class="text-danger fw-bold mb-3">
                                Rp {{ number_format($p->harga, 0, ',', '.') }}
                            </p>
                            <a href="{{ url('produk/' . $p->id) }}" class="btn btn-outline-dark btn-sm rounded-pill fw-bold mt-auto">
                                CEK DETAIL
                            </a>
                        </div>
                    </div>
                </div>
                @empty
                <div class="col-12 text-center py-5">
                    <p class="text-muted">Maaf, saat ini belum ada voucher game tersedia.</p>
                </div>
                @endforelse
            </div>
        </div>
    </section>
</x-app-layout>