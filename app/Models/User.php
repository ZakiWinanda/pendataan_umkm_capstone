<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * Nama tabel di database yang sudah ada.
     */
    protected $table = 'users';

    /**
     * Primary Key.
     */
    protected $primaryKey = 'id';

    protected $keyType = 'string';

    public $incrementing = false;

    /**
     * Timestamps disesuaikan jika tabel memiliki created_at/updated_at.
     */
    public $timestamps = true;

    /**
     * Atribut yang dapat diisi massal.
     */
    protected $fillable = [
        'id',
        'name',
        'username',
        'email',
        'password',
        'role', // 'admin', 'surveyor', 'magang'
        'wilayah_tugas',
    ];

    /**
     * Atribut yang disembunyikan dalam serialisasi.
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Cek apakah user merupakan petugas survei / magang
     */
    public function isSurveyor(): bool
    {
        return in_array($this->role, ['surveyor', 'magang', 'petugas']);
    }

    /**
     * Cek apakah user admin
     */
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /**
     * Cek apakah user memiliki salah satu dari role yang ditentukan.
     */
    public function hasRole(string ...$roles): bool
    {
        if (empty($roles)) {
            return true;
        }

        // 'surveyor' in middleware covers all surveyor-like roles
        if (in_array('surveyor', $roles, true) && $this->isSurveyor()) {
            return true;
        }

        return in_array($this->role, $roles, true);
    }
}
