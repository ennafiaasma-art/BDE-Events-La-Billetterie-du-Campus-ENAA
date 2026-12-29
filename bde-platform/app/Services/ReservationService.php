<?php

namespace App\Services;

use App\Models\Evenement;
use App\Models\Reservation;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ReservationService
{
    public function reserver(User $user, Evenement $evenement): array
    {
        return DB::transaction(function () use ($user, $evenement) {
            $lockedEvent = Evenement::whereKey($evenement->id)
                ->lockForUpdate()
                ->firstOrFail();

            $alreadyReserved = Reservation::where('user_id', $user->id)
                ->where('evenement_id', $lockedEvent->id)
                ->exists();

            if ($alreadyReserved) {
                return [
                    'error' => true,
                    'status' => 409,
                    'message' => 'Vous avez déjà réservé pour cet événement.',
                ];
            }

            $currentCount = Reservation::where('evenement_id', $lockedEvent->id)->count();

            if ($currentCount >= $lockedEvent->capacite_max) {
                return [
                    'error' => true,
                    'status' => 422,
                    'message' => "Désolé, cet événement est complet.",
                ];
            }

            $reservation = Reservation::create([
                'user_id' => $user->id,
                'evenement_id' => $lockedEvent->id,
                'statut' => 'confirmee',
            ]);

          
            do {
                $code = 'BDE-' . strtoupper(Str::random(10));
            } while (Ticket::where('code_unique', $code)->exists());

            $ticket = Ticket::create([
                'reservation_id' => $reservation->id,
                'code_unique' => $code,
            ]);

            return [
                'error' => false,
                'reservation' => $reservation->load('evenement'),
                'ticket' => $ticket,
            ];
        });
    }

    public function annuler(User $user, Reservation $reservation): array
    {
        if ($reservation->user_id !== $user->id && $user->role !== 'admin') {
            return [
                'error' => true,
                'status' => 403,
                'message' => 'Action non autorisée.',
            ];
        }

        if ($reservation->statut === 'annulee') {
            return [
                'error' => true,
                'status' => 422,
                'message' => 'Cette réservation est déjà annulée.',
            ];
        }

        $reservation->update(['statut' => 'annulee']);

        return [
            'error' => false,
            'reservation' => $reservation->fresh()->load(['evenement', 'ticket']),
        ];
    }
}