<?php

namespace App\Http\Controllers;

use App\Models\Tagihan;
use App\Models\Pembayaran;
use App\Models\Penggunaan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class PembayaranController extends Controller
{
    public function index()
    {
        $user = Auth::guard('pelanggan')->user();

        $penggunaan = Penggunaan::with([
            'tagihan',
            'pelanggan.tarif'
        ])
            ->where('id_pelanggan', $user->id)
            ->get();

        return view('halaman.user.bayar.index', compact('penggunaan'));
    }

    public function struk($id)
    {
        $auth = Auth::guard('pelanggan')->user();

        $pembayaran = Pembayaran::with('tagihan.pelanggan.tarif')
            ->where('id', $id)
            ->where('id_pelanggan', $auth->id)
            ->firstOrFail();

        // dd($pembayaran->tagihan);

        // dd($pembayaran);

        // JIKA BANK BELUM ADA, SET DEFAULT
        $bank = $pembayaran->bank ?? 'bca';

        // PREFIX VA
        $prefixVA = [
            'bca'     => '30300',
            'mandiri' => '70012',
            'bni'     => '88008',
            'bri'     => '90010',
            'bsi'     => '45123',
        ];

        // GENERATE VA
        $virtualAccount = $pembayaran->virtual_account
            ?? ($prefixVA[$bank] . $pembayaran->tagihan->pelanggan->nomor_kwh);

        return view('halaman.user.bayar.struk', compact(
            'pembayaran',
            'bank',
            'virtualAccount'
        ));
    }

    /**
     * Fungsi Bayar Baru: Upload Bukti + Create Pembayaran + Update Tagihan
     */
    public function bayar(Request $request, $id)
    {
        // 1. Validasi Input (File wajib ada)
        $request->validate([
            'bukti_pembayaran' => 'required|file|mimes:jpg,jpeg,png,pdf|max:5120', // Max 5MB
            'catatan'          => 'nullable|string|max:500',
            'bank'             => 'nullable|string', // Pastikan form HTML punya name="bank"
        ]);

        // 2. Ambil Data Tagihan
        $tagihan = Tagihan::with('pelanggan.tarif')->findOrFail($id);

        // 3. Cek Kepemilikan (Keamanan: Cek apakah tagihan milik user yang login)
        if ($tagihan->id_pelanggan != Auth::guard('pelanggan')->id()) {
            return back()->with('error', 'Anda tidak memiliki akses ke tagihan ini.');
        }

        // 4. Cek Status agar tidak bayar 2x
        if ($tagihan->status_pembayaran != 0) {
            return back()->with('error', 'Tagihan ini sudah diproses sebelumnya.');
        }

        // 5. Proses Upload File Bukti
        if ($request->hasFile('bukti_pembayaran')) {
            $file = $request->file('bukti_pembayaran');
            // Buat nama file unik: timestamp_id_tagihan.ext
            $fileName = time() . '_' . $tagihan->id . '.' . $file->getClientOriginalExtension();

            // Simpan file ke storage/app/public/bukti_pembayaran
            $file->storeAs('bukti_pembayaran', $fileName, 'public');
        } else {
            return back()->with('error', 'Wajib melampirkan bukti pembayaran.');
        }

        // 6. Hitung Total Bayar
        $biayaAdmin = 2500;
        $subtotal = $tagihan->jumlah_meter * $tagihan->pelanggan->tarif->tarif_per_kwh;
        $totalBayar = $subtotal + $biayaAdmin;

        // 7. Update Data Tagihan (Simpan nama file, catatan, dan ubah status)
        // Status 1 = Menunggu Verifikasi
        $tagihan->update([
            'bukti_pembayaran'   => $fileName,
            'catatan_pembayaran' => $request->catatan,
            'tanggal_upload'     => now(),
            'status_pembayaran'  => 1,
        ]);

        // 8. Buat Record di Tabel Pembayaran (Agar bisa cetak struk)
        // Jika form HTML tidak mengirim 'bank', defaultkan ke 'bca'
        $pembayaran = Pembayaran::create([
            'id_tagihan'         => $tagihan->id,
            'id_pelanggan'       => $tagihan->id_pelanggan,
            'bank'               => $request->bank ?? 'bca',
            'virtual_account'    => $request->virtual_account ?? null,
            'tanggal_pembayaran' => now(),
            'total_bayar'        => $totalBayar,
        ]);

        // 9. Redirect ke Halaman Struk
        return redirect('/pembayaran/pelanggan/struk/' . $pembayaran->id)
            ->with('success', 'Pembayaran berhasil diupload. Menunggu verifikasi admin.');
    }

    /**
     * Fungsi Upload Bukti Terpisah (Opsional, jika masih digunakan di route lain)
     */
    public function uploadBukti(Request $request, $id)
    {
        $request->validate([
            'bukti_pembayaran' => 'required|file|mimes:jpg,jpeg,png,pdf|max:5120',
            'catatan'          => 'nullable|string|max:500',
        ]);

        try {
            $tagihan = Tagihan::findOrFail($id);

            if ($tagihan->id_pelanggan != Auth::guard('pelanggan')->id()) {
                return redirect()->back()->with('error', 'Akses ditolak.');
            }

            if ($tagihan->status_pembayaran != 0) {
                return redirect()->back()->with('error', 'Tagihan ini sudah diproses!');
            }

            if ($tagihan->bukti_pembayaran) {
                Storage::disk('public')->delete('bukti_pembayaran/' . $tagihan->bukti_pembayaran);
            }

            $file     = $request->file('bukti_pembayaran');
            $fileName = time() . '_' . $id . '.' . $file->getClientOriginalExtension();
            $file->storeAs('bukti_pembayaran', $fileName, 'public');

            $tagihan->update([
                'bukti_pembayaran'   => $fileName,
                'catatan_pembayaran' => $request->catatan,
                'tanggal_upload'     => now(),
                'status_pembayaran'  => 1, // Menunggu Verifikasi
            ]);

            return redirect()->back()->with('success', 'Bukti pembayaran berhasil diupload!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Verifikasi bukti pembayaran oleh admin
     */
    public function verifikasiBukti(Request $request, $id)
    {
        try {
            $tagihan = Tagihan::findOrFail($id);

            // Status mapping:
            // 2 = Lunas/Terverifikasi
            // 3 = Ditolak
            // 0 = Kembali ke Belum Bayar (optional)
            if ($request->action === 'approve') {
                $status = 2;
                $message = 'Pembayaran telah diverifikasi!';
            } elseif ($request->action === 'reject') {
                $status = 3;
                $message = 'Pembayaran ditolak!';
            } else {
                $status = 0;
                $message = 'Status pembayaran diperbarui.';
            }

            $tagihan->update([
                'status_pembayaran' => $status,
                'catatan_admin'     => $request->catatan_admin ?? null,
            ]);

            return redirect()->back()->with('success', $message);
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Download bukti pembayaran (admin)
     */
    public function downloadBukti($id)
    {
        $tagihan = Tagihan::findOrFail($id);

        if (! $tagihan->bukti_pembayaran) {
            return redirect()->back()->with('error', 'Bukti pembayaran tidak ditemukan.');
        }

        $path = 'bukti_pembayaran/' . $tagihan->bukti_pembayaran;

        if (! \Illuminate\Support\Facades\Storage::disk('public')->exists($path)) {
            return redirect()->back()->with('error', 'File tidak ditemukan di storage.');
        }

        return \Illuminate\Support\Facades\Storage::disk('public')->download($path);
    }
}
