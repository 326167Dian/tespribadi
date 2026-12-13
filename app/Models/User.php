<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /** Nilai bawaan saat model baru dibuat (sama dengan default kolom di database). */
    protected $attributes = [
        'aktif' => true,
    ];

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'username',
        'email',
        'no_hp',
        'password',
        'is_admin',
        'peran',
        'aktif',
        'terakhir_masuk_at',
    ];

    public const PEMILIK = 'pemilik';
    public const PETUGAS = 'petugas';

    public const PERAN = [
        self::PEMILIK => 'Pemilik',
        self::PETUGAS => 'Petugas',
    ];

    public function pemilik(): bool
    {
        return $this->is_admin && $this->peran === self::PEMILIK;
    }

    public function labelPeran(): string
    {
        return self::PERAN[$this->peran] ?? '-';
    }

    public function sesiTes(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(SesiTes::class)->latest();
    }

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_admin' => 'boolean',
            'aktif' => 'boolean',
            'terakhir_masuk_at' => 'datetime',
        ];
    }
}
