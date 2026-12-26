<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class Proyek extends Model
{
    protected $table = 'proyek';

    protected $fillable = [
        'user_id',
        'judul',
        'slug',
        'kategori',
        'nama_siswa',
        'kelas',
        'nis',
        'deskripsi_singkat',
        'deskripsi',
        'tanggal',
        'link_demo',
        'thumbnail',
        'status',
        'catatan_admin',
        'is_published'
    ];

    protected $casts = [
        'is_published' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // ✅ hanya yang boleh tampil publik
    public function scopePublic(Builder $q): Builder
    {
        return $q->where('status', 'diterima')->where('is_published', 1);
    }

    public function scopePending(Builder $q): Builder
    {
        return $q->where('status', 'pending');
    }
}
