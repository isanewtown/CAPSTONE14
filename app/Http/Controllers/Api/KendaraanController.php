<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Kendaraan;

class KendaraanController extends Controller
{
    // GET: Ambil semua data kendaraan
    public function index()
    {
        $kendaraans = Kendaraan::all();
        return response()->json([
            'success' => true,
            'message' => 'Daftar semua kendaraan',
            'data' => $kendaraans
        ], 200);
    }

    // POST: Tambah data kendaraan baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'jenis_kendaraan' => 'required|string',
            'merk' => 'required|string',
            'model' => 'required|string',
            'tahun' => 'required|integer',
            'harga' => 'required|numeric',
            'deskripsi' => 'nullable|string',
            'status_stok' => 'nullable|in:tersedia,habis,terjual'
        ]);

        $kendaraan = Kendaraan::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Kendaraan berhasil ditambahkan',
            'data' => $kendaraan
        ], 201);
    }

    // GET: Ambil detail 1 kendaraan
    public function show($id)
    {
        $kendaraan = Kendaraan::find($id);
        if (!$kendaraan) {
            return response()->json(['success' => false, 'message' => 'Kendaraan tidak ditemukan'], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $kendaraan
        ], 200);
    }

    // PUT: Update data kendaraan
    public function update(Request $request, $id)
    {
        $kendaraan = Kendaraan::find($id);
        if (!$kendaraan) {
            return response()->json(['success' => false, 'message' => 'Kendaraan tidak ditemukan'], 404);
        }

        $kendaraan->update($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Kendaraan berhasil diupdate',
            'data' => $kendaraan
        ], 200);
    }

    // DELETE: Hapus data kendaraan
    public function destroy($id)
    {
        $kendaraan = Kendaraan::find($id);
        if (!$kendaraan) {
            return response()->json(['success' => false, 'message' => 'Kendaraan tidak ditemukan'], 404);
        }

        $kendaraan->delete();

        return response()->json([
            'success' => true,
            'message' => 'Kendaraan berhasil dihapus'
        ], 200);
    }
}