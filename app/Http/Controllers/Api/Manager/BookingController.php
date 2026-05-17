<?php

namespace App\Http\Controllers\Api\Manager;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Services\Manager\BookingService;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    protected $bookingService;

    public function __construct(BookingService $bookingService)
    {
        $this->bookingService = $bookingService;
    }

    public function pending(Request $request)
    {
        $managerId = $request->user()->manager->id_pengelola;
        $bookings = $this->bookingService->getPendingBookings($managerId);

        return response()->json(['data' => $bookings]);
    }

    public function completed(Request $request)
    {
        $managerId = $request->user()->manager->id_pengelola;
        $bookings = $this->bookingService->getCompletedBookings($managerId);

        return response()->json(['data' => $bookings]);
    }

    public function show(Request $request, $bookingId)
    {
        $managerId = $request->user()->manager->id_pengelola;
        $booking = $this->bookingService->getBookingById($bookingId, $managerId);
        
        return response()->json(['data' => $booking]);
    }

    public function verifyPayment(Request $request, $bookingId)
    {
        $managerId = $request->user()->manager->id_pengelola;
        $booking = $this->bookingService->getBookingById($bookingId, $managerId);
        
        $updated = $this->bookingService->verifyPayment($booking);

        return response()->json([
            'message' => 'Pembayaran berhasil diverifikasi',
            'data' => $updated
        ]);
    }

    public function rejectPayment(Request $request, $bookingId)
    {
        $managerId = $request->user()->manager->id_pengelola;
        $booking = $this->bookingService->getBookingById($bookingId, $managerId);
        
        $updated = $this->bookingService->rejectPayment($booking);

        return response()->json([
            'message' => 'Pesanan dibatalkan',
            'data' => $updated
        ]);
    }
}
