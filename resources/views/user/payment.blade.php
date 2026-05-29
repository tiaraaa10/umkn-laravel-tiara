<x-app-layout>
    <div class="py-12" style="background-color: #f9eaeaff; min-height: 100vh;">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white p-8 rounded-[2.5rem] shadow-xl border border-pink-100">

                <h2 class="text-2xl font-black mb-8 text-center text-pink-600 tracking-tight uppercase">
                    Checkout Pembayaran 💸
                </h2>

                <div class="mb-8 bg-pink-50/50 p-6 rounded-3xl border border-pink-100">

                    <h3 class="font-black text-xs uppercase tracking-widest text-pink-400 mb-4">
                        Ringkasan Pesanan
                    </h3>

                    <div class="space-y-3">
                        @foreach($cart as $item)
                            <div class="flex justify-between items-center text-sm">
                                <span class="font-bold text-gray-700">
                                    {{ $item['nama'] }}
                                    <span class="text-pink-400">
                                        x{{ $item['quantity'] }}
                                    </span>
                                </span>

                                <span class="font-medium text-gray-600">
                                    Rp {{ number_format($item['harga'] * $item['quantity'], 0, ',', '.') }}
                                </span>
                            </div>
                        @endforeach
                    </div>

                    <div class="flex justify-between font-black text-xl mt-6 pt-4 border-t border-pink-100 text-pink-600 italic">
                        <span>TOTAL BAYAR</span>

                        <span>
                            Rp {{ number_format($total, 0, ',', '.') }}
                        </span>
                    </div>
                </div>

                <form action="{{ route('payment.confirm') }}" method="POST">
                    @csrf

                    <h3 class="font-black text-xs uppercase tracking-widest text-gray-400 mb-4 ml-2">
                        Pilih Metode Pembayaran
                    </h3>

                    <div class="space-y-3">

                        <label class="group flex items-center p-4 border-2 border-gray-50 rounded-2xl cursor-pointer hover:border-pink-200 hover:bg-pink-50 transition-all">

                            <input type="radio"
                                   name="method"
                                   value="qris"
                                   checked
                                   class="w-5 h-5 text-pink-500 focus:ring-pink-500 border-gray-300">

                            <div class="ml-4">
                                <span class="block font-bold text-gray-800 text-sm">
                                    QRIS
                                </span>

                                <span class="block text-[10px] text-gray-400 uppercase font-bold">
                                    Gopay / Dana / OVO / ShopeePay
                                </span>
                            </div>

                        </label>

                        <label class="group flex items-center p-4 border-2 border-gray-50 rounded-2xl cursor-pointer hover:border-pink-200 hover:bg-pink-50 transition-all">

                            <input type="radio"
                                   name="method"
                                   value="bca"
                                   class="w-5 h-5 text-pink-500 focus:ring-pink-500 border-gray-300">

                            <div class="ml-4">
                                <span class="block font-bold text-gray-800 text-sm">
                                    Transfer Bank BCA
                                </span>

                                <span class="block text-[10px] text-gray-400 uppercase font-bold">
                                    Verifikasi Manual
                                </span>
                            </div>

                        </label>

                    </div>

                    <button type="submit"
                        style="
                            background:#db2777;
                            color:white;
                            padding:14px 22px;
                            border-radius:14px;
                            font-size:11px;
                            font-weight:900;
                            text-transform:uppercase;
                            text-decoration:none;
                            display:inline-block;
                            box-shadow:0 10px 20px rgba(219,39,119,0.25);
                            border:none;
                            cursor:pointer;
                            width:100%;
                            margin-top:30px;
                        ">

                        Bayar Sekarang

                    </button>

                    <div class="text-center mt-6">
                        <a href="{{ route('cart.index') }}"
                           class="text-[10px] font-bold text-gray-400 hover:text-pink-500 transition uppercase tracking-widest">

                            ← Batalkan & Kembali

                        </a>
                    </div>

                </form>

            </div>

        </div>
    </div>
</x-app-layout>