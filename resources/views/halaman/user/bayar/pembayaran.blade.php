@extends('halaman.user.app')
@section('title', 'Dashboard')

@section('content')
@if($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

    <div class="container my-5">
        <div class="card shadow-sm">
            <div class="card-body px-5 py-4">

                <!-- Header -->
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h3 class="fw-bold mb-0">Bayar Listrik</h3>
                    <span class="badge 
                        @if($tagihan->status_pembayaran == 2) bg-success 
                        @elseif($tagihan->status_pembayaran == 1) bg-info 
                        @else bg-warning 
                        @endif rounded-pill px-3 py-2">
                        @if($tagihan->status_pembayaran == 2)
                            Sudah Bayar
                        @elseif($tagihan->status_pembayaran == 1)
                            Menunggu Verifikasi
                        @else
                            Belum Bayar
                        @endif
                    </span>
                </div>

                <hr>

                <!-- Info Pelanggan -->
                <div class="row mb-4">
                    <div class="col-md-6">
                        <p class="mb-1 fw-semibold">Nama Pelanggan</p>
                        <p class="text-muted">{{ $tagihan->pelanggan->nama_pelanggan }}</p>
                    </div>
                    <div class="col-md-6 text-md-end">
                        <p class="mb-1 fw-semibold">Invoice</p>
                        <p class="text-muted">{{ $tagihan->pelanggan->nomor_kwh }}</p>
                        <p class="text-muted mb-0">
                            {{ \Carbon\Carbon::create()->month($tagihan->bulan)->translatedFormat('F') }}
                            {{ $tagihan->tahun }}</p>
                    </div>
                </div>

                <!-- Detail Tagihan -->
                @php
                    $biayaAdmin = 2500;
                    $subtotal = $tagihan->jumlah_meter * $tagihan->pelanggan->tarif->tarif_per_kwh;
                    $total = $subtotal + $biayaAdmin;
                @endphp
                <div class="table-responsive">
                    <table class="table table-borderless">
                        <thead class="border-bottom">
                            <tr>
                                <th>Deskripsi</th>
                                <th class="text-end">Harga</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Pemakaian Listrik ({{ $tagihan->jumlah_meter }} kWh)</td>
                                <td class="text-end">Rp {{ number_format($subtotal, 0, ',', '.') }}</td>
                            </tr>
                            <tr>
                                <td>Biaya Admin</td>
                                <td class="text-end">Rp {{ number_format($biayaAdmin, 0, ',', '.') }}</td>
                            </tr>
                            <tr>
                                <td>
                                    <strong>No Virtual Account</strong>
                                    <div class="d-flex align-items-center gap-2 mt-2">
                                        {{-- PILIH BANK --}}
                                        <select class="form-select form-select-sm w-auto" id="bankSelect">
                                            <option value="bca" data-icon="fa-building-columns">BCA</option>
                                            <option value="mandiri" data-icon="fa-landmark">Mandiri</option>
                                            <option value="bni" data-icon="fa-university">BNI</option>
                                            <option value="bri" data-icon="fa-building">BRI</option>
                                            <option value="bsi" data-icon="fa-mosque">BSI</option>
                                        </select>

                                        {{-- ICON BANK --}}
                                        <i id="bankIcon" class="fa-solid fa-building-columns fs-5 text-primary"></i>

                                        {{-- NOMOR VA --}}
                                        <span id="vaNumber" class="fw-bold">30300</span>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <hr class="border-2">

                <!-- Total -->
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="fw-bold mb-0">Total Pembayaran</h5>
                    <h4 class="fw-bold text-success mb-0">Rp {{ number_format($total, 0, ',', '.') }}</h4>
                </div>

                <!-- Form Upload & Bayar -->
                @if ($tagihan->status_pembayaran == 0)
                    <div class="card border-primary mb-4 bg-light">
                        <div class="card-body p-4">
                            <h5 class="card-title fw-bold text-primary mb-3 text-center">
                                <i class="fa-solid fa-file-invoice-dollar me-2"></i>Upload Bukti & Bayar
                            </h5>
                            <p class="text-center text-muted mb-4">
                                Silakan transfer sesuai nominal, lalu upload bukti transfer di bawah ini.
                            </p>
                            
                            <!-- FORM DENGAN UPLOAD -->
                            <form action="{{ url('/pembayaran/pelanggan/' . $tagihan->id) }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <input type="hidden" name="biaya_admin" value="{{ $biayaAdmin }}">
                                <div class="mb-3">
                                    <label for="bukti_pembayaran" class="form-label fw-semibold">Bukti Pembayaran</label>
                                    <input type="file" class="form-control" id="bukti_pembayaran" name="bukti_pembayaran" accept="image/*,.pdf" required>
                                    <div class="form-text">Format yang didukung: JPG, PNG, PDF (Max: 5MB)</div>
                                </div>

                                <!-- Preview Gambar -->
                                <div id="preview-container" class="mb-3 text-center d-none">
                                    <p class="text-muted small mb-1">Preview:</p>
                                    <img id="preview-image" class="img-thumbnail border" style="max-height: 150px;">
                                </div>
                                
                                <div class="mb-4">
                                    <label for="catatan" class="form-label fw-semibold">Catatan (Opsional)</label>
                                    <textarea class="form-control" id="catatan" name="catatan" rows="2" placeholder="Tambahkan catatan jika diperlukan"></textarea>
                                </div>

                                <button type="submit" class="btn btn-primary w-100 py-2 fw-bold shadow-sm">
                                    <i class="fa-solid fa-check-circle me-2"></i>Bayar Sekarang
                                </button>
                            </form>
                        </div>
                    </div>
                @endif

                <!-- Bukti Pembayaran yang sudah diupload (History) -->
                @if ($tagihan->bukti_pembayaran && $tagihan->status_pembayaran >= 1)
                    <div class="card border-success mb-4">
                        <div class="card-header bg-light">
                            <div class="d-flex justify-content-between align-items-center">
                                <h6 class="mb-0 fw-semibold">
                                    <i class="fa-solid fa-receipt me-2"></i>Bukti Pembayaran
                                </h6>
                                <small class="text-muted">
                                    Diupload: {{ \Carbon\Carbon::parse($tagihan->tanggal_upload)->format('d M Y H:i') }}
                                </small>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-4">
                                    @php
                                        $fileExt = pathinfo($tagihan->bukti_pembayaran, PATHINFO_EXTENSION);
                                    @endphp
                                    
                                    @if(in_array(strtolower($fileExt), ['jpg', 'jpeg', 'png']))
                                        <img src="{{ asset('storage/bukti_pembayaran/' . $tagihan->bukti_pembayaran) }}" 
                                             class="img-fluid rounded shadow-sm" 
                                             style="max-height: 200px; cursor: pointer;" 
                                             onclick="showImageModal('{{ asset('storage/bukti_pembayaran/' . $tagihan->bukti_pembayaran) }}')">
                                    @else
                                        <div class="text-center p-3 border rounded">
                                            <i class="fa-solid fa-file-pdf fs-1 text-danger"></i>
                                            <p class="mb-2">File PDF</p>
                                            <a href="{{ asset('storage/bukti_pembayaran/' . $tagihan->bukti_pembayaran) }}" 
                                               target="_blank" class="btn btn-sm btn-outline-danger">
                                                <i class="fa-solid fa-eye me-1"></i>Lihat PDF
                                            </a>
                                        </div>
                                    @endif
                                </div>
                                <div class="col-md-8">
                                    <h6 class="fw-semibold">Detail Upload:</h6>
                                    <ul class="list-unstyled">
                                        <li><strong>Status:</strong> 
                                            @if($tagihan->status_pembayaran == 2)
                                                <span class="badge bg-success">Terverifikasi</span>
                                            @else
                                                <span class="badge bg-warning">Menunggu Verifikasi</span>
                                            @endif
                                        </li>
                                        <li><strong>Nama File:</strong> {{ $tagihan->bukti_pembayaran }}</li>
                                        @if($tagihan->catatan_pembayaran)
                                            <li><strong>Catatan:</strong> {{ $tagihan->catatan_pembayaran }}</li>
                                        @endif
                                    </ul>
                                    
                                    @if($tagihan->status_pembayaran == 1)
                                        <div class="alert alert-info d-flex align-items-center" role="alert">
                                            <i class="fa-solid fa-clock me-2"></i>
                                            <div>
                                                Bukti pembayaran Anda sedang dalam proses verifikasi oleh admin.
                                            </div>
                                        </div>
                                    @endif

                                    @if($tagihan->status_pembayaran == 2)
                                        <div class="alert alert-success d-flex align-items-center" role="alert">
                                            <i class="fa-solid fa-check-circle me-2"></i>
                                            <div>
                                                Pembayaran Anda telah berhasil diverifikasi!
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                @endif

                <!-- Footer Actions -->
                <div class="text-center mt-5">
                    @if ($tagihan->status_pembayaran == 0)
                        <p class="text-muted mb-3">
                            Butuh bantuan cara pembayaran?
                        </p>
                        <div class="d-flex justify-content-center gap-2">
                            <button class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#paymentGuideModal">
                                <i class="fa-solid fa-question-circle me-2"></i>Panduan Pembayaran
                            </button>
                        </div>
                    @elseif ($tagihan->status_pembayaran == 1)
                        <span class="badge bg-info fs-6 py-2 px-3">
                            <i class="fa-solid fa-clock me-2"></i>Menunggu Verifikasi Admin
                        </span>
                    @else
                        <span class="badge bg-success fs-6 py-2 px-3">
                            <i class="fa-solid fa-check-circle me-2"></i>Pembayaran Berhasil
                        </span>
                    @endif
                </div>

            </div>
        </div>
    </div>

    <!-- Modal untuk melihat gambar -->
    <div class="modal fade" id="imageModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Bukti Pembayaran</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body text-center">
                    <img id="modalImage" class="img-fluid" style="max-width: 100%;">
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Panduan Pembayaran -->
    <div class="modal fade" id="paymentGuideModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="fa-solid fa-info-circle me-2"></i>Panduan Pembayaran
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <ol class="list-group list-group-numbered">
                        <li class="list-group-item d-flex justify-content-between align-items-start">
                            <div class="ms-2 me-auto">
                                <div class="fw-bold">Pilih Bank</div>
                                Pilih bank yang akan digunakan untuk pembayaran
                            </div>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-start">
                            <div class="ms-2 me-auto">
                                <div class="fw-bold">Salin Nomor VA</div>
                                Catat atau salin nomor Virtual Account yang tertera
                            </div>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-start">
                            <div class="ms-2 me-auto">
                                <div class="fw-bold">Lakukan Pembayaran</div>
                                Transfer sesuai total pembayaran ke nomor VA
                            </div>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-start">
                            <div class="ms-2 me-auto">
                                <div class="fw-bold">Upload Bukti & Bayar</div>
                                Upload screenshot bukti transfer di halaman ini, lalu klik tombol Bayar Sekarang
                            </div>
                        </li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <script>
        const vaPrefix = {
            bca: '30300',
            mandiri: '70012',
            bni: '88008',
            bri: '90010',
            bsi: '45123'
        };

        // Change VA number and icon based on selected bank
        document.getElementById('bankSelect').addEventListener('change', function() {
            const selectedOption = this.options[this.selectedIndex];
            const bank = this.value;
            const iconClass = selectedOption.getAttribute('data-icon');

            document.getElementById('bankIcon').className =
                'fa-solid ' + iconClass + ' fs-5 text-primary';

            document.getElementById('vaNumber').innerText = vaPrefix[bank];
        });

        // Preview uploaded image (Dikembalikan fungsinya)
        document.getElementById('bukti_pembayaran').addEventListener('change', function(e) {
            const file = e.target.files[0];
            const previewContainer = document.getElementById('preview-container');
            const previewImage = document.getElementById('preview-image');

            if (file && file.type.startsWith('image/')) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    previewImage.src = e.target.result;
                    previewContainer.classList.remove('d-none');
                }
                reader.readAsDataURL(file);
            } else {
                previewContainer.classList.add('d-none');
            }
        });

        // Show image in modal
        function showImageModal(imageSrc) {
            document.getElementById('modalImage').src = imageSrc;
            new bootstrap.Modal(document.getElementById('imageModal')).show();
        }
    </script>

@endsection