<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $table = 'users';

    protected $fillable = [
        'username', // NIS / username login
        'nama',
        'kelas',
        'tahun_lulus',
        'email',
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

   
    public function proyeks()
    {
        return $this->hasMany(Proyek::class);
    }

   
    public function isSiswa()
    {
        return $this->role === 'siswa';
    }

    public function isAlumni()
    {
        return $this->role === 'alumni';
    }

  
    public function isAdmin()
    {
        return $this->role === 'admin';
    }
}