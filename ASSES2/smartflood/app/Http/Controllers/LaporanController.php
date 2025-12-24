<?php

namespace App\Http\Controllers;

use App\Models\Laporan;
use App\Models\LokasiSensor;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index() {
        $laporans = Laporan::with('lokasiSensor')->latest()->get();
        return view('laporan.index', compact('laporans'));
    }

    public function create() {
        $lokasis = LokasiSensor::all();
        return view('laporan.create', compact('lokasis'));
    }

    public function store(Request $request) {
        $request->validate([
            'nama_lokasi' => 'required',
            'ketinggian_air' => 'required|integer',
            'deskripsi' => 'required',
            'foto_bukti' => 'required|image|max:2048',
        ]);

        $lokasi = LokasiSensor::firstOrCreate(
            ['nama_lokasi' => $request->nama_lokasi],
            ['kecamatan' => 'Update Manual', 'deskripsi' => 'Input dari laporan user']
        );

        $path = $request->file('foto_bukti')->store('uploads/laporan', 'public');

        $status = 'Aman';
        if($request->ketinggian_air >= 150) $status = 'Bahaya';
        elseif($request->ketinggian_air >= 80) $status = 'Waspada';

        Laporan::create([
            'user_id' => auth()->id(),
            'lokasi_sensor_id' => $lokasi->id, 
            'ketinggian_air' => $request->ketinggian_air,
            'status_risiko' => $status,
            'deskripsi' => $request->deskripsi,
            'foto_bukti' => $path,
        ]);

        return redirect()->route('laporan.index')->with('success', 'Laporan masuk!');
    }
}