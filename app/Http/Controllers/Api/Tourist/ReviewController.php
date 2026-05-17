<?php

namespace App\Http\Controllers\Api\Tourist;

use App\Http\Controllers\Controller;
use App\Models\Review;
use App\Models\Booking;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    // GET /tourist/properties/{propertyId}/reviews
    public function index($propertyId)
    {
        $reviews = Review::with('tourist')
            ->where('id_penginapan', $propertyId)
            ->latest()
            ->get()
            ->map(fn($r) => [
                'id'         => $r->id_ulasan,
                'rating'     => $r->rating,
                'komentar'   => $r->komentar,
                'nama_tamu'  => $r->tourist->nama_lengkap ?? 'Tamu',
                'created_at' => $r->created_at?->format('d M Y'),
            ]);

        return response()->json(['data' => $reviews]);
    }

    // POST /tourist/bookings/{bookingId}/review
    public function store(Request $request, $bookingId)
    {
        $request->validate([
            'rating'   => 'required|integer|min:1|max:5',
            'komentar' => 'nullable|string|max:1000',
        ]);

        $tourist = $request->user()->tourist;
        $booking = Booking::with('room')
            ->where('id_wisatawan', $tourist->id_wisatawan)
            ->where('status_reservasi', 'selesai')
            ->findOrFail($bookingId);

        // Cek sudah pernah review penginapan ini
        $existing = Review::where('id_wisatawan', $tourist->id_wisatawan)
            ->where('id_penginapan', $booking->room->id_penginapan)
            ->exists();

        if ($existing) {
            return response()->json(['message' => 'Anda sudah memberikan ulasan untuk penginapan ini.'], 409);
        }

        $review = Review::create([
            'id_wisatawan'  => $tourist->id_wisatawan,
            'id_penginapan' => $booking->room->id_penginapan,
            'rating'        => $request->rating,
            'komentar'      => $request->komentar,
        ]);

        return response()->json([
            'message' => 'Ulasan berhasil dikirim.',
            'data'    => $review,
        ], 201);
    }
}
