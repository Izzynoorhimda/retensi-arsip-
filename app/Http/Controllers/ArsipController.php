<?php

namespace App\Http\Controllers;
use Illuminate\Support\Carbon; // IEU NU PENTING MEH TEU ERROR!

use Illuminate\Http\Request;
use App\Models\Arsip;

class ArsipController extends Controller
{
    // Tampilkeun data di Dashboard
    public function index()
    {
        $semua_arsip = Arsip::all();
        return view('dashboard', compact('semua_arsip'));
    }

    // Simpan data ka Database
    public function store(Request $request)
    {
        // 1. Ambil data tina form
        $tanggal_arsip = $request->tanggal_arsip;
        $retensi =(int) $request->masa_retensi ?? 0;

        // 2. Hitung otomatis tanggal musnah (Carbon geus aman ayeuna)
        $tanggal_musnah = \Carbon\Carbon::parse($tanggal_arsip)->addYears($retensi)->format('Y-m-d');

        // 3. Proses simpan file (lamun aya)
        $nama_file = null;
        if ($request->hasFile('file_arsip')) {
            $nama_file = $request->file('file_arsip')->store('uploads', 'public');
        }

        // 4. Simpan ka Database
        Arsip::create([
            'kode'               => $request->kode,
            'no_kode'            => $request->no_kode,
            'nama_arsip'         => $request->nama_arsip,
            'file_arsip'         => $nama_file,
            'tanggal_arsip'      => $tanggal_arsip,
            'tanggal_pemusnahan' => $tanggal_musnah,
            'masa_retensi'       => $retensi,
        ]);

        return redirect()->back()->with('success', 'Data Arsip Berhasil Ditambahkan!');
    }
}
