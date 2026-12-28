<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureRole
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next , string ...$roles): Response
    {
$user = $request->user();
if (! $user) {
            return response()->json([
                'message' => 'Non authentifié.',
            ], 401);
        }
        $allowed = match (true) {
            in_array('admin', $roles, true) && $user->isAdmin() => true,
            in_array('etudiant', $roles, true) && $user->isEtudiant() => true,
            default => in_array($user->role, $roles, true),
        };
        if (! $allowed) {
            return response()->json([
                'message' => 'Accès refusé : rôle non autorisé.',
            ], 403);
        }
        return $next($request);
    }
}
