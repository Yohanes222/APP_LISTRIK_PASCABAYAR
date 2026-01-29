<?php

namespace App\Http\Controllers;

use App\Models\pelanggan;
use App\Models\penggunaan;
use Illuminate\Http\Request;

class PenggunaanController extends Controller
{
    public function index()
    {
        $penggunaan = penggunaan::with(['pelanggan', 'tagihan'])->get();
        return view('halaman.admin.penggunaan.index', compact('penggunaan'));
    }

public function create(Request $request)
{
    $pelanggan = pelanggan::orderBy('nama_pelanggan')->get();

    $meter_awal = 0;

    // kalau pelanggan sudah dipilih (dari query string)
    if ($request->id_pelanggan) {
        $penggunaanTerakhir = Penggunaan::where('id_pelanggan', $request->id_pelanggan)
            ->orderBy('tahun', 'desc')
            ->orderBy('bulan', 'desc')
            ->first();

        $meter_awal = $penggunaanTerakhir
            ? $penggunaanTerakhir->meter_akhir
            : 0;
    }

    return view(
        'halaman.admin.penggunaan.create',
        compact('pelanggan', 'meter_awal')
    );
}



    public function store(Request $request)
    {
    $validateData = $request->validate([
        'id_pelanggan' => 'required|exists:pelanggans,id',
        'bulan'        => 'required',
        'tahun'        => 'required',
        'meter_akhir'  => 'required|numeric|min:0'
    ]);

    // CEK DUPLIKASI BULAN & TAHUN
    $sudahAda = Penggunaan::where('id_pelanggan', $request->id_pelanggan)
        ->where('bulan', $request->bulan)
        ->where('tahun', $request->tahun)
        ->exists();

    if ($sudahAda) {
        return back()
            ->withInput()
            ->with('error', 'Penggunaan untuk bulan dan tahun ini sudah ada!');
    }

    // AMBIL PENGGUNAAN TERAKHIR
    $penggunaanTerakhir = Penggunaan::where('id_pelanggan', $request->id_pelanggan)
        ->orderBy('tahun', 'desc')
        ->orderBy('bulan', 'desc')
        ->first();

    // 🔑 LOGIKA METER AWAL
    $meter_awal = $penggunaanTerakhir
        ? $penggunaanTerakhir->meter_akhir
        : 0;

    // VALIDASI LOGIS
    if ($request->meter_akhir < $meter_awal) {
        return back()
            ->withInput()
            ->with('error', 'Meter akhir tidak boleh lebih kecil dari meter awal');
    }

    Penggunaan::create([
        'id_pelanggan' => $request->id_pelanggan,
        'bulan'        => $request->bulan,
        'tahun'        => $request->tahun,
        'meter_awal'   => $meter_awal,
        'meter_akhir'  => $request->meter_akhir,
    ]);

    return redirect('/penggunaan')
        ->with('success', 'Penggunaan berhasil ditambahkan');
    }


    public function edit($id)
    {
        $penggunaan = penggunaan::findOrFail($id);

        return view('halaman.admin.penggunaan.edit', compact('penggunaan'));
    }

    public function update(Request $request, $id)
    {
        $penggunaan = Penggunaan::findOrFail($id);

        $validateData = $request->validate([
            'id_pelanggan' => 'required|exists:pelanggans,id',
            'bulan'        => 'required',
            'tahun'        => 'required',
            'meter_awal'   => 'required|numeric|min:0',
            'meter_akhir'  => 'required|numeric|gte:meter_awal',
        ]);

        // CEK DUPLIKASI (KECUALI DATA YANG SEDANG DIEDIT)
        $sudahAda = Penggunaan::where('id_pelanggan', $request->id_pelanggan)
            ->where('bulan', $request->bulan)
            ->where('tahun', $request->tahun)
            ->where('id', '!=', $id)
            ->exists();

        if ($sudahAda) {
            return back()
                ->withInput()
                ->with('error', 'Penggunaan untuk bulan dan tahun ini sudah ada!');
        }

        $penggunaan->update($validateData);

        return redirect('/penggunaan')
            ->with('success', 'Penggunaan berhasil diedit');
    }


    public function destroy($id)
    {
        $penggunaan = penggunaan::findOrFail($id);

        $penggunaan->delete();

        return redirect()->back()->with('success', 'Berhasil di hapus');
    }
}