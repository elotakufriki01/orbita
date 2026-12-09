<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
    public function toggleRole(Request $request, User $user): JsonResponse
    {
        if ($request->user()->is($user)) {
            return response()->json([
                'message' => 'No puedes cambiar tu propio rol desde este panel.',
            ], 422);
        }

        $user->update(['is_admin' => ! $user->is_admin]);

        return response()->json([
            'message' => $user->is_admin
                ? $user->name.' ahora es administrador.'
                : $user->name.' ya no es administrador.',
            'is_admin' => $user->is_admin,
        ]);
    }

    public function destroy(Request $request, User $user): JsonResponse
    {
        if ($request->user()->is($user)) {
            return response()->json([
                'message' => 'No puedes eliminar tu propia cuenta desde este panel.',
            ], 422);
        }

        DB::transaction(function () use ($user): void {
            $user->placeReviews()->delete();
            $user->placeFavorites()->delete();
            $user->delete();
        });

        return response()->json([
            'message' => 'Cuenta eliminada junto con sus reseñas y favoritos.',
            'id' => $user->id,
        ]);
    }
}
