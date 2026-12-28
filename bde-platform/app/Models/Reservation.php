<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
class Reservation extends Model
{
    //
    use HasFactory;

    protected $fillable = [
        'evenement_id',
        'etudiant_id',
        'date_reservation',
    ];
    protected function casts(): array
    {
        return [
            'date_reservation' => 'datetime',
        ];
    }
    public function evenement(): BelongsTo
    {
        return $this->belongsTo(Evenement::class, 'evenement_id');
    }
    public function etudiant(): BelongsTo
    {
        return $this->belongsTo(User::class, 'etudiant_id');
    }
    public function ticket(): HasOne
    {
        return $this->hasOne(Ticket::class, 'reservation_id');
    }
}
