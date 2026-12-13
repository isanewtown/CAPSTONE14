<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Booking;

class BookingController extends Controller
{
    public function index()
    {
        $bookings = Booking::all();
        return response()->json([
            'success' => true,
            'message' => 'Daftar semua booking',
            'data' => $bookings
        ], 200);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kendaraan_id' => 'required|exists:kendaraans,id', // Memastikan ID kendaraan ada di database
            'tanggal_booking' => 'required|date',
        ]);

        // Otomatis mengambil user_id dari token yang sedang login
        $validated['user_id'] = $request->user()->id;
        $validated['status_booking'] = 'pending';

        $booking = Booking::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Booking berhasil dibuat',
            'data' => $booking
        ], 201);
    }

    public function show($id)
    {
        $booking = Booking::find($id);
        if (!$booking) return response()->json(['success' => false, 'message' => 'Data tidak ditemukan'], 404);

        return response()->json(['success' => true, 'data' => $booking], 200);
    }

    public function update(Request $request, $id)
    {
        $booking = Booking::find($id);
        if (!$booking) return response()->json(['success' => false, 'message' => 'Data tidak ditemukan'], 404);

        // Biasanya yang diupdate oleh admin hanya statusnya
        $validated = $request->validate([
            'status_booking' => 'required|in:pending,dikonfirmasi,selesai,batal'
        ]);

        $booking->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Status booking berhasil diupdate',
            'data' => $booking
        ], 200);
    }

    public function destroy($id)
    {
        $booking = Booking::find($id);
        if (!$booking) return response()->json(['success' => false, 'message' => 'Data tidak ditemukan'], 404);

        $booking->delete();
        return response()->json(['success' => true, 'message' => 'Booking berhasil dihapus'], 200);
    }
}