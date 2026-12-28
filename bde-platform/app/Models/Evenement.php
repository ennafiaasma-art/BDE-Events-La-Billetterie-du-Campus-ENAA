<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Evenement extends Model
{
    //
    use HasFactory;

    protected $fillable = [
        'titre',
        'description',
        'date',
        'heure',
        'lieu',
        'prix',
        'capacite_max',
        'admin_id',
    ];
    protected function casts(): array
    {
        return [
            'date' => 'date',
            'prix' => 'decimal:2',
            'capacite_max' => 'integer',
        ];
    }
    public function admin(): BelongsTo
    {
        return $this->belongsTo(User::class, 'admin_id');
    }
    public function reservations(): HasMany
    {
        return $this->hasMany(Reservation::class, 'evenement_id');
    }
    public function placesRestantes(): int
    {
        $reservees = $this->reservations()->count();

        return max(0, $this->capacite_max - $reservees);
    }
}
