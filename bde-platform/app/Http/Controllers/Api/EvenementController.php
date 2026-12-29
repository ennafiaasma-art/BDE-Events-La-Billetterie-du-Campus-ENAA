<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Evenement\UpdateEvenementRequest;
use App\Http\Requests\Api\Evenement\StoreEvenementRequest;
use App\Models\Evenement;
use Illuminate\Http\JsonResponse;

class EvenementController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
   {
        $evenements = Evenement::with('admin:id,name')
            ->withCount('reservations')
            ->orderBy('date')
            ->get();

        return response()->json([
            'data' => $evenements,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreEvenementRequest $request): JsonResponse
    {
        $evenement = Evenement::create([
            ...$request->validated(),
            'admin_id' => $request->user()->id,
        ]);

        return response()->json([
            'message' => 'Événement créé avec succès.',
            'data' => $evenement,
        ], 201);
    }

    /**
     * Display the specified resource.
     */
  public function show(Evenement $evenement): JsonResponse
    {
        $evenement->load('admin:id,name')->loadCount('reservations');

        return response()->json([
            'data' => [
                'evenement' => $evenement,
                'places_restantes' => $evenement->placesRestantes(),
            ],
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
   public function update(UpdateEvenementRequest $request, Evenement $evenement): JsonResponse
    {
        $evenement->update($request->validated());

        return response()->json([
            'message' => 'Événement mis à jour avec succès.',
            'data' => $evenement->fresh(),
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
  public function destroy(Evenement $evenement): JsonResponse
    {
        $evenement->delete();

        return response()->json([
            'message' => 'Événement supprimé avec succès.',
        ]);
    }
}
