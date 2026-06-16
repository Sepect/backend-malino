<?php

namespace App\Services\Manager;

use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Support\Facades\DB;

class BookingService
{
    public function getPendingBookings($managerId)
    {
        $this->autoCancelExpiredBookings();

        return Booking::whereHas('room.property', function ($query) use ($managerId) {
                $query->where('id_pengelola', $managerId);
            })
            ->whereIn('status_reservasi', ['menunggu_pembayaran', 'menunggu_konfirmasi'])
            ->with(['tourist', 'room.property', 'payment'])
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public function getCompletedBookings($managerId)
    {
        $this->autoCancelExpiredBookings();

        return Booking::whereHas('room.property', function ($query) use ($managerId) {
                $query->where('id_pengelola', $managerId);
            })
            ->whereIn('status_reservasi', ['terkonfirmasi', 'selesai', 'dibatalkan'])
            ->with(['tourist', 'room.property', 'payment'])
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public function getBookingById($bookingId, $managerId)
    {
        $this->autoCancelExpiredBookings();

        return Booking::whereHas('room.property', function ($query) use ($managerId) {
                $query->where('id_pengelola', $managerId);
            })
            ->with(['tourist', 'room.property', 'payment'])
            ->findOrFail($bookingId);
    }

    public function verifyPayment(Booking $booking)
    {
        $booking->update(['status_reservasi' => 'terkonfirmasi']);
        // Here we could trigger an FCM Notification to the tourist
        return $booking;
    }

    public function rejectPayment(Booking $booking)
    {
        $booking->update(['status_reservasi' => 'dibatalkan']);
        // Here we could trigger an FCM Notification to the tourist
        return $booking;
    }

    public function getEarnings($managerId)
    {
        $currentMonth = date('m');
        $currentYear = date('Y');

        $totalEarnings = Booking::whereHas('room.property', function ($query) use ($managerId) {
                $query->where('id_pengelola', $managerId);
            })
            ->whereIn('status_reservasi', ['selesai', 'terkonfirmasi'])
            ->sum('total_harga');

        $totalEarningsMonth = Booking::whereHas('room.property', function ($query) use ($managerId) {
                $query->where('id_pengelola', $managerId);
            })
            ->whereIn('status_reservasi', ['selesai', 'terkonfirmasi'])
            ->whereMonth('created_at', $currentMonth)
            ->whereYear('created_at', $currentYear)
            ->sum('total_harga');

        $activeBookingsCount = Booking::whereHas('room.property', function ($query) use ($managerId) {
                $query->where('id_pengelola', $managerId);
            })
            ->whereIn('status_reservasi', ['menunggu_konfirmasi', 'terkonfirmasi'])
            ->count();

        // Get monthly breakdown
        $monthlyEarnings = Booking::select(
                DB::raw('MONTH(created_at) as month'),
                DB::raw('SUM(total_harga) as total')
            )
            ->whereHas('room.property', function ($query) use ($managerId) {
                $query->where('id_pengelola', $managerId);
            })
            ->whereIn('status_reservasi', ['selesai', 'terkonfirmasi'])
            ->whereYear('created_at', $currentYear)
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        // Get property breakdown
        $propertyBreakdown = Booking::select(
                'penginapan.nama_penginapan',
                DB::raw('COUNT(reservasi.id_reservasi) as total_pesanan'),
                DB::raw('SUM(reservasi.total_harga) as total_pendapatan')
            )
            ->join('kamar', 'kamar.id_kamar', '=', 'reservasi.id_kamar')
            ->join('penginapan', 'penginapan.id_penginapan', '=', 'kamar.id_penginapan')
            ->where('penginapan.id_pengelola', $managerId)
            ->whereIn('reservasi.status_reservasi', ['selesai', 'terkonfirmasi'])
            ->groupBy('penginapan.id_penginapan', 'penginapan.nama_penginapan')
            ->orderByDesc('total_pendapatan')
            ->get();

        // Get recent transactions
        $recentTransactions = Booking::whereHas('room.property', function ($query) use ($managerId) {
                $query->where('id_pengelola', $managerId);
            })
            ->with(['room.property'])
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        return [
            'total_earnings' => $totalEarnings,
            'total_earnings_month' => $totalEarningsMonth,
            'active_bookings' => $activeBookingsCount,
            'monthly_earnings' => $monthlyEarnings,
            'property_breakdown' => $propertyBreakdown,
            'recent_transactions' => $recentTransactions
        ];
    }

    private function autoCancelExpiredBookings()
    {
        Booking::where('status_reservasi', 'menunggu_pembayaran')
            ->where('created_at', '<', now()->subHour())
            ->update(['status_reservasi' => 'dibatalkan']);
    }
}
