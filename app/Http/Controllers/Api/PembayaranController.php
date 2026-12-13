<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PembayaranController extends Controller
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
        'transaksi_beli_id' => 'required|exists:transaksi_belis,id',
        'nominal' => 'required|numeric',
    ]);

    $validated['status_pembayaran'] = 'pending';
    $validated['waktu_bayar'] = now();

    $pembayaran = \App\Models\Pembayaran::create($validated);

    return response()->json(['success' => true, 'message' => 'Data pembayaran dibuat', 'data' => $pembayaran], 201);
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
