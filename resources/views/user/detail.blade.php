<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Detail Produk') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                
                <div class="row">
                    <div class="col-md-5">
                        <div class="border rounded p-3 bg-light text-center">
                            <img src="{{ asset('images/' . $product->foto) }}" 
                                 class="img-fluid rounded" 
                                 alt="{{ $product->nama }}" 
                                 style="max-height: 400px; object-fit: contain;">
                        </div>
                    </div>
                    <div class="col-md-7 px-md-4">
                        <h1 class="display-6 fw-bold mb-0">{{ $product->nama }}</h1>
                        <p class="text-primary mb-4">Paddy Dev Studio</p>
                        
                        <hr class="my-4">

                        <h2 class="text-success fw-bold mb-4">
                            Rp {{ number_format($product->harga, 0, ',', '.') }}
                        </h2>

                        <div class="mb-4">
                            <h5 class="fw-bold">Deskripsi:</h5>
                            <p class="text-muted">{{ $product->deskripsi ?? 'Tidak ada deskripsi.' }}</p>
                        </div>

                        {{-- Pastikan action-nya mengarah ke URL keranjang, bukan halaman produk --}}
{{-- Ganti bagian form kamu dengan ini --}}
<form action="{{ route('cart.add', $product->id) }}" method="POST" class="d-flex gap-3">
    @csrf

    <input type="number" name="quantity" class="form-control" value="1" min="1" style="width: 80px;">

    <button type="submit" class="btn btn-dark px-4">
        Tambah ke Keranjang
    </button>
</form>
                        
                        <div class="mt-4">
                            <a href="{{ url('/') }}" class="text-decoration-none text-muted small">← Kembali ke Katalog</a>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</x-app-layout>