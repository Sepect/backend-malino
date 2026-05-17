<?php

namespace App\Http\Controllers\Api\Manager;

use App\Http\Controllers\Controller;
use App\Models\Property;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function index(Request $request, $propertyId)
    {
        $managerId = $request->user()->manager->id_pengelola;
        $property = Property::where('id_pengelola', $managerId)->findOrFail($propertyId);

        $reviews = $property->reviews()
            ->with('tourist.user')
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($review) {
                return [
                    'id_ulasan' => $review->id_ulasan,
                    'rating' => $review->rating,
                    'komentar' => $review->komentar,
                    'tanggal_ulasan' => $review->tanggal_ulasan ?? $review->created_at?->format('d M Y'),
                    'foto_ulasan' => $review->foto_ulasan,
                    'reviewer_name' => $review->tourist?->user?->name ?? 'Wisatawan Anonim',
                ];
            });

        $totalReviews = $reviews->count();
        $avgRating = $totalReviews > 0 ? round($reviews->avg('rating'), 1) : 0;

        // Rating breakdown
        $breakdown = [];
        for ($i = 1; $i <= 5; $i++) {
            $breakdown[$i] = $reviews->where('rating', $i)->count();
        }

        return response()->json([
            'data' => [
                'reviews' => $reviews,
                'total' => $totalReviews,
                'avg_rating' => $avgRating,
                'breakdown' => $breakdown,
            ]
        ]);
    }
}
