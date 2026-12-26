<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Proyek;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProyekController extends Controller
{
    public function index(Request $request)
    {
        $query = Proyek::query();

        if ($request->filled('status') && in_array($request->status, ['pending', 'diterima', 'ditolak'], true)) {
            $query->where('status', $request->status);
        }

        if ($request->filled('kategori') && in_array($request->kategori, ['website', 'game'], true)) {
            $query->where('kategori', $request->kategori);
        }

        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('nama_siswa', 'like', "%{$search}%")
                  ->orWhere('judul', 'like', "%{$search}%")
                  ->orWhere('kategori', 'like', "%{$search}%")
                  ->orWhere('kelas', 'like', "%{$search}%")
                  ->orWhere('nis', 'like', "%{$search}%");
            });
        }

        $proyeks = $query->latest()->paginate(12)->withQueryString();
        return view('admin.proyek.index', compact('proyeks'));
    }

    public function create()
    {
        $siswa = User::query()
            ->where('role', 'siswa')
            ->select('id', 'nama', 'kelas', 'username')
            ->orderBy('nama')
            ->get();

        return view('admin.proyek.create', compact('siswa'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'user_id'           => ['required', 'exists:users,id'],
            'judul'             => ['required', 'string', 'max:255'],
            'kategori'          => ['required', 'in:website,game'],
            'tanggal'           => ['nullable', 'date'],
            'nama_siswa'        => ['required', 'string', 'max:255'],
            'nis'               => ['required', 'string', 'max:50'],
            'kelas'             => ['required', 'string', 'max:50'],
            'deskripsi'         => ['required', 'string'],
            'deskripsi_singkat' => ['nullable', 'string', 'max:255'],
            'link_demo'         => ['nullable', 'url'],
            'thumbnail'         => ['required', 'image', 'max:2048'],
            'is_published'      => ['nullable'],
        ]);

        if ($request->hasFile('thumbnail')) {
            $data['thumbnail'] = $request->file('thumbnail')->store('proyek', 'public');
        }

        $data['slug'] = $this->uniqueSlug($data['judul']);
        $data['status'] = 'diterima';
        $data['is_published'] = true;
        $data['catatan_admin'] = null;

        Proyek::create($data);

        return redirect()->route('admin.proyek.index')
            ->with('success', 'Proyek berhasil ditambahkan dan langsung dipublikasikan.');
    }

    public function edit(Proyek $proyek)
    {
        $siswa = User::query()
            ->where('role', 'siswa')
            ->select('id', 'nama', 'kelas', 'username')
            ->orderBy('nama')
            ->get();

        return view('admin.proyek.edit', compact('proyek', 'siswa'));
    }

    public function update(Request $request, Proyek $proyek)
    {
        $data = $request->validate([
            'user_id'           => ['nullable', 'exists:users,id'],
            'judul'             => ['required', 'string', 'max:255'],
            'kategori'          => ['required', 'in:website,game'],
            'tanggal'           => ['nullable', 'date'],
            'deskripsi'         => ['required', 'string'],
            'deskripsi_singkat' => ['nullable', 'string', 'max:255'],
            'link_demo'         => ['nullable', 'url'],
            'thumbnail'         => ['nullable', 'image', 'max:2048'],
            'is_published'      => ['nullable'],
        ]);

        $data['user_id']    = $proyek->user_id;
        $data['nama_siswa'] = $proyek->nama_siswa;
        $data['nis']        = $proyek->nis;
        $data['kelas']      = $proyek->kelas;

        if ($proyek->judul !== $data['judul']) {
            $data['slug'] = $this->uniqueSlug($data['judul']);
        }

        if ($request->hasFile('thumbnail')) {
            $this->deletePublicFileIfExists($proyek->thumbnail);
            $data['thumbnail'] = $request->file('thumbnail')->store('proyek', 'public');
        }

        $data['status'] = 'diterima';
        $data['is_published'] = true;
        $data['catatan_admin'] = null;

        $proyek->update($data);

        return redirect()->route('admin.proyek.index')
            ->with('success', 'Proyek berhasil diperbarui.');
    }

    public function destroy(Proyek $proyek)
    {
        $this->deletePublicFileIfExists($proyek->thumbnail);
        $proyek->delete();

        return back()->with('success', 'Proyek berhasil dihapus.');
    }

    public function preview(Proyek $proyek)
    {
        return view('admin.proyek.preview', compact('proyek'));
    }

    public function approve(Proyek $proyek)
    {
        $proyek->update([
            'status' => 'diterima',
            'is_published' => true,
            'catatan_admin' => null,
        ]);

        return back()->with('success', 'Proyek disetujui.');
    }

    public function reject(Request $request, Proyek $proyek)
    {
        $data = $request->validate([
            'catatan_admin' => ['required', 'string', 'min:5'],
        ]);

        $proyek->update([
            'status' => 'ditolak',
            'is_published' => false,
            'catatan_admin' => $data['catatan_admin'],
        ]);

        return back()->with('success', 'Proyek ditolak dengan catatan.');
    }

    private function uniqueSlug(string $judul): string
    {
        $base = Str::slug($judul);
        $slug = $base;

        $i = 1;
        while (Proyek::where('slug', $slug)->exists()) {
            $slug = $base . '-' . $i;
            $i++;
        }

        return $slug;
    }

    private function deletePublicFileIfExists(?string $path): void
    {
        if (!$path) return;

        $p = trim($path);
        $p = preg_replace('#^/storage/#', '', $p);
        $p = preg_replace('#^storage/#', '', $p);
        $p = preg_replace('#^public/#', '', $p);

        if ($p && Storage::disk('public')->exists($p)) {
            Storage::disk('public')->delete($p);
        }
    }
}