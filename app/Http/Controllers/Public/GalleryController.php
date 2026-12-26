<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use App\Models\HeroSetting;
use Illuminate\Http\Request;

class GalleryController extends Controller
{
    public function index(Request $request)
    {
        $category = strtolower($request->get('category', 'semua'));

        $heroSetting = HeroSetting::where('page', 'gallery')->first();

        // Validasi category: semua, kegiatan, atau prestasi
        if (!in_array($category, ['semua', 'kegiatan', 'prestasi'])) {
            $category = 'semua';
        }

        // Get galleries berdasarkan kategori dengan pagination 12 per halaman
        $query = Gallery::latest();

        if ($category !== 'semua') {
            $query->where('category', $category);
        }

        $galleries = $query->paginate(12)->withQueryString();

        // Count untuk setiap kategori (untuk display di tab)
        $kegiatanCount = Gallery::where('category', 'kegiatan')->count();
        $prestasiCount = Gallery::where('category', 'prestasi')->count();

        return view('gallery', compact(
            'galleries',
            'category',
            'kegiatanCount',
            'prestasiCount',
            'heroSetting'
        ));
    }

    // Optional: Show single gallery detail (jika dibutuhkan halaman detail terpisah)
    public function show($id)
    {
        $gallery = Gallery::findOrFail($id);

        // Get related galleries (same category, exclude current)
        $relatedGalleries = Gallery::where('category', $gallery->category)
            ->where('id', '!=', $gallery->id)
            ->latest()
            ->take(6)
            ->get();

        return view('gallery.show', compact('gallery', 'relatedGalleries'));
    }
}