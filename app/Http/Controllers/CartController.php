<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CartController extends Controller
{
    // =========================
    // CART PAGE
    // =========================
    public function index()
    {
        $cart = session()->get('cart', []);
        return view('user.keranjang', compact('cart'));
    }

    // =========================
    // ADD TO CART
    // =========================
    public function add(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $cart = session()->get('cart', []);

        $qty = (int) $request->quantity;

        if ($qty < 1) {
            $qty = 1;
        }

        // pastikan session cart tidak null
        if (!is_array($cart)) {
            $cart = [];
        }

        if (isset($cart[$id])) {
            $cart[$id]['quantity'] += $qty;
        } else {
            $cart[$id] = [
                'nama' => $product->nama,
                'harga' => $product->harga,
                'foto' => $product->foto,
                'quantity' => $qty,
            ];
        }

        session()->put('cart', $cart);

        return redirect()->route('cart.index');
    }

    // =========================
    // REMOVE CART
    // =========================
    public function remove($id)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            unset($cart[$id]);
            session()->put('cart', $cart);
        }

        return back();
    }

    // =========================
    // CHECKOUT
    // =========================
    public function checkout()
    {
        $cart = session('cart', []);

        if (empty($cart)) {
            return redirect()->route('home');
        }

        if (!Auth::check()) {
            session(['checkout_login' => true]);
            return redirect()->route('login');
        }

        return redirect()->route('payment.index');
    }

    // =========================
    // PAYMENT PAGE
    // =========================
    public function paymentPage()
    {
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('home');
        }

        $total = 0;

        foreach ($cart as $item) {
            $harga = $item['harga'] ?? 0;
            $qty = $item['quantity'] ?? 1;
            $total += $harga * $qty;
        }

        return view('user.payment', compact('cart', 'total'));
    }

    // =========================
    // PROCESS PAYMENT
    // =========================
// =========================
// PROCESS PAYMENT
// =========================
public function processPayment(Request $request)
{
    $cart = session()->get('cart', []);

    if (empty($cart)) {
        return redirect()->route('cart.index');
    }

    $total = 0;

    foreach ($cart as $item) {
        $total += ($item['harga'] ?? 0) * ($item['quantity'] ?? 1);
    }

    DB::beginTransaction();

    try {

        $transaksi = Transaksi::create([
            'id_pelanggan' => Auth::id(),
            'tanggal' => now('Asia/Jakarta'),
            'total_harga' => $total,
            'payment_method' => $request->method,
            'payment_info' => Auth::user()->alamat ?? '-',
        ]);

        foreach ($cart as $id_produk => $item) {

            DB::table('tb_detail')->insert([
                'id_transaksi' => $transaksi->id_transaksi,
                'id_produk' => $id_produk,
                'jumlah' => $item['quantity'] ?? 1,
                'harga' => $item['harga'] ?? 0
            ]);

        }

        DB::commit();

        session()->forget('cart');

        return redirect()->route('user.profile')
            ->with('success', 'Transaksi berhasil!');

    } catch (\Exception $e) {

        DB::rollBack();

        return back()->with('error', 'Gagal proses pembayaran');

    }
}

    // =========================
    // DETAIL RIWAYAT
    // =========================
    public function detailRiwayat($id)
    {
        $transaksi = Transaksi::where('id_transaksi', $id)
            ->where('id_pelanggan', Auth::id())
            ->firstOrFail();

        $details = DB::table('tb_detail')
            ->join('tb_produk', 'tb_detail.id_produk', '=', 'tb_produk.id')
            ->where('tb_detail.id_transaksi', $id)
            ->get();

        return view('user.detail_riwayat', compact('transaksi', 'details'));
    }
}