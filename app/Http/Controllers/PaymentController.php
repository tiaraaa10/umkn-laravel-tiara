<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index()
    {
        // ambil cart dari session
        $cart = session()->get('cart', []);

        // hitung total belanja
        $total = 0;

        foreach ($cart as $item) {
            $total += $item['harga'] * $item['quantity'];
        }

        // kirim ke view payment
        return view('user.payment', compact('cart', 'total'));
    }

    public function confirm(Request $request)
    {
        // contoh proses pembayaran (sementara)
        $request->validate([
            'method' => 'required'
        ]);

        // kosongkan cart setelah bayar
        session()->forget('cart');

        return redirect('/dashboard')->with('success', 'Pembayaran berhasil!');
    }
}