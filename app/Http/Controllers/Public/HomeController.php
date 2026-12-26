<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Beranda;
use App\Models\Berita;
use App\Models\Profile;
use App\Models\Proyek;
use App\Models\User;

class HomeController extends Controller
{
    public function index()
    {
        $beranda = Beranda::where('is_active', true)->first() ?? Beranda::first();
        $profile = Profile::first();

        $proyeks = Proyek::where('is_published', true)
            ->latest()
            ->take(4)
            ->get();

        // Hitung statistik langsung dari database
        $totalSiswa   = User::where('role', 'siswa')->count();
        $totalWebsite = Proyek::public()->where('kategori', 'website')->count();
        $totalGame    = Proyek::public()->where('kategori', 'game')->count();

        // hanya ambil berita yang featured = 1 (tampil di highlight)
        $news = Berita::where('featured', true)
            ->latest()
            ->take(3)
            ->get();

        return view('home', compact(
            'beranda',
            'profile',
            'news',
            'proyeks',
            'totalSiswa',
            'totalWebsite',
            'totalGame'
        ));
    }
}