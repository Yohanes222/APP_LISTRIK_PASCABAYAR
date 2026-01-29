<?php

namespace App\Http\Controllers;

use App\Models\pelanggan;
use App\Models\tarif;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class DaftarPelangganController extends Controller
{
    public function register()
    {
        $tarif = tarif::select('id', 'daya', 'tarif_per_kwh')->orderBy('daya')->get();
        return view('halaman.daftar_pelanggan', compact('tarif'));
    }

    public function store(Request $request)
    {
        $validationData = $request->validate([
            'username'          => 'required|unique:pelanggans,username',
            'password'          => 'required|min:6|confirmed',
            'nomor_kwh'         => 'required|numeric|unique:pelanggans,nomor_kwh',
            'nama_pelanggan'    => 'required|string|max:100',
            'alamat'            => 'required|string',
            'id_tarif'          => 'required'
        ]);

        // dd($validationData);

        pelanggan::create([
            'username'        => $request->username,
            'password'        => Hash::make($request->password),
            'nomor_kwh'       => $request->nomor_kwh,
            'nama_pelanggan'  => $request->nama_pelanggan,
            'alamat'          => $request->alamat,
            'id_tarif'        => $request->id_tarif,
        ]);

        // Redirect
        return redirect('/login/pelanggan')->with('success', 'Pendaftaran berhasil!');

    }

}