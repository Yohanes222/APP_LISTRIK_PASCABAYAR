<?php

namespace App\Http\Controllers;

use App\Models\pelanggan;
use App\Models\pembayaran;
use App\Models\tagihan;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $total_pelanggan = pelanggan::count();

        $pembayaranBulanIni = pembayaran::whereYear('tanggal_pembayaran', now()->year)
            ->whereMonth('tanggal_pembayaran', now()->month)
            ->sum('total_bayar');
        //tagihanBelumLunas
        $tagihanBelumLunas = tagihan::where('status_pembayaran', 0)->count();
        //tagihan sudah lunas (status 2)
        $tagihansudahLunas = tagihan::where('status_pembayaran', 2)->count();

        //data tagihan
        $tagihanTerbaru = Tagihan::with('pelanggan')
            ->latest()
            ->take(10)
            ->get();

        // Data grafik (contoh sederhana)
        $bulan = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];

        $totalPembayaranPerBulan = pembayaran::selectRaw(
            'MONTH(tanggal_pembayaran) as bulan, SUM(total_bayar) as total'
        )
            ->whereYear('tanggal_pembayaran', now()->year)
            ->groupByRaw('MONTH(tanggal_pembayaran)')
            ->orderByRaw('MONTH(tanggal_pembayaran)')
            ->pluck('total')
            ->toArray();


        return view('halaman.admin.dashboard', compact(
            'total_pelanggan',
            'pembayaranBulanIni',
            'tagihanBelumLunas',
            'tagihanTerbaru',
            'bulan',
            'totalPembayaranPerBulan',
            'tagihansudahLunas'
        ));
    }
}
