<?php

namespace App\Http\Controllers;

use App\Models\pembayaran;
use App\Models\penggunaan;
use App\Models\tagihan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TagihanController extends Controller
{
    public function store($id_penggunaan)
    {
        // Ambil data penggunaan
        $penggunaan = penggunaan::findOrFail($id_penggunaan);

        // 🔒 CEK: tagihan sudah ada atau belum
        $sudahAda = tagihan::where('id_penggunaan', $penggunaan->id)->exists();

        if ($sudahAda) {
            return back()->with('error', 'Tagihan untuk periode ini sudah dibuat');
        }

        if ($penggunaan->meter_akhir < $penggunaan->meter_awal) {
            return back()->with('error', 'Meter akhir tidak boleh lebih kecil dari meter awal');
        }

        $jumlah_meter = $penggunaan->meter_akhir - $penggunaan->meter_awal;

        // Simpan tagihan
        tagihan::create([
            'id_penggunaan' => $penggunaan->id,
            'id_pelanggan' => $penggunaan->id_pelanggan,
            'bulan' => $penggunaan->bulan,
            'tahun' => $penggunaan->tahun,
            'jumlah_meter' => $jumlah_meter,
            'status_pembayaran' => 0,
        ]);

        return back()->with('success', 'Tagihan berhasil dibuat');
    }



    public function tagihanPelanggan($id)
    {
        $tagihan = tagihan::findOrFail($id);

        return view('halaman.user.bayar.pembayaran', compact('tagihan'));
    }




    public function bayarPelanggan(Request $request, $id)
    {
        //ambil user yg sedang login
        $auth = Auth::guard('pelanggan')->user();

        // pastikan tagihan milik pelanggan yg login
        $tagihan = Tagihan::with('pelanggan.tarif')
            ->where('id', $id)
            ->where('id_pelanggan', $auth->id)
            ->firstOrFail();

        // cegah bayar dobel (jika status bukan 0 berarti sudah diproses)
        if ($tagihan->status_pembayaran != 0) {
            return back()->with('error', 'Tagihan sudah diproses atau dibayar');
        }

        $request->validate([
            'biaya_admin' => 'required|numeric|min:0',
        ]);

        DB::transaction(function () use ($tagihan, $request, $auth) {

            // ===== PERHITUNGAN  =====
            $subtotal = $tagihan->jumlah_meter * $tagihan->pelanggan->tarif->tarif_per_kwh;
            $totalBayar = $subtotal + $request->biaya_admin;

            $buktiNama = null;
            if ($request->hasFile('bukti_pembayaran')) {
                $file = $request->file('bukti_pembayaran');
                $buktiNama = time() . '_' . $file->getClientOriginalName();
                $file->storeAs('public/bukti_pembayaran', $buktiNama);
            }

            // simpan pembayaran
            Pembayaran::create([
                'id_tagihan' => $tagihan->id,
                'id_pelanggan' => $tagihan->id_pelanggan,
                'bulan' => $tagihan->bulan,
                'tanggal_pembayaran' => now(),
                'biaya_admin' => $request->biaya_admin,
                'total_bayar' => $totalBayar,
                'id_user' => $auth->id_pelanggan,
            ]);

            // update status tagihan
            $updateData = [
                'total_bayar' => $subtotal, // simpan murni tanpa admin
                'status_pembayaran' => 1,
                'catatan_pembayaran' => $request->catatan,
                'tanggal_upload' => now(),
                'bukti_pembayaran' => $buktiNama
            ];

            // dd($updateData);

            // Update tagihan
            $tagihan->update($updateData);
        });

        return redirect('/dashboard/pelanggan')->with('success', 'Pembayaran berhasil');
    }
}
