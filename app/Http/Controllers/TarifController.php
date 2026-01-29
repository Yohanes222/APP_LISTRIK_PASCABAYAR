<?php

namespace App\Http\Controllers;

use App\Models\tarif;
use Illuminate\Http\Request;

use function Laravel\Prompts\alert;

class TarifController extends Controller
{
    public function index()
    {
        $tarif = tarif::withCount('pelanggan')->get();
        return view('halaman.admin.tarif.index', compact('tarif'));
    }

    public function create()
    {
        return view('halaman.admin.tarif.create');
    }

    public function store(Request $request)
    {
        $validationData = $request->validate([
            'daya' => 'required|unique:tarifs,daya',
            'tarif_per_kwh' => 'required'
        ],[
            'daya.unique' => 'Daya sudah terdaftar.'
        ]);

        tarif::create($validationData);

        return redirect('/tarif')
            ->with('success', 'Tarif berhasil ditambahkan');
    }


    public function edit($id)
    {
        $tarif = tarif::findOrFail($id);
        return view('halaman.admin.tarif.edit', compact('tarif'));        
    }

    public function update(Request $request, $id)
    {
        $tarif = tarif::findOrFail($id);

        $validated = $request->validate([
            'daya'  => 'required|unique:tarifs,daya,' . $tarif->id,
            'tarif_per_kwh' => 'required',
        ],[
            'daya.unique' => 'Daya sudah terdaftar.'
        ]);

        $tarif->update($validated);

        return redirect('/tarif')
            ->with('success', 'Tarif berhasil diedit');
    }

    public function destroy($id)
    {
        $tarif = tarif::findOrFail($id);

        $tarif->delete();
        return redirect()->back()->with('success', 'Tarif berhasil dihapus');
    }
}