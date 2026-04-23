<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./vendor/bs/bs.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <title>Dashboard</title>
    <link rel="icon" href="{{ asset('image/logo2.png') }}">
</head>
<body>
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Selamat Datang') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-4">
                <div class="p-6 text-gray-900">
                    {{ __("Kamu Berhasil Masuk!") }}
                </div>
            </div>

            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body p-4">
                    <form action="{{ route('arsip.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="row g-3 align-items-end"> 
                            <!-- 1. PILIH NAMA ARSIP (Dropdown) -->
                            <div class="col-md-3">
                                <label class="form-label small fw-bold text-muted">Nama / Jenis Arsip</label>
                                <select name="nama_arsip" id="pilih_arsip" class="form-select select2-search" onchange="isiOtomatis()">
                                    <option value="">-- Pilih Jenis --</option>
                                    <option value="Rekrutmen Peserta Pekerja Penerima Upah-Berkas rekrutmen" data-kode="KS0018" data-retensi="5">Rekrutmen Peserta Pekerja Penerima Upah-Berkas rekrutmen</option>
                                    <option value="Rekrutmen Peserta Pekerja Penerima Upah-Surat Keputusan Tim tindak lanjut rekrutmen" data-kode="KP0010" data-retensi="5">Rekrutmen Peserta Pekerja Penerima Upah-Surat Keputusan Tim tindak lanjut rekrutmen</option>
                                    <option value="Rekrutmen Peserta Pekerja Penerima Upah-Surat Edaran terkait rekrutmen Pekerja Penerima Upah" data-kode="KU0022" data-retensi="5">Rekrutmen Peserta Pekerja Penerima Upah-Surat Edaran terkait rekrutmen Pekerja Penerima Upah</option>
                                    <option value="Rekrutmen Peserta Pekerja Penerima Upah-Laporan hasil rekrutmen Pekerja Penerima Upah" data-kode="KU0033" data-retensi="5">Rekrutmen Peserta Pekerja Penerima Upah-Laporan hasil rekrutmen Pekerja Penerima Upah</option>
                                    <option value="Rekrutmen Peserta Pekerja Penerima Upah-Surat permintaan data kepada eksternal dan internal" data-kode="KU0033" data-retensi="5">Rekrutmen Peserta Pekerja Penerima Upah-Surat permintaan data kepada eksternal dan internal</option>
                                    <option value="Rekrutmen Peserta Pekerja Penerima Upah-Surat instruksi terkait rekrutmen Peserta Pekerja Penerima Upah" data-kode="KU0033" data-retensi="5">Rekrutmen Peserta Pekerja Penerima Upah-Surat instruksi terkait rekrutmen Peserta Pekerja Penerima Upah</option>
                                <!--2-->
                                    <option value="Rekrutmen Peserta Pekerja Bukan Penerima Upah-Berkas terkait rekrutmen Pekerja Bukan Penerima Upah" data-kode="KU0033" data-retensi="5">Rekrutmen Peserta Pekerja Bukan Penerima Upah-Berkas terkait rekrutmen Pekerja Bukan Penerima Upah</option>
                                    <option value="Rekrutmen Peserta Pekerja Bukan Penerima Upah-Surat Keputusan Tim tindak lanjut rekrutmen Pekerja Bukan Penerima Upah" data-kode="KU0033" data-retensi="5">Surat Keputusan Tim tindak lanjut rekrutmen Pekerja Bukan Penerima Upah</option>
                                    <option value="Rekrutmen Peserta Pekerja Bukan Penerima Upah-Surat Edaran terkait rekrutmen Pekerja Bukan Penerima Upah" data-kode="KU0033" data-retensi="5">Rekrutmen Peserta Pekerja Bukan Penerima Upah-Surat Edaran terkait rekrutmen Pekerja Bukan Penerima Upah</option>
                                    <option value="Rekrutmen Peserta Pekerja Bukan Penerima Upah-Laporan hasil rekrutmen Pekerja Bukan Penerima Upah" data-kode="KU0033" data-retensi="5">Rekrutmen Peserta Pekerja Bukan Penerima Upah-Laporan hasil rekrutmen Pekerja Bukan Penerima Upah</option>
                                    <option value="Rekrutmen Peserta Pekerja Bukan Penerima Upah-Surat permintaan data Pekerja Bukan Penerima Upah kepada eksternal dan internal" data-kode="KU0033" data-retensi="5">Rekrutmen Peserta Pekerja Bukan Penerima Upah-Surat permintaan data Pekerja Bukan Penerima Upah kepada eksternal dan internal</option>
                                    <option value="Rekrutmen Peserta Pekerja Bukan Penerima Upah-Surat instruksi terkait rekrutmen Peserta Pekerja Bukan Penerima Upah" data-kode="KU0033" data-retensi="5">Rekrutmen Peserta Pekerja Bukan Penerima Upah-Surat instruksi terkait rekrutmen Peserta Pekerja Bukan Penerima Upah</option>
                                    <!--3-->
                                    <option value="Rekrutmen Peserta Penerima Bantuan Iuran-Berkas terkait rekrutmen Penerima Bantuan Iuran" data-kode="KU0033" data-retensi="5">Rekrutmen Peserta Penerima Bantuan Iuran-Berkas terkait rekrutmen Penerima Bantuan Iuran</option>
                                    <option value="Rekrutmen Peserta Penerima Bantuan Iuran-Surat Keputusan Tim tindak lanjut rekrutmen Penerima Bantuan Iuran" data-kode="KU0033" data-retensi="5">Rekrutmen Peserta Penerima Bantuan Iuran-Surat Keputusan Tim tindak lanjut rekrutmen Penerima Bantuan Iuran</option>
                                    <option value="Rekrutmen Peserta Penerima Bantuan Iuran-Surat Edaran terkait rekrutmen Penerima Bantuan Iuran" data-kode="KU0033" data-retensi="5">Rekrutmen Peserta Penerima Bantuan Iuran-Surat Edaran terkait rekrutmen Penerima Bantuan Iuran</option>
                                    <option value="Rekrutmen Peserta Penerima Bantuan Iuran-Laporan hasil rekrutmen Penerima Bantuan Iuran" data-kode="KU0033" data-retensi="5">Rekrutmen Peserta Penerima Bantuan Iuran-Laporan hasil rekrutmen Penerima Bantuan Iuran</option>
                                    <option value="Rekrutmen Peserta Penerima Bantuan Iuran-Surat permintaan data Penerima Bantuan Iuran kepada eksternal dan internal" data-kode="KU0033" data-retensi="5">Rekrutmen Peserta Penerima Bantuan Iuran-Surat permintaan data Penerima Bantuan Iuran kepada eksternal dan internal</option> 
                                    <!--4-->
                                    <option value="Rekrutmen Peserta Penduduk yang Didaftarkan oleh Pemerintah Daerah-Berkas terkait rekrutmen Jaminan Kesehatan Daerah" data-kode="KU009" data-retensi="5">Rekrutmen Peserta Penduduk yang Didaftarkan oleh Pemerintah Daerah-Berkas terkait rekrutmen Jaminan Kesehatan Daerah</option>
                                    <option value="Rekrutmen Peserta Penduduk yang Didaftarkan oleh Pemerintah Daerah-Surat Keputusan Tim tindak lanjut rekrutmen Jaminan Kesehatan Daerah" data-kode="000" data-retensi="5">Rekrutmen Peserta Penduduk yang Didaftarkan oleh Pemerintah Daerah-Surat Keputusan Tim tindak lanjut rekrutmen Jaminan Kesehatan Daerah</option>
                                    <option value="Rekrutmen Peserta Penduduk yang Didaftarkan oleh Pemerintah Daerah-Surat Edaran terkait rekrutmen Jaminan Kesehatan Daerah" data-kode="000" data-retensi="5">Rekrutmen Peserta Penduduk yang Didaftarkan oleh Pemerintah Daerah-Surat Edaran terkait rekrutmen Jaminan Kesehatan Daerah</option>
                                    <option value="Rekrutmen Peserta Penduduk yang Didaftarkan oleh Pemerintah Daerah-Laporan hasil rekrutmen Jaminan Kesehatan Daerah" data-kode="000" data-retensi="5">Rekrutmen Peserta Penduduk yang Didaftarkan oleh Pemerintah Daerah-Laporan hasil rekrutmen Jaminan Kesehatan Daerah</option>
                                    <option value="Rekrutmen Peserta Penduduk yang Didaftarkan oleh Pemerintah Daerah-Surat permintaan data Jaminan Kesehatan Daerah kepada eksternal dan internal" data-kode="000" data-retensi="5">Rekrutmen Peserta Penduduk yang Didaftarkan oleh Pemerintah Daerah-Surat permintaan data Jaminan Kesehatan Daerah kepada eksternal dan internal</option>
                                    <option value="Rekrutmen Peserta Penduduk yang Didaftarkan oleh Pemerintah Daerah-Data pencapaian integrasi Jaminan Kesehatan Daerah" data-kode="000" data-retensi="5">Rekrutmen Peserta Penduduk yang Didaftarkan oleh Pemerintah Daerah-Data pencapaian integrasi Jaminan Kesehatan Daerah</option>
                                    <option value="Rekrutmen Peserta Penduduk yang Didaftarkan oleh Pemerintah Daerah-Instruksi terkait rekrutmen peserta penduduk yang didaftarkan oleh Pemerintah Daerah" data-kode="000" data-retensi="5">Rekrutmen Peserta Penduduk yang Didaftarkan oleh Pemerintah Daerah-Instruksi terkait rekrutmen peserta penduduk yang didaftarkan oleh Pemerintah Daerah</option>
                                    <!--2.regis peserta-->
                                    <option value="Registrasi Peserta-Pekerja Penerima Upah" data-kode="000" data-retensi="5">Registrasi Peserta-Pekerja Penerima Upah</option>
                                    <option value="Registrasi Peserta-Pekerja Bukan Penerima Upah" data-kode="000" data-retensi="5">Registrasi Peserta-Pekerja Bukan Penerima Upah</option>
                                    <option value="Registrasi Peserta-Penerima Bantuan Iuran" data-kode="000" data-retensi="5">Registrasi Peserta-Penerima Bantuan Iuran</option>
                                    <option value="Registrasi Peserta-Penduduk yang didaftarkan oleh Pemerintah Daerah" data-kode="000" data-retensi="5">Registrasi Peserta-Penduduk yang didaftarkan oleh Pemerintah Daerah</option>
                                    <!--a.regis peserta-->
                                    <option value="Registrasi Peserta-Data pribadi kepesertaan (Penerima Bantuan Iuran dan Non-Penerima Bantuan Iuran)" data-kode="000" data-retensi="5">Registrasi Peserta-Data pribadi kepesertaan (Penerima Bantuan Iuran dan Non-Penerima Bantuan Iuran)</option>
                                    <option value="Registrasi Peserta-Administrasi dan mekanisme persyaratan pendaftaran peserta (semua segmen)" data-kode="000" data-retensi="5">Registrasi Peserta-Administrasi dan mekanisme persyaratan pendaftaran peserta (semua segmen)</option>
                                    <option value="Registrasi Peserta-Rekapitulasi data kepesertaan (aktif, tidak aktif, proses administrasi, proses mutasi, belum aktif) per segmen" data-kode="000" data-retensi="5">Registrasi Peserta-Rekapitulasi data kepesertaan (aktif, tidak aktif, proses administrasi, proses mutasi, belum aktif) per segmen</option>
                                    <!--b.-->
                                    <option value="Registrasi Peserta Pekerja Penerima Upah-Rencana Kepesertaan Pekerja Penerima Upah" data-kode="000" data-retensi="5">Registrasi Peserta Pekerja Penerima Upah-Rencana Kepesertaan Pekerja Penerima Upah</option>                                
                                    <option value="Registrasi Peserta Pekerja Penerima Upah-Daftar peserta Pekerja Penerima Upah" data-kode="000" data-retensi="5">Registrasi Peserta Pekerja Penerima Upah-Daftar peserta Pekerja Penerima Upah</option>                                
                                    <option value="Registrasi Peserta Pekerja Penerima Upah-Data penerimaan Pekerja Penerima Upah" data-kode="000" data-retensi="5">Registrasi Peserta Pekerja Penerima Upah-Data penerimaan Pekerja Penerima Upah</option>                                
                                    <option value="Registrasi Peserta Pekerja Penerima Upah-Laporan data Pekerja Penerima Upah" data-kode="000" data-retensi="5">Registrasi Peserta Pekerja Penerima Upah-Laporan data Pekerja Penerima Upah</option>                                
                                   <!--c-->
                                    <option value="Registrasi Peserta Pekerja Bukan Penerima Upah-Rencana Kepesertaan Pekerja Bukan Penerima Upah" data-kode="000" data-retensi="5">Registrasi Peserta Pekerja Bukan Penerima Upah-Rencana Kepesertaan Pekerja Bukan Penerima Upah</option>                                
                                    <option value="Registrasi Peserta Pekerja Bukan Penerima Upah-Daftar peserta Pekerja Bukan Penerima Upah " data-kode="000" data-retensi="5">Registrasi Peserta Pekerja Bukan Penerima Upah-Daftar peserta Pekerja Bukan Penerima Upah </option>                                
                                    <option value="Registrasi Peserta Pekerja Bukan Penerima Upah-Data penerimaan Pekerja Bukan Penerima Upah" data-kode="000" data-retensi="5">Registrasi Peserta Pekerja Bukan Penerima Upah-Data penerimaan Pekerja Bukan Penerima Upah</option>                                
                                    <option value="Registrasi Peserta Pekerja Bukan Penerima Upah-Laporan data Pekerja Bukan Penerima Upah" data-kode="000" data-retensi="5">Registrasi Peserta Pekerja Bukan Penerima Upah-Laporan data Pekerja Bukan Penerima Upah</option>                                
                                    <!--d-->
                                    <option value="Registrasi Peserta Penerima Bantuan Iuran-Rencana Kepesertaan Penerima Bantuan Iuran" data-kode="000" data-retensi="5">Registrasi Peserta Penerima Bantuan Iuran-Rencana Kepesertaan Penerima Bantuan Iuran</option>                                
                                    <option value="Registrasi Peserta Penerima Bantuan Iuran-Daftar peserta Penerima Bantuan Iuran" data-kode="000" data-retensi="5">Registrasi Peserta Penerima Bantuan Iuran-Daftar peserta Penerima Bantuan Iuran</option>                                
                                    <option value="Registrasi Peserta Penerima Bantuan Iuran-Data penerimaan Penerima Bantuan Iuran" data-kode="000" data-retensi="5">Registrasi Peserta Penerima Bantuan Iuran-Data penerimaan Penerima Bantuan Iuran</option>                                
                                    <option value="Registrasi Peserta Penerima Bantuan Iuran-Laporan data Penerima Bantuan Iuran" data-kode="000" data-retensi="5">Registrasi Peserta Penerima Bantuan Iuran-Laporan data Penerima Bantuan Iuran</option>                                
                                    <!--e-->
                                    <option value="Registrasi Peserta Penduduk yang didaftarkan oleh Pemerintah Daerah-Rencana Kepesertaan Jaminan Kesehatan Daerah" data-kode="000" data-retensi="5">Registrasi Peserta Penduduk yang didaftarkan oleh Pemerintah Daerah-Rencana Kepesertaan Jaminan Kesehatan Daerah</option>                                
                                    <option value="Registrasi Peserta Penduduk yang didaftarkan oleh Pemerintah Daerah-Daftar peserta Jaminan Kesehatan Daerah" data-kode="000" data-retensi="5">Registrasi Peserta Penduduk yang didaftarkan oleh Pemerintah Daerah-Daftar peserta Jaminan Kesehatan Daerah</option>                                
                                    <option value="Registrasi Peserta Penduduk yang didaftarkan oleh Pemerintah Daerah-Laporan data Jaminan Kesehatan Daerah" data-kode="000" data-retensi="5">Registrasi Peserta Penduduk yang didaftarkan oleh Pemerintah Daerah-Laporan data Jaminan Kesehatan Daerah</option>        
                                    <!--f-->                                    
                                    <option value="Administrasi Kartu Peserta-Kartu peserta yang rusak/tidak digunakan lagi" data-kode="000" data-retensi="2">Administrasi Kartu Peserta-Kartu peserta yang rusak/tidak digunakan lagi</option>                        
                                    <option value="Administrasi Kartu Peserta-Tanda terima kartu peserta" data-kode="000" data-retensi="2">Administrasi Kartu Peserta-Tanda terima kartu peserta</option> 
                                    <!---->    
                                    <option value="Mutasi Peserta-Naskah Perencanaan " data-kode="000" data-retensi="2">Mutasi Peserta-Naskah Perencanaan </option>           
                                    <option value="Mutasi Peserta-Laporan " data-kode="000" data-retensi="2">Mutasi Peserta-Laporan </option>    
                                    <option value="Mutasi Peserta-Rekapitulasi data kepesertaan per segmen " data-kode="000" data-retensi="2">Mutasi Peserta-Rekapitulasi data kepesertaan per segmen </option>    

                                    </select>

                            </div>

                            <!-- 2. KODE (Otomatis) -->
                            <div class="col-md-2">
                                <label class="form-label small fw-bold text-muted">Kode</label>
                                <input type="text" name="kode" id="input_kode" class="form-control shadow-sm bg-light" readonly placeholder="Otomatis...">
                            </div>

                            <div class="col-md-1">
                                <label class="form-label small fw-bold text-muted">No. Kode</label>
                                <input type="text" name="no_kode" class="form-control shadow-sm" placeholder="001" required>
                            </div>

                            <div class="col-md-2">
                                <label class="form-label small fw-bold text-muted">Tanggal Arsip</label>
                                <input type="date" name="tanggal_arsip" id="input_tgl_arsip" class="form-control shadow-sm" onchange="isiOtomatis()" required>
                            </div>
                            
                            <!-- 3. ESTIMASI PEMUSNAHAN (Otomatis) -->
                            <div class="col-md-2">
                                <label class="form-label small fw-bold text-muted">Tgl Pemusnahan</label>
                                <input type="text" id="tampilan_tgl_pemusnahan" class="form-control shadow-sm bg-light" readonly placeholder="Otomatis...">
                                <input type="hidden" name="tanggal_pemusnahan" id="input_tgl_pemusnahan">
                                <input type="hidden" name="masa_retensi" id="input_masa_retensi">
                            </div>

                            <div class="col-md-2">
                                <label class="form-label small fw-bold text-muted">File</label>
                                <input type="file" name="file_arsip" class="form-control shadow-sm">
                            </div>

                            <div class="col-md-12 text-end mt-3">
                                <button type="submit" class="btn btn-success px-4 shadow-sm">
                                   <i class="bi bi-save"></i> Simpan Data
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- TABEL DATA -->
            <div class="card shadow-sm">
                <div class="card-body">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>No</th>
                                <th>Kode / No</th>
                                <th>Nama Arsip</th>
                                <th>Tgl Arsip</th>
                                <th>Tgl Pemusnahan</th>
                                <th>Status</th>
                                <th>File</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($semua_arsip as $index => $arsip)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $arsip->kode }} - {{ $arsip->no_kode }}</td>
                                <td>{{ $arsip->nama_arsip }}</td>
                                <td>{{ $arsip->tanggal_arsip }}</td>
                                <td>{{ $arsip->tanggal_pemusnahan }}</td>
                                <td>
                                    @php
                                        $skrg = date('Y-m-d');
                                        // Kita hitung selisih tahun dari tanggal_arsip ke hari ini
                                        $tgl_arsip = \Carbon\Carbon::parse($arsip->tanggal_arsip);
                                        $sudah_dua_tahun = $tgl_arsip->diffInYears(now()) >= 2;
                                    @endphp

                                    @if($skrg >= $arsip->tanggal_pemusnahan)
                                        <span class="badge bg-danger">Waktunya Dimusnahkan!</span>
                                    @elseif($sudah_dua_tahun)
                                        <span class="badge bg-warning text-dark">Inaktif</span>
                                    @else
                                        <span class="badge bg-success">Masih Aktif</span>
                                    @endif
                                </td>
                                <td>
                                    @if($arsip->file_arsip)
                                        <button type="button" class="btn btn-sm btn-dark" data-bs-toggle="modal" data-bs-target="#viewFile{{ $arsip->id }}">
                                            <i class="bi bi-eye"></i> Lihat
                                        </button>
                                        <!-- Modal ... (kode modal kamu tetap sama) ... -->
                                    @else
                                        <span class="text-muted small">Tidak ada file</span>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- SCRIPT JAVASCRIPT UNTUK AUTO-FILL -->
    <script>
  function isiOtomatis() {
    const select = document.getElementById('pilih_arsip');
    const tglArsipInput = document.getElementById('input_tgl_arsip');
    const inputKode = document.getElementById('input_kode');
    const inputTglMusnah = document.getElementById('input_tgl_pemusnahan');
    const tampilanTglMusnah = document.getElementById('tampilan_tgl_pemusnahan');
    const inputRetensiHidden = document.getElementById('input_masa_retensi');

    const option = select.options[select.selectedIndex];
    if (!option) return;

    const kode = option.getAttribute('data-kode');
    const retensi = option.getAttribute('data-retensi');

    // Isi kode dan masa retensi ke input hidden
    inputKode.value = kode || "";
    if (inputRetensiHidden) {
        inputRetensiHidden.value = retensi || 0;
    }

    // Hitung tanggal jika data lengkap
    if (tglArsipInput.value && retensi) {
        let tgl = new Date(tglArsipInput.value);
        tgl.setFullYear(tgl.getFullYear() + parseInt(retensi));

        let y = tgl.getFullYear();
        let m = String(tgl.getMonth() + 1).padStart(2, '0');
        let d = String(tgl.getDate()).padStart(2, '0');

        // ISI DATA KE DATABASE (Hidden)
        inputTglMusnah.value = `${y}-${m}-${d}`;
        // TAMPILAN KE USER
        tampilanTglMusnah.value = `${d}/${m}/${y}`;
    } else {
        inputTglMusnah.value = "";
        tampilanTglMusnah.value = "Otomatis...";
    }
}
    </script>
</x-app-layout>
