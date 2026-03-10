<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Foto extends Model
{
    use HasFactory;

    protected $table = 'foto';

    protected $primaryKey = 'FotoID';

    public $timestamps = false;

    protected $fillable = [
        'JudulFoto',
        'DeskripsiFoto',
        'TanggalUnggah',
        'LokasiFile',
        'AlbumID',
        'UserID',
    ];

    protected function casts(): array
    {
        return [
            'TanggalUnggah' => 'date',
        ];
    }

    public function album(): BelongsTo
    {
        return $this->belongsTo(Album::class, 'AlbumID', 'AlbumID');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'UserID', 'UserID');
    }

    public function komentarFotos(): HasMany
    {
        return $this->hasMany(KomentarFoto::class, 'FotoID', 'FotoID');
    }

    public function likeFotos(): HasMany
    {
        return $this->hasMany(LikeFoto::class, 'FotoID', 'FotoID');
    }
}
