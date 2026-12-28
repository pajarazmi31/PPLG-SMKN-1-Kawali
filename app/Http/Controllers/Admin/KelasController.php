<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kelas;
use App\Models\User;
use Illuminate\Http\Request;

class KelasController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');

        $query = Kelas::query();

        if ($search) {
            $query->where('nama', 'like', "%{$search}%");
        }

        $kelasList = $query->orderBy('nama')->get();

        // Hitung jumlah siswa aktif per kelas (relasi by string nama kelas)
        $siswaCounts = User::where('role', 'siswa')
            ->selectRaw('kelas, COUNT(*) as total')
            ->groupBy('kelas')
            ->pluck('total', 'kelas');

        foreach ($kelasList as $k) {
            $k->siswa_count = $siswaCounts[$k->nama] ?? 0;
        }

        // Kelompokkan otomatis per tingkat (XII, XI, X, Lainnya)
        $groupedKelas = [
            'XII' => $kelasList->filter(fn($k) => preg_match('/^(XII|12)\b/i', trim($k->nama)))->values(),
            'XI'  => $kelasList->filter(fn($k) => preg_match('/^(XI|11)\b/i', trim($k->nama)))->values(),
            'X'   => $kelasList->filter(fn($k) => preg_match('/^(X|10)\b/i', trim($k->nama)))->values(),
        ];

        $usedIds = collect($groupedKelas)->flatten()->pluck('id');
        $groupedKelas['Lainnya'] = $kelasList->whereNotIn('id', $usedIds)->values();

        return view('admin.kelas.index', compact('groupedKelas', 'kelasList', 'search'));
    }

    public function show(Kelas $kela)
    {
        $siswaList = User::where('role', 'siswa')
            ->where('kelas', $kela->nama)
            ->orderBy('nama', 'asc')
            ->get();

        $allKelas = Kelas::orderBy('nama')->get();

        // Deteksi apakah ini kelas XII (untuk menampilkan opsi Luluskan sebagai aksi utama)
        $isKelasXII = (bool) preg_match('/^(XII|12)\b/i', trim($kela->nama));

        return view('admin.kelas.show', [
            'kelas'      => $kela,
            'siswaList'  => $siswaList,
            'allKelas'   => $allKelas,
            'isKelasXII' => $isKelasXII,
        ]);
    }

    public function create()
    {
        return view('admin.kelas.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:100', 'unique:kelas,nama'],
        ]);

        Kelas::create($data);

        return redirect()->route('admin.kelas.index')
            ->with('success', 'Kelas berhasil ditambahkan.');
    }

    public function edit(Kelas $kela)
    {
        return view('admin.kelas.edit', ['kelas' => $kela]);
    }

    public function update(Request $request, Kelas $kela)
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:100', 'unique:kelas,nama,' . $kela->id],
        ]);

        $oldNama = $kela->nama;
        $kela->update($data);

        // Jika nama kelas berubah, ikut update kolom kelas di tabel users siswa
        if ($oldNama !== $data['nama']) {
            User::where('role', 'siswa')
                ->where('kelas', $oldNama)
                ->update(['kelas' => $data['nama']]);
        }

        return redirect()->route('admin.kelas.index')
            ->with('success', 'Kelas berhasil diupdate.');
    }

    public function destroy(Kelas $kela)
    {
        $kela->delete();

        return back()->with('success', 'Kelas berhasil dihapus.');
    }

    // =========================
    // NAIK KELAS MASSAL (PILIHAN CHECKBOX)
    // =========================
    public function naikKelas(Request $request)
    {
        $request->validate([
            'user_ids'     => ['required', 'array', 'min:1'],
            'user_ids.*'   => ['exists:users,id'],
            'kelas_tujuan' => ['required', 'string', 'exists:kelas,nama'],
        ], [
            'user_ids.required' => 'Pilih minimal satu siswa terlebih dahulu.',
        ]);

        $jumlah = User::whereIn('id', $request->user_ids)
            ->where('role', 'siswa')
            ->update(['kelas' => $request->kelas_tujuan]);

        return redirect()
            ->back()
            ->with('success', "{$jumlah} siswa terpilih berhasil dipindahkan ke kelas {$request->kelas_tujuan}.");
    }

    // =========================
    // LULUSKAN MASSAL (JADI ALUMNI - PILIHAN CHECKBOX)
    // =========================
    public function luluskan(Request $request)
    {
        $request->validate([
            'user_ids'    => ['required', 'array', 'min:1'],
            'user_ids.*'  => ['exists:users,id'],
            'tahun_lulus' => ['required', 'digits:4'],
        ], [
            'user_ids.required' => 'Pilih minimal satu siswa terlebih dahulu.',
        ]);

        $jumlah = User::whereIn('id', $request->user_ids)
            ->where('role', 'siswa')
            ->update([
                'role'        => 'alumni',
                'tahun_lulus' => $request->tahun_lulus,
                'kelas'       => 'Alumni ' . $request->tahun_lulus,
            ]);

        return redirect()
            ->back()
            ->with('success', "{$jumlah} siswa terpilih berhasil diluluskan menjadi Alumni {$request->tahun_lulus}.");
    }
}