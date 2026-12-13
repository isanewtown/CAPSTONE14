<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\TransaksiBeli;

class TransaksiBeliController extends Controller
{
    public function index()
    {
        $transaksi = TransaksiBeli::all();
        return response()->json([
            'success' => true,
            'message' => 'Daftar semua transaksi',
            'data' => $transaksi
        ], 200);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kendaraan_id' => 'required|exists:kendaraans,id',
            'metode_bayar' => 'required|string',
            'nama_penerima' => 'required|string',
            'no_telp_penerima' => 'required|string',
            'alamat_kirim' => 'required|string',
        ]);

        // Otomatis mengambil user_id dari token yang sedang login
        $validated['user_id'] = $request->user()->id;
        $validated['status_transaksi'] = 'pending';

        $transaksi = TransaksiBeli::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Transaksi berhasil dibuat',
            'data' => $transaksi
        ], 201);
    }

    public function show($id)
    {
        $transaksi = TransaksiBeli::find($id);
        if (!$transaksi) return response()->json(['success' => false, 'message' => 'Data tidak ditemukan'], 404);

        return response()->json(['success' => true, 'data' => $transaksi], 200);
    }

    public function update(Request $request, $id)
    {
        $transaksi = TransaksiBeli::find($id);
        if (!$transaksi) return response()->json(['success' => false, 'message' => 'Data tidak ditemukan'], 404);

        $validated = $request->validate([
            'status_transaksi' => 'required|in:pending,dibayar,diproses,selesai,batal'
        ]);

        $transaksi->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Status transaksi berhasil diupdate',
            'data' => $transaksi
        ], 200);
    }
}