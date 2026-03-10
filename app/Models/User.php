<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Fortify\TwoFactorAuthenticatable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, TwoFactorAuthenticatable;

    protected $table = 'user';

    protected $primaryKey = 'UserID';

    public $timestamps = false;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */

    protected $fillable = [
        'Username',
        'Password',
        'Email',
        'Role',
        'NamaLengkap',
        'Alamat',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'Password',
        'two_factor_secret',
        'two_factor_recovery_codes',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'Password' => 'hashed',
            'two_factor_confirmed_at' => 'datetime',
        ];
    }

    public function getAuthPassword(): string
    {
        return $this->Password;
    }

    public function getEmailAttribute(): ?string
    {
        return $this->attributes['Email'] ?? null;
    }

    public function setEmailAttribute(string $value): void
    {
        $this->attributes['Email'] = $value;
    }

    public function albums(): HasMany
    {
        return $this->hasMany(Album::class, 'UserID', 'UserID');
    }

    public function fotos(): HasMany
    {
        return $this->hasMany(Foto::class, 'UserID', 'UserID');
    }

    public function komentarFotos(): HasMany
    {
        return $this->hasMany(KomentarFoto::class, 'UserID', 'UserID');
    }

    public function likeFotos(): HasMany
    {
        return $this->hasMany(LikeFoto::class, 'UserID', 'UserID');
    }
}
