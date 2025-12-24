<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Laporan;
use Illuminate\Http\Request;

class LaporanApiController extends Controller
{
    public function index()
    {
        $laporans = Laporan::with('lokasiSensor')->get();
        return response()->json($laporans);
    }

    public function store(Request $request)
    {
        $request->validate([
            'lokasi_sensor_id' => 'required',
            'ketinggian_air' => 'required|integer',
            'status_risiko' => 'required',
            'deskripsi' => 'required',
            'foto_bukti' => 'nullable|mimes:jpg,png,pdf|max:2048',
        ]);

        $path = null;
        if ($request->hasFile('foto_bukti')) {
            $path = $request->file('foto_bukti')->store('uploads/laporan', 'public');
        }

        $laporan = Laporan::create([
            'user_id' => auth()->id(),
            'lokasi_sensor_id' => $request->lokasi_sensor_id,
            'ketinggian_air' => $request->ketinggian_air,
            'status_risiko' => $request->status_risiko,
            'deskripsi' => $request->deskripsi,
            'foto_bukti' => $path,
        ]);

        return response()->json(['message' => 'Laporan berhasil dibuat', 'data' => $laporan], 201);
    }
}