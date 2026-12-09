<?php

namespace App\Http\Controllers;

use App\Models\PlaceFavorite;
use App\Models\PlaceReview;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PlaceInteractionController extends Controller
{
    public function show(Request $request): JsonResponse
    {
        $data = $request->validate([
            'place_key' => ['required', 'string', 'max:191'],
            'place_name' => ['nullable', 'string', 'max:255'],
        ]);

        $placeKey = $this->normalizePlaceKey($data['place_key']);
        $placeName = $data['place_name'] ?? $placeKey;

        return response()->json($this->buildPayload($request, $placeKey, $placeName));
    }

    public function favorites(Request $request): JsonResponse
    {
        $favorites = PlaceFavorite::query()
            ->where('user_id', $request->user()->id)
            ->latest()
            ->get(['place_key', 'place_name']);

        return response()->json([
            'favorites' => $favorites->map(fn (PlaceFavorite $favorite): array => [
                'place_key' => $favorite->place_key,
                'place_name' => $favorite->place_name,
            ])->values(),
        ]);
    }

    public function storeReview(Request $request): JsonResponse
    {
        $data = $request->validate([
            'place_key' => ['required', 'string', 'max:191'],
            'place_name' => ['required', 'string', 'max:255'],
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'comment' => ['nullable', 'string', 'max:500'],
        ], [
            'rating.required' => 'Selecciona una calificación de 1 a 5 estrellas.',
            'rating.min' => 'La calificación mínima es 1 estrella.',
            'rating.max' => 'La calificación máxima es 5 estrellas.',
        ]);

        $user = $request->user();

        if ($user->is_admin) {
            return response()->json(['message' => 'Las cuentas administradoras no pueden publicar reseñas.'], 403);
        }

        $placeKey = $this->normalizePlaceKey($data['place_key']);

        $review = PlaceReview::updateOrCreate(
            [
                'user_id' => $user->id,
                'place_key' => $placeKey,
            ],
            [
                'place_name' => $data['place_name'],
                'rating' => $data['rating'],
                'comment' => $this->cleanComment($data['comment'] ?? null),
            ],
        );

        $payload = $this->buildPayload($request, $placeKey, $data['place_name']);
        $payload['message'] = $review->wasRecentlyCreated ? 'Reseña publicada.' : 'Reseña actualizada.';

        return response()->json($payload, $review->wasRecentlyCreated ? 201 : 200);
    }

    public function destroyReview(Request $request, PlaceReview $review): JsonResponse
    {
        $user = $request->user();

        if (! $user->is_admin && $review->user_id !== $user->id) {
            abort(403);
        }

        $placeKey = $review->place_key;
        $placeName = $review->place_name;
        $review->delete();

        $payload = $this->buildPayload($request, $placeKey, $placeName);
        $payload['message'] = 'Reseña eliminada.';

        return response()->json($payload);
    }

    public function toggleFavorite(Request $request): JsonResponse
    {
        $data = $request->validate([
            'place_key' => ['required', 'string', 'max:191'],
            'place_name' => ['required', 'string', 'max:255'],
        ]);

        $user = $request->user();

        if ($user->is_admin) {
            return response()->json(['message' => 'Las cuentas administradoras no pueden guardar favoritos.'], 403);
        }

        $placeKey = $this->normalizePlaceKey($data['place_key']);

        $favorite = PlaceFavorite::query()
            ->where('user_id', $user->id)
            ->where('place_key', $placeKey)
            ->first();

        $isFavorite = false;
        if ($favorite) {
            $favorite->delete();
        } else {
            PlaceFavorite::create([
                'user_id' => $user->id,
                'place_key' => $placeKey,
                'place_name' => $data['place_name'],
            ]);
            $isFavorite = true;
        }

        return response()->json([
            'place_key' => $placeKey,
            'is_favorite' => $isFavorite,
            'message' => $isFavorite ? 'Lugar guardado en favoritos.' : 'Lugar quitado de favoritos.',
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function buildPayload(Request $request, string $placeKey, string $placeName): array
    {
        $reviews = PlaceReview::query()
            ->with('user:id,name')
            ->where('place_key', $placeKey)
            ->latest()
            ->limit(20)
            ->get();

        $summary = PlaceReview::query()
            ->where('place_key', $placeKey)
            ->selectRaw('COUNT(*) as count, COALESCE(AVG(rating), 0) as average')
            ->first();

        $user = $request->user();
        $myReview = null;
        $isFavorite = false;

        if ($user) {
            $myReview = PlaceReview::query()
                ->where('user_id', $user->id)
                ->where('place_key', $placeKey)
                ->first();

            $isFavorite = PlaceFavorite::query()
                ->where('user_id', $user->id)
                ->where('place_key', $placeKey)
                ->exists();
        }

        return [
            'place_key' => $placeKey,
            'place_name' => $placeName,
            'average_rating' => round((float) ($summary->average ?? 0), 1),
            'reviews_count' => (int) ($summary->count ?? 0),
            'is_favorite' => $isFavorite,
            'can_interact' => (bool) $user && ! $user->is_admin,
            'my_review' => $myReview ? [
                'rating' => (int) $myReview->rating,
                'comment' => (string) ($myReview->comment ?? ''),
            ] : null,
            'reviews' => $reviews->map(function (PlaceReview $review) use ($user): array {
                $isMine = $user ? $review->user_id === $user->id : false;
                $canDelete = $user ? ($isMine || (bool) $user->is_admin) : false;

                return [
                    'id' => $review->id,
                    'user_name' => $review->user?->name ?? 'Usuario',
                    'rating' => (int) $review->rating,
                    'comment' => (string) ($review->comment ?? ''),
                    'created_at' => $review->created_at?->locale('es')->diffForHumans(),
                    'is_mine' => $isMine,
                    'can_delete' => $canDelete,
                ];
            })->values(),
        ];
    }

    private function normalizePlaceKey(string $placeKey): string
    {
        return Str::of($placeKey)->lower()->trim()->toString();
    }

    private function cleanComment(?string $comment): ?string
    {
        $comment = trim((string) $comment);

        return $comment === '' ? null : $comment;
    }
}
