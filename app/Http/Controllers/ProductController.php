<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function games()
    {
        // Ambil data kategori 1 (game)
        $products = Product::where('id_kategori', 1)->get(); 
        
        // PERBAIKAN: Tambahkan 'user.' karena filenya ada di folder resources/views/user/games.blade.php
        return view('user.games', compact('products')); 
    }

    public function products()
    {
        // Ambil data kategori 2 (produk)
        $products = Product::where('id_kategori', 2)->get();
        
        // PERBAIKAN: Sesuaikan dengan lokasi file baru kamu di resources/views/user/home.blade.php
        return view('user.home', compact('products')); 
    }

    public function show($id)
    {
        $product = Product::findOrFail($id);
        
        // PERBAIKAN: Arahkan ke resources/views/user/detail.blade.php
        return view('user.detail', compact('product'));
    }
}