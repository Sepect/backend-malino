<?php

namespace App\Http\Controllers\Api\Tourist;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BookingController extends Controller
{
    // GET /tourist/bookings - Riwayat reservasi wisatawan
    public function index(Request $request)
    {
        $this->autoCancelExpiredBookings();

        $tourist = $request->user()->tourist;

        if (!$tourist) {
            return response()->json(['data' => []]);
        }

        $bookings = Booking::with(['room.property.manager', 'payment'])
            ->where('id_wisatawan', $tourist->id_wisatawan)
            ->latest()
            ->get()
            ->map(fn($b) => $this->formatBooking($b));

        return response()->json(['data' => $bookings]);
    }

    // GET /tourist/bookings/{id} - Detail reservasi
    public function show(Request $request, $id)
    {
        $this->autoCancelExpiredBookings();

        $tourist = $request->user()->tourist;
        $booking = Booking::with(['room.property.manager', 'payment'])
            ->where('id_wisatawan', $tourist->id_wisatawan)
            ->findOrFail($id);

        return response()->json(['data' => $this->formatBooking($booking, true)]);
    }

    // POST /tourist/bookings - Buat reservasi baru
    public function store(Request $request)
    {
        $request->validate([
            'id_kamar' => 'required|exists:kamar,id_kamar',
            'tgl_checkin' => 'required|date|after_or_equal:today',
            'tgl_checkout' => 'required|date|after:tgl_checkin',
        ]);

        $tourist = $request->user()->tourist;
        if (!$tourist) {
            return response()->json(['message' => 'Profil wisatawan tidak ditemukan.'], 403);
        }

        $room = Room::findOrFail($request->id_kamar);
        $checkin = \Carbon\Carbon::parse($request->tgl_checkin);
        $checkout = \Carbon\Carbon::parse($request->tgl_checkout);
        $lama = $checkin->diffInDays($checkout);
        $total = $room->harga * $lama;

        // Cek ketersediaan kamar (tidak ada booking aktif yang overlap)
        $conflict = Booking::where('id_kamar', $room->id_kamar)
            ->whereIn('status_reservasi', ['menunggu_pembayaran', 'terkonfirmasi'])
            ->where(function ($q) use ($request) {
                $q->whereBetween('tgl_checkin', [$request->tgl_checkin, $request->tgl_checkout])
                    ->orWhereBetween('tgl_checkout', [$request->tgl_checkin, $request->tgl_checkout])
                    ->orWhere(fn($q2) => $q2->where('tgl_checkin', '<=', $request->tgl_checkin)
                        ->where('tgl_checkout', '>=', $request->tgl_checkout));
            })->exists();

        if ($conflict) {
            return response()->json(['message' => 'Kamar tidak tersedia untuk tanggal yang dipilih.'], 409);
        }

        $booking = Booking::create([
            'id_kamar' => $room->id_kamar,
            'id_wisatawan' => $tourist->id_wisatawan,
            'tgl_checkin' => $request->tgl_checkin,
            'tgl_checkout' => $request->tgl_checkout,
            'total_harga' => $total,
            'lama_reservasi' => $lama,
            'status_reservasi' => 'menunggu_pembayaran',
        ]);

        return response()->json([
            'message' => 'Reservasi berhasil dibuat.',
            'data' => $this->formatBooking($booking->load(['room.property.manager', 'payment'])),
        ], 201);
    }

    // POST /tourist/bookings/{id}/pay - Upload bukti pembayaran
    public function pay(Request $request, $id)
    {
        $request->validate([
            'bukti_transfer' => 'required|file|mimes:jpg,jpeg,png,pdf|max:5120',
        ]);

        $tourist = $request->user()->tourist;
        $booking = Booking::where('id_wisatawan', $tourist->id_wisatawan)
            ->where('status_reservasi', 'menunggu_pembayaran')
            ->findOrFail($id);

        $path = $request->file('bukti_transfer')->store('payments', 'public');

        $booking->payment()->updateOrCreate(
            ['id_reservasi' => $booking->id_reservasi],
            ['tgl_bayar' => now(), 'bukti_transfer' => $path]
        );

        $booking->update(['status_reservasi' => 'menunggu_konfirmasi']);

        return response()->json([
            'message' => 'Bukti pembayaran berhasil diunggah. Menunggu konfirmasi.',
            'data' => $this->formatBooking($booking->fresh(['room.property.manager', 'payment'])),
        ]);
    }

    // POST /tourist/bookings/{id}/cancel - Batalkan reservasi (hanya jika belum dibayar)
    public function cancel(Request $request, $id)
    {
        $tourist = $request->user()->tourist;
        $booking = Booking::where('id_wisatawan', $tourist->id_wisatawan)
            ->where('status_reservasi', 'menunggu_pembayaran')
            ->findOrFail($id);

        $booking->update(['status_reservasi' => 'dibatalkan']);

        return response()->json([
            'message' => 'Reservasi berhasil dibatalkan.',
            'data' => $this->formatBooking($booking->fresh(['room.property.manager', 'payment'])),
        ]);
    }

    private function autoCancelExpiredBookings()
    {
        Booking::where('status_reservasi', 'menunggu_pembayaran')
            ->where('created_at', '<', now()->subHour())
            ->update(['status_reservasi' => 'dibatalkan']);
    }

    private function formatBooking(Booking $booking, bool $detail = false): array
    {
        $BASE = 'https://malino.sepect.online/storage/';
        $room = $booking->room;
        $prop = $room?->property;
        $pay = $booking->payment;

        $fotos = is_array($room?->foto) ? array_map(fn($f) => $BASE . $f, $room->foto) : [];

        $data = [
            'id' => $booking->id_reservasi,
            'tgl_checkin' => $booking->tgl_checkin,
            'tgl_checkout' => $booking->tgl_checkout,
            'lama_reservasi' => $booking->lama_reservasi,
            'total_harga' => $booking->total_harga,
            'status_reservasi' => $booking->status_reservasi,
            'kamar' => [
                'id' => $room?->id_kamar,
                'tipe_kamar' => $room?->tipe_kamar,
                'harga' => $room?->harga,
                'foto_utama' => $fotos[0] ?? null,
            ],
            'penginapan' => [
                'id' => $prop?->id_penginapan,
                'nama_penginapan' => $prop?->nama_penginapan,
                'alamat_lengkap' => $prop?->alamat_lengkap,
                'pengelola' => $prop?->manager ? [
                    'nama_bank' => $prop->manager->nama_bank,
                    'no_rekening' => $prop->manager->no_rekening,
                    'nama_pemilik_rekening' => $prop->manager->nama_pemilik_rekening,
                ] : null,
            ],
            'pembayaran' => $pay ? [
                'tgl_bayar' => $pay->tgl_bayar,
                'bukti_transfer' => $pay->bukti_transfer ? $BASE . $pay->bukti_transfer : null,
            ] : null,
        ];

        return $data;
    }
}
