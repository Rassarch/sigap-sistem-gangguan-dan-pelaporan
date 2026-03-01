<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * Tambahkan kolom role dan atribut teknisi ke fillable
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'wilayah',       // Metro, Gaya Baru, dll
        'lat_now',      // Posisi real-time teknisi
        'lng_now',      // Posisi real-time teknisi
        'status_ketersediaan', // available, busy
        'spesialisasi',  // PSB, Assurance, Maintent, dll
        'role',          // 'admin' atau 'technician'
        'plat_nomor',    // Khusus teknisi
        'no_whatsapp',   // Khusus teknisi
        'rating',        // Khusus teknisi
        'foto_profil',   // Khusus teknisi
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'rating' => 'decimal:1', // Biar rating muncul 4.9, bukan 5
        ];
    }

    /**
     * RELASI: Satu User (Teknisi) bisa punya banyak Tiket
     */
    public function tickets(): HasMany
    {
        return $this->hasMany(Ticket::class, 'teknisi_id');
    }

    /**
     * HELPER: Cek apakah user adalah Admin
     */
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /**
     * HELPER: Cek apakah user adalah Teknisi
     */
    public function isTechnician(): bool
    {
        return $this->role === 'technician';
    }
}