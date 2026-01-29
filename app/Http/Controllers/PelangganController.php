<?php

namespace App\Http\Controllers;

use App\Models\pelanggan;
use App\Models\tagihan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PelangganController extends Controller
{
    public function index()
    {
        $pelanggan = pelanggan::with('tarif')->get();
        return view('halaman.admin.pelanggan.index', compact('pelanggan'));
    }


    public function destroy($id)
    {
        $pelanggan = pelanggan::findOrFail($id);

        $pelanggan->delete();

        return redirect()->back()->with('success', 'Pelanggan berhasil dihapus');
    }


    public function pelangganDashboard()
    {
        $bulan = now()->month;
        $tahun = now()->year;

        $userPelanggan = Auth::guard('pelanggan')->user();

        $tagihan = tagihan::with('penggunaan')
            ->where('id_pelanggan', $userPelanggan->id)
            ->orderBy('tahun', 'desc')
            ->orderBy('bulan', 'desc')
            ->get();

        $jumlahBelumBayar = $tagihan->where('status_pembayaran', 0)->count();

        $pemakaianBulanIni = $tagihan
            ->where('bulan', $bulan)
            ->where('tahun', $tahun)
            ->sum('jumlah_meter');

        $periode = now()->translatedFormat('F Y');

        return view(
            'halaman.user.dashboard.index',
            compact('userPelanggan', 'tagihan', 'jumlahBelumBayar', 'pemakaianBulanIni', 'periode')
        );
    }
}