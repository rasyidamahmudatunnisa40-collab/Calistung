<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'teacher_code',
        'name',
        'email',
        'password',
        'role',
        'no_wa',
        'jenis_kelamin',
        'kelas',
        'alamat',
        'foto',          // ← TAMBAHKAN INI
        'status',
    ];

    /**
     * The attributes that should be hidden for serialization.
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password'          => 'hashed',
    ];

    /**
     * Accessor: URL foto profil.
     * Jika foto ada → kembalikan URL storage, jika tidak → URL avatar default.
     */
    public function getFotoUrlAttribute(): string
    {
        if ($this->foto) {
            return asset('storage/' . $this->foto);
        }

        $colors = ['10b981', '3b82f6', 'ec4899', 'f59e0b', '64748b', '8b5cf6'];
        $color  = $colors[$this->id % count($colors)];

        return "https://ui-avatars.com/api/?name=" . urlencode($this->name)
             . "&background={$color}&color=fff";
    }
}