<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * DashboardController
 * 
 * Menangani halaman dashboard utama QuadraPlay.
 * Menggantikan logika dari index.php pada versi PHP Native.
 * Halaman ini dilindungi oleh middleware 'auth' (lihat routes/web.php).
 */
class DashboardController extends Controller
{
    /**
     * Menampilkan halaman dashboard utama.
     * 
     * Pada versi PHP Native, halaman ini mengecek $_SESSION['logged_in'].
     * Di Laravel, proteksi dilakukan oleh middleware 'auth' di route.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        // Mengambil data user yang sedang login (menggantikan $_SESSION['username'])
        $user = Auth::user();

        // Mengirim data user ke view dashboard
        return view('dashboard', [
            'username' => $user->name,
            'login_time' => now()->timestamp,
        ]);
    }
}
