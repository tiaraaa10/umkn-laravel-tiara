<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Kategori;
use App\Models\Transaksi;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    /*
    |------------------------------------------
    | DASHBOARD
    |------------------------------------------
    */
    public function dashboard()
    {
        $produk = Product::count();
        $transaksi = Transaksi::count();
        $pelanggan = User::where('role', 'pelanggan')->count();

        return view('admin.dashboard', compact('produk', 'transaksi', 'pelanggan'));
    }

    /*
    |------------------------------------------
    | PRODUK
    |------------------------------------------
    */
    public function produk()
    {
        $products = Product::with('kategori')->latest()->get();
        return view('admin.produk.index', compact('products'));
    }

    public function create()
    {
        $kategori = Kategori::all();
        return view('admin.produk.create', compact('kategori'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'harga' => 'required',
            'stok' => 'required',
            'deskripsi' => 'required',
            'foto' => 'required|image',
            'id_kategori' => 'required',
        ]);

        $namaFoto = null;

        if ($request->hasFile('foto')) {
            $foto = $request->file('foto');
            $namaFoto = time() . '.' . $foto->getClientOriginalExtension();
            $foto->move(public_path('images'), $namaFoto);
        }

        Product::create([
            'nama' => $request->nama,
            'harga' => $request->harga,
            'stok' => $request->stok,
            'deskripsi' => $request->deskripsi,
            'foto' => $namaFoto,
            'id_kategori' => $request->id_kategori,
        ]);

        return redirect()->route('admin.product.index')
            ->with('success', 'Produk berhasil ditambahkan');
    }

    public function edit($id)
    {
        $product = Product::findOrFail($id);
        $kategori = Kategori::all();

        return view('admin.produk.edit', compact('product', 'kategori'));
    }

    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        $namaFoto = $product->foto;

        if ($request->hasFile('foto')) {
            $foto = $request->file('foto');
            $namaFoto = time() . '.' . $foto->getClientOriginalExtension();
            $foto->move(public_path('images'), $namaFoto);
        }

        $product->update([
            'nama' => $request->nama,
            'harga' => $request->harga,
            'stok' => $request->stok,
            'deskripsi' => $request->deskripsi,
            'foto' => $namaFoto,
            'id_kategori' => $request->id_kategori,
        ]);

        return redirect()->route('admin.product.index')
            ->with('success', 'Produk berhasil diupdate');
    }

    public function destroy($id)
    {
        Product::findOrFail($id)->delete();

        return back()->with('success', 'Produk berhasil dihapus');
    }

    /*
    |------------------------------------------
    | KATEGORI FIX (NO CREATED_AT ERROR)
    |------------------------------------------
    */
    public function kategori()
    {
        $kategori = Kategori::orderBy('id_kategori', 'desc')->get();

        return view('admin.kategori.index', compact('kategori'));
    }

    public function createKategori()
    {
        return view('admin.kategori.create');
    }

    public function storeKategori(Request $request)
    {
        $request->validate([
            'nama_kategori' => 'required'
        ]);

        Kategori::create([
            'nama_kategori' => $request->nama_kategori
        ]);

        return redirect()->route('admin.kategori')
            ->with('success', 'Kategori berhasil ditambahkan');
    }
public function editKategori($id)
{
    $kategori = Kategori::findOrFail($id);
    return view('admin.kategori.edit', compact('kategori'));
}

public function updateKategori(Request $request, $id)
{
    $request->validate([
        'nama_kategori' => 'required'
    ]);

    $kategori = Kategori::findOrFail($id);

    $kategori->update([
        'nama_kategori' => $request->nama_kategori
    ]);

    return redirect()->route('admin.kategori')
        ->with('success', 'Kategori berhasil diupdate');
}

public function deleteKategori($id)
{
    Kategori::findOrFail($id)->delete();

    return back()->with('success', 'Kategori berhasil dihapus');
}
    /*
    |------------------------------------------
    | ORDERS
    |------------------------------------------
    */
public function orders()
{
    $orders = Transaksi::join('tb_user', 'tb_transaksi.id_pelanggan', '=', 'tb_user.id')

        ->join('tb_detail', 'tb_transaksi.id_transaksi', '=', 'tb_detail.id_transaksi')

        ->join('tb_produk', 'tb_detail.id_produk', '=', 'tb_produk.id')

        ->select(
            'tb_transaksi.*',
            'tb_user.nama',
            'tb_produk.nama as nama_produk',
            'tb_detail.jumlah'
        )

        ->orderBy('tb_transaksi.id_transaksi', 'desc')

        ->get();

    return view('admin.orders.index', compact('orders'));
}

    /*
    |------------------------------------------
    | PELANGGAN
    |------------------------------------------
    */
    public function pelanggan()
    {
        $pelanggan = User::where('role', 'pelanggan')->latest()->get();

        return view('admin.pelanggan.index', compact('pelanggan'));
    }

    /*
    |------------------------------------------
    | INVOICE
    |------------------------------------------
    */
    public function invoice($id)
{
    $transaksi = Transaksi::join('tb_user', 'tb_transaksi.id_pelanggan', '=', 'tb_user.id')
        ->join('tb_detail', 'tb_transaksi.id_transaksi', '=', 'tb_detail.id_transaksi')
        ->join('tb_produk', 'tb_detail.id_produk', '=', 'tb_produk.id')
        ->select(
            'tb_transaksi.id_transaksi',
            'tb_transaksi.tanggal',
            'tb_transaksi.total_harga',
            'tb_user.nama as nama_pelanggan',
            'tb_produk.nama as nama_produk',
            'tb_detail.jumlah'
        )
        ->where('tb_transaksi.id_transaksi', $id)
        ->firstOrFail();

return view('admin.orders.invoice', compact('transaksi'));}

    /*
    |------------------------------------------
    | RESET PASSWORD
    |------------------------------------------
    */
    public function resetPassword($id)
    {
        $user = User::findOrFail($id);

        $passwordBaru = '12345';

        $user->update([
            'password' => Hash::make($passwordBaru)
        ]);

        return back()->with(
            'success',
            'Password ' . $user->nama . ' direset jadi: ' . $passwordBaru
        );
    }
}