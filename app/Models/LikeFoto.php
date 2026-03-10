<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LikeFoto extends Model
{
    use HasFactory;

    protected $table = 'likefoto';

    protected $primaryKey = 'LikeID';

    public $timestamps = false;

    protected $fillable = [
        'FotoID',
        'UserID',
        'TanggalLike',
    ];

    protected function casts(): array
    {
        return [
            'TanggalLike' => 'date',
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
