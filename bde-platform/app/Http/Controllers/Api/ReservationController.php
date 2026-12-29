<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Reservation\StoreReservationRequest;
use App\Models\Evenement;
use App\Models\Reservation;
use App\Services\ReservationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ReservationController extends Controller
{
    public function __construct(
        private ReservationService $reservationService
    ) {}

    public function store(StoreReservationRequest $request, Evenement $evenement): JsonResponse
    {
        $result = $this->reservationService->reserver($request->user(), $evenement);

        if ($result['error']) {
            return response()->json([
                'message' => $result['message'],
            ], $result['status']);
        }

        return response()->json([
            'message' => 'Réservation confirmée et ticket généré.',
            'data' => [
                'reservation' => $result['reservation'],
                'ticket' => $result['ticket'],
            ],
        ], 201);
    }

    public function myReservations(Request $request): JsonResponse
    {
        $reservations = $request->user()
            ->reservations()
            ->with(['evenement', 'ticket'])
            ->latest()
            ->get();

        return response()->json([
            'data' => $reservations,
        ]);
    }

    public function cancel(Request $request, Reservation $reservation): JsonResponse
    {
        $result = $this->reservationService->annuler($request->user(), $reservation);

        if ($result['error']) {
            return response()->json([
                'message' => $result['message'],
            ], $result['status']);
        }

        return response()->json([
            'message' => 'Réservation annulée avec succès.',
            'data' => $result['reservation'],
        ]);
    }
}