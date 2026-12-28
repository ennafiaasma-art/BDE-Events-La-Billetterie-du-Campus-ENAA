<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class Ticket extends Model
{
    //
    use HasFactory;

    protected $fillable = [
        'code',
        'reservation_id',
        'issued_at',
    ];
    protected function casts(): array
    {
        return [
            'issued_at' => 'datetime',
        ];
    }
    public function reservation(): BelongsTo
    {
        return $this->belongsTo(Reservation::class, 'reservation_id');
    }
}
