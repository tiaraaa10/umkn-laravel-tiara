<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Keranjang Belanja 🛒') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white shadow-sm rounded-2xl overflow-hidden border border-gray-100">

                @if(session('cart') && count(session('cart')) > 0)

                    <div class="p-6">

                        <table class="w-full border-collapse">

                            <thead>
                                <tr class="text-left border-b border-gray-100 text-gray-400 uppercase text-[10px] tracking-widest">
                                    <th class="pb-4 px-2">Produk</th>
                                    <th class="pb-4 px-2 text-center">Harga</th>
                                    <th class="pb-4 px-2 text-center">Qty</th>
                                    <th class="pb-4 px-2 text-center">Total</th>
                                    <th class="pb-4 px-2 text-center">Aksi</th>
                                </tr>
                            </thead>

                            <tbody>

                                @php $grandTotal = 0 @endphp

                                @foreach($cart as $id => $item)

                                    @php
                                        // 🔥 FIX AMAN SEMUA FIELD
                                        $product = \App\Models\Product::find($id);

                                        $nama = $item['nama'] 
                                            ?? $product?->nama 
                                            ?? '-';

                                        $harga = $item['harga'] 
                                            ?? $item['price'] 
                                            ?? $product?->harga 
                                            ?? 0;

                                        $qty = $item['quantity'] ?? 1;

                                        $foto = $item['foto'] 
                                            ?? $product?->foto 
                                            ?? null;

                                        $subtotal = $harga * $qty;
                                        $grandTotal += $subtotal;
                                    @endphp

                                    <tr class="border-b border-gray-50 hover:bg-gray-50/50 transition duration-150">

                                        <td class="py-4 px-2">

                                            <div class="flex items-center">

                                                <div style="width: 48px; height: 48px;"
                                                     class="flex-shrink-0 bg-gray-50 rounded-lg overflow-hidden border border-gray-100 shadow-sm">

                                                    <img src="{{ $foto ? asset('images/' . $foto) : 'https://placehold.co/100x100' }}"
                                                         style="width: 100%; height: 100%; object-fit: cover;">

                                                </div>

                                                <div class="ml-4">
                                                    <p class="font-bold text-gray-800 text-sm">
                                                        {{ $nama }}
                                                    </p>
                                                </div>

                                            </div>

                                        </td>

                                        <td class="py-4 px-2 text-center text-sm text-gray-600">
                                            Rp{{ number_format($harga, 0, ',', '.') }}
                                        </td>

                                        <td class="py-4 px-2 text-center text-sm font-bold text-gray-700">
                                            {{ $qty }}
                                        </td>

                                        <td class="py-4 px-2 text-center text-sm font-black text-pink-600">
                                            Rp{{ number_format($subtotal, 0, ',', '.') }}
                                        </td>

                                        <td class="py-4 px-2 text-center">

                                            <form action="{{ route('cart.remove', $id) }}"
                                                  method="POST"
                                                  onsubmit="return confirm('Hapus item?')">

                                                @csrf
                                                @method('DELETE')

                                                <button class="text-red-500 font-bold">
                                                    Hapus
                                                </button>

                                            </form>

                                        </td>

                                    </tr>

                                @endforeach

                            </tbody>

                        </table>

                        <div class="mt-8 flex justify-end">

                            <div class="w-full md:w-64 border-t border-gray-100 pt-5">

                                <div class="flex justify-between items-center mb-5">

                                    <span class="text-[10px] text-gray-400 uppercase font-black tracking-widest">
                                        Total
                                    </span>

                                    <span class="text-lg text-pink-600 font-black">
                                        Rp{{ number_format($grandTotal, 0, ',', '.') }}
                                    </span>

                                </div>

                                <a href="{{ route('cart.checkout') }}"
                                   class="block w-full bg-pink-500 text-black text-center py-3 rounded-xl font-bold text-xs uppercase">

                                    Checkout

                                </a>

                            </div>

                        </div>

                    </div>

                @else

                    <div class="text-center py-24">
                        <h4 class="text-sm font-bold text-gray-400 uppercase">
                            Keranjang Kosong
                        </h4>
                    </div>

                @endif

            </div>

        </div>
    </div>
</x-app-layout>