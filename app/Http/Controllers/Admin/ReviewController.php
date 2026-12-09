<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PlaceReview;
use Illuminate\Http\JsonResponse;

class ReviewController extends Controller
{
    public function destroy(PlaceReview $review): JsonResponse
    {
        $review->delete();

        return response()->json([
            'message' => 'Comentario eliminado.',
            'id' => $review->id,
            'place_key' => $review->place_key,
        ]);
    }
}
