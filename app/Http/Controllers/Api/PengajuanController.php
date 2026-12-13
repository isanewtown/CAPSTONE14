<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PengajuanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
public function store(Request $request)
    {
    $validated = $request->validate([
        'tipe_pengajuan' => 'required|in:jual,tukar_tambah',
        'target_kendaraan_id' => 'nullable|exists:kendaraans,id', // Diperlukan jika tukar tambah
        'jenis_kendaraan_lama' => 'required|string',
        'merek_lama' => 'required|string',
        'model_lama' => 'required|string',
        'tahun_lama' => 'required|digits:4',
        'alamat_inspeksi' => 'required|string',
    ]);

    $validated['user_id'] = $request->user()->id; // Ambil user dari token
    $validated['status_pengajuan'] = 'pending';

    $pengajuan = \App\Models\Pengajuan::create($validated);

    return response()->json(['success' => true, 'message' => 'Pengajuan berhasil', 'data' => $pengajuan], 201);
    }
    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
