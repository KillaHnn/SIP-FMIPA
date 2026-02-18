<?php

namespace App\Http\Controllers;

use App\Models\SuratKeluar;
use Illuminate\Http\Request;

class SuratKeluarController extends Controller
{
    //
    public function index(Request $request)
    {
        $tahun = $request->input('tahun', date('Y'));
        $jenisSurat = $request->input('jenis_surat');

        $query = SuratKeluar::with('user')
            ->whereYear('tanggal_surat', $tahun);

        if (!empty($jenisSurat)) {
            $query->where('jenis_surat', $jenisSurat);
        }

        $suratKeluar = $query->orderBy('tanggal_surat', 'desc')->get();

        return view('fakultas.Registrasi.No-Surat.no_surat', compact('suratKeluar', 'tahun', 'jenisSurat'));
    }

    public function add()
    {
        $lastSurat = SuratKeluar::latest('no_surat')->first();
        $nextNo = $lastSurat ? $lastSurat->no_surat + 1 : 2000; // Atur awal default misal 2000
        return view('fakultas.Registrasi.No-Surat.no_surat_create', [
            'nextNoSurat' => $nextNo
        ]);
    }

    public function addSKDekan()
    {
        $lastSuratSK = SuratKeluar::where('jenis_surat', 'SK')->latest('no_surat')->first();
        $nextNoSK = $lastSuratSK ? $lastSuratSK->no_surat + 1 : 200; // Atur awal default misal 200
        return view('fakultas.Registrasi.No-Surat.add_SK_Dekan', [
            'nextNoSuratSK' => $nextNoSK
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'no_surat' => 'required|numeric|unique:surat_keluar,no_surat',
            'tanggal_surat' => 'required|date',
            'hal_surat' => 'required|string',
            'kode_surat' => 'required|string',
        ]);

        SuratKeluar::create([
            'no_surat' => $request->no_surat,
            'tanggal_surat' => $request->tanggal_surat,
            'hal_surat' => $request->hal_surat,
            'kode_surat' => $request->kode_surat,
            'jenis_surat' => $request->jenis_surat ?? 'Umum',
            'user_id' => auth()->id()

        ]);

        return redirect()->route('fakultas.surat_keluar.index')->with('success', 'Surat keluar berhasil ditambahkan.');
    }
}
