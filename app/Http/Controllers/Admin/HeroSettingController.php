<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HeroSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class HeroSettingController extends Controller
{
    private array $meta = [
        'proyek' => [
            'label'       => 'Proyek',
            'back_route'  => 'admin.proyek.index',
            'hero_judul'  => 'Proyek Siswa PPLG',
            'hero_subjudul' => 'Kumpulan karya website dan game terbaik siswa-siswi PPLG.',
        ],
        'gallery' => [
            'label'       => 'Galeri',
            'back_route'  => 'admin.gallery.index',
            'hero_judul'  => 'Galeri Jurusan PPLG',
            'hero_subjudul' => 'Jelajahi momen seru, dokumentasi kegiatan, dan berbagai prestasi membanggakan dari siswa-siswi PPLG.',
        ],
        'berita' => [
            'label'       => 'Berita',
            'back_route'  => 'admin.berita.index',
            'hero_judul'  => 'Berita & Kabar Terbaru',
            'hero_subjudul' => 'Ikuti perkembangan terkini, prestasi siswa, dan berbagai kegiatan seru di Jurusan PPLG.',
        ],
    ];

    public function edit(string $page)
    {
        $config = $this->meta[$page];

        $pengaturan = HeroSetting::firstOrCreate(
            ['page' => $page],
            [
                'hero_judul'    => $config['hero_judul'],
                'hero_subjudul' => $config['hero_subjudul'],
            ]
        );

        return view('admin.hero.edit', compact('pengaturan', 'page', 'config'));
    }

    public function update(Request $request, string $page)
    {
        $request->validate([
            'hero_judul'      => 'required|string|max:255',
            'hero_subjudul'   => 'nullable|string',
            'hero_background' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $pengaturan = HeroSetting::firstOrCreate(['page' => $page]);

        $data = [
            'hero_judul'    => $request->hero_judul,
            'hero_subjudul' => $request->hero_subjudul,
        ];

        if ($request->hasFile('hero_background')) {
            if ($pengaturan->hero_background && Storage::disk('public')->exists($pengaturan->hero_background)) {
                Storage::disk('public')->delete($pengaturan->hero_background);
            }
            $data['hero_background'] = $request->file('hero_background')->store('hero', 'public');
        }

        $pengaturan->update($data);

        return redirect()
            ->route('admin.hero.edit', $page)
            ->with('success', 'Pengaturan hero ' . $this->meta[$page]['label'] . ' berhasil diperbarui.');
    }
}