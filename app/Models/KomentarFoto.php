<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KomentarFoto extends Model
{
    use HasFactory;

    protected $table = 'komentarfoto';

    protected $primaryKey = 'KomentarID';

    public $timestamps = false;

    protected $fillable = [
        'FotoID',
        'UserID',
        'IsiKomentar',
        'TanggalKomentar',
    ];

    protected function casts(): array
    {
        return [
            'TanggalKomentar' => 'date',
        ];
    }

    public function foto(): BelongsTo
    {
        return $this->belongsTo(Foto::class, 'FotoID', 'FotoID');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'UserID', 'UserID');
    }
}
