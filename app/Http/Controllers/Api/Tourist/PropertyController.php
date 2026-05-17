<?php

namespace App\Http\Controllers\Api\Tourist;

use App\Http\Controllers\Controller;
use App\Models\Property;
use Illuminate\Http\Request;

class PropertyController extends Controller
{
    // GET /tourist/properties - Daftar semua penginapan + rating rata-rata
    public function index(Request $request)
    {
        $query = Property::with(['rooms', 'reviews', 'manager'])
            ->withCount('rooms')
            ->withAvg('reviews', 'rating');

        if ($request->filled('search')) {
            $query->where('nama_penginapan', 'like', '%' . $request->search . '%');
        }

        $properties = $query->latest()->get()->map(fn($p) => $this->formatProperty($p));

        return response()->json(['data' => $properties]);
    }

    // GET /tourist/properties/{id} - Detail penginapan + daftar kamar
    public function show(Request $request, $id)
    {
        $property = Property::with(['reviews.tourist', 'manager'])
            ->with(['rooms' => function ($query) use ($request) {
                if ($request->filled('checkin') && $request->filled('checkout')) {
                    $checkin = $request->checkin;
                    $checkout = $request->checkout;
                    
                    $query->whereDoesntHave('bookings', function ($q) use ($checkin, $checkout) {
                        $q->whereIn('status_reservasi', ['menunggu_pembayaran', 'menunggu_konfirmasi', 'terkonfirmasi'])
                          ->where(function ($q2) use ($checkin, $checkout) {
                              $q2->whereBetween('tgl_checkin', [$checkin, $checkout])
                                 ->orWhereBetween('tgl_checkout', [$checkin, $checkout])
                                 ->orWhere(function ($q3) use ($checkin, $checkout) {
                                     $q3->where('tgl_checkin', '<=', $checkin)
                                        ->where('tgl_checkout', '>=', $checkout);
                                 });
                          });
                    });
                }
            }])
            ->withAvg('reviews', 'rating')
            ->findOrFail($id);

        return response()->json(['data' => $this->formatProperty($property, true)]);
    }

    private function formatProperty(Property $property, bool $withRooms = false): array
    {
        $BASE = 'http://192.168.1.193:8000/storage/';
        $fotos = is_array($property->foto) ? array_map(fn($f) => $BASE . $f, $property->foto) : [];
        $rating = round($property->reviews_avg_rating ?? 0, 1);
        $reviewCount = $property->reviews->count();

        $data = [
            'id'              => $property->id_penginapan,
            'nama_penginapan' => $property->nama_penginapan,
            'deskripsi'       => $property->deskripsi,
            'alamat_lengkap'  => $property->alamat_lengkap,
            'titik_koordinat' => $property->titik_koordinat,
            'foto'            => $fotos,
            'foto_utama'      => $fotos[0] ?? null,
            'rating'          => $rating,
            'jumlah_ulasan'   => $reviewCount,
            'jumlah_kamar'    => $property->rooms_count ?? $property->rooms->count(),
            'harga_mulai'     => $property->rooms->min('harga'),
        ];

        if ($withRooms) {
            $data['kamar'] = $property->rooms->map(fn($r) => [
                'id'         => $r->id_kamar,
                'tipe_kamar' => $r->tipe_kamar,
                'kapasitas'  => $r->kapasitas,
                'harga'      => $r->harga,
                'fasilitas'  => $r->fasilitas,
                'foto'       => is_array($r->foto) ? array_map(fn($f) => $BASE . $f, $r->foto) : [],
                'foto_utama' => is_array($r->foto) && count($r->foto) ? $BASE . $r->foto[0] : null,
            ]);
            $data['ulasan'] = $property->reviews->take(5)->map(fn($rev) => [
                'id'           => $rev->id_ulasan,
                'rating'       => $rev->rating,
                'komentar'     => $rev->komentar,
                'nama_tamu'    => $rev->tourist->nama_lengkap ?? 'Tamu',
                'created_at'   => $rev->created_at?->format('d M Y'),
            ]);
        }

        return $data;
    }
}
