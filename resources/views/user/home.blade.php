<x-app-layout>
    

    {{-- Bagian Daftar Produk --}}
    <section id="koleksi" class="py-5">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="fw-bold h4 m-0">🌟 Produk Unggulan</h2>
                <span class="badge bg-dark px-3 py-2 rounded-pill">{{ count($products) }} Produk</span>
            </div>
            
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
                    <p class="text-muted">Maaf, saat ini belum ada produk tersedia.</p>
                </div>
                @endforelse
            </div>
        </div>
    </section>

    {{-- Footer Sederhana --}}
    <footer class="py-4 text-center text-muted border-top bg-white mt-5">
        <p class="small mb-0">&copy; {{ date('Y') }} Paddy Store. All Rights Reserved.</p>
    </footer>
</x-app-layout>