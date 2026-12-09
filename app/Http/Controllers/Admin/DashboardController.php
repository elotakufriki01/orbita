<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Place;
use App\Models\PlaceBlock;
use App\Models\PlaceReview;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class DashboardController extends Controller
{
    public function index(): View
    {
        $places = Place::query()
            ->with('creator:id,name')
            ->latest()
            ->get();

        $blockedPlaces = PlaceBlock::query()
            ->latest()
            ->get();

        $blockedLookup = $blockedPlaces->pluck('place_key')->flip()->all();

        $basePlaces = collect($this->basePlaces())
            ->map(function (array $place) use ($blockedLookup): array {
                $key = Str::slug($place['n']);

                return [
                    'key' => $key,
                    'name' => $place['n'],
                    'category' => $place['c'],
                    'icon' => $this->categoryIcon($place['c']),
                    'tone' => $place['t'],
                    'lat' => (float) $place['lat'],
                    'lng' => (float) $place['lng'],
                    'blocked' => isset($blockedLookup[$key]),
                ];
            })
            ->values();

        $extraBlocked = $blockedPlaces
            ->reject(fn (PlaceBlock $block): bool => $basePlaces->contains('key', $block->place_key))
            ->values();

        $reviews = PlaceReview::query()
            ->with('user:id,name,email')
            ->latest()
            ->limit(200)
            ->get();

        $users = User::query()
            ->withCount(['placeReviews', 'placeFavorites'])
            ->orderByDesc('is_admin')
            ->latest()
            ->get();

        $comments = PlaceReview::query()
            ->with('user:id,name,email')
            ->whereNotNull('comment')
            ->where('comment', '<>', '')
            ->latest()
            ->limit(200)
            ->get();

        $totalReviews = PlaceReview::query()->count();
        $totalComments = PlaceReview::query()
            ->whereNotNull('comment')
            ->where('comment', '<>', '')
            ->count();

        $ratingsByPlace = PlaceReview::query()
            ->selectRaw('place_key, place_name, COUNT(*) as reviews_count, AVG(rating) as average_rating')
            ->groupBy('place_key', 'place_name')
            ->orderByDesc('reviews_count')
            ->get();

        $ratingBreakdown = $this->ratingBreakdown();

        return view('admin.dashboard', [
            'places' => $places,
            'basePlaces' => $basePlaces,
            'extraBlocked' => $extraBlocked,
            'blockedCount' => $blockedPlaces->count(),
            'reviews' => $reviews,
            'comments' => $comments,
            'users' => $users,
            'ratingsByPlace' => $ratingsByPlace,
            'ratingBreakdown' => $ratingBreakdown,
            'ratingMax' => max(1, (int) $ratingBreakdown->max('count')),
            'averageRating' => round((float) (PlaceReview::query()->avg('rating') ?? 0), 1),
            'totalReviews' => $totalReviews,
            'stats' => [
                'places' => $places->count() + $basePlaces->count(),
                'comments' => $totalComments,
                'ratings' => $totalReviews,
                'users' => $users->count(),
            ],
        ]);
    }

    /**
     * @return list<array<string, mixed>>
     */
    private function basePlaces(): array
    {
        $path = public_path('data/parches-base.json');

        if (! is_file($path)) {
            return [];
        }

        $places = json_decode((string) file_get_contents($path), true);

        return is_array($places) ? $places : [];
    }

    private function categoryIcon(string $category): string
    {
        return [
            'musica' => 'music',
            'bares' => 'martini',
            'comida' => 'utensils-crossed',
            'arte' => 'palette',
            'eventos' => 'calendar-days',
            'naturaleza' => 'leaf',
        ][Str::slug($category)] ?? 'map-pin';
    }

    /**
     * @return Collection<int, array{star: int, count: int}>
     */
    private function ratingBreakdown(): Collection
    {
        $totals = PlaceReview::query()
            ->selectRaw('rating, COUNT(*) as total')
            ->groupBy('rating')
            ->pluck('total', 'rating');

        return collect(range(5, 1))
            ->map(fn (int $star): array => [
                'star' => $star,
                'count' => (int) ($totals[$star] ?? 0),
            ])
            ->values();
    }
}
