<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Ticket;
use Illuminate\Http\Request;

class TicketController extends Controller
{
    public function showByReservation(Request $request, int $reservationId)
    {
        $ticket = Ticket::with('reservation.evenement')
            ->where('reservation_id', $reservationId)
            ->firstOrFail();

        $user = $request->user();

        if ($ticket->reservation->etudiant_id !== $user->id && $user->role !== 'admin') {
            return response()->json([
                'message' => 'Accès refusé.',
            ], 403);
        }

        return response()->json([
            'data' => $ticket,
        ], 200);
    }

    public function verify(Request $request, string $code)
    {
        $ticket = Ticket::with(['reservation.evenement', 'reservation.etudiant'])
            ->where('code', strtoupper($code))
            ->first();

        if (! $ticket) {
            return response()->json([
                'valid' => false,
                'message' => 'Ticket introuvable ou invalide.',
            ], 404);
        }

        return response()->json([
            'valid' => true,
            'message' => 'Ticket valide.',
            'data' => $ticket,
        ], 200);
    }
}