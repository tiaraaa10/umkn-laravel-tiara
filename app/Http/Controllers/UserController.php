<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\Transaksi;

class UserController extends Controller
{
    // DASHBOARD
    public function dashboard()
    {
        $user = Auth::user();

        return view('dashboard', compact('user'));
    }

    // PROFILE
    public function profile()
    {
        $user = Auth::user();

        $riwayat = Transaksi::where('id_pelanggan', $user->id)
                    ->orderBy('id_transaksi', 'desc')
                    ->get();

        return view('user.profile', compact('user', 'riwayat'));
    }
}