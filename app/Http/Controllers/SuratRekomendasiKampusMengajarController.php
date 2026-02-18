<?php

namespace App\Http\Controllers;

use App\Models\SuratRekomendasiKampusMengajar;
use Illuminate\Http\Request;

class SuratRekomendasiKampusMengajarController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
        $suratKampusMengajar = SuratRekomendasiKampusMengajar::all();
        return view('user.Pengajuan.Kampus-Mengajar.index', compact('suratKampusMengajar'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
        return view('user.Pengajuan.Kampus-Mengajar.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
        $request->validate([
            'nama' => 'required|string',
            'nim' => 'required|string',
            'no_hp' => 'required|string',
            'email' => 'required|email',
            'departemen' => 'required|string',
            'strata' => 'required|string',
            'program_studi' => 'required|string',
            'semester' => 'required|string',
            'jumlah_sks' => 'required|integer',
            'ipk' => 'required|numeric',
            'akreditasi_prodi' => 'required|string',
            'file_pengantarDept' => 'required|file|mimes:pdf|max:3048',
            'file_surat_persetujuan' => 'required|file|mimes:pdf|max:3048',
            'file_sptjm' => 'required|file|mimes:pdf|max:3048',
            'file_transkrip_kumulatif' => 'required|file|mimes:pdf|max:3048',
            'file_keterangan_dokter' => 'required|file|mimes:pdf|max:3048',
        ]);
        $file_pengantarDeptPath = $request->file('file_pengantarDept')->store('surat-kampus-mengajar');
        $file_surat_persetujuanPath = $request->file('file_surat_persetujuan')->store('surat-kampus-mengajar');
        $file_sptjmPath = $request->file('file_sptjm')->store('surat-kampus-mengajar');
        $file_transkrip_kumulatifPath = $request->file('file_transkrip_kumulatif')->store('surat-kampus-mengajar');
        $file_keterangan_dokterPath = $request->file('file_keterangan_dokter')->store('surat-kampus-mengajar');

        SuratRekomendasiKampusMengajar::create([
            'nama' => $request->nama,
            'nim' => $request->nim,
            'no_hp' => $request->no_hp,
            'email' => $request->email,
            'departemen' => $request->departemen,
            'strata' => $request->strata,
            'program_studi' => $request->program_studi,
            'semester' => $request->semester,
            'jumlah_sks' => $request->jumlah_sks,
            'ipk' => $request->ipk,
            'akreditasi_prodi' => $request->akreditasi_prodi,
            'file_pengantarDept' => $file_pengantarDeptPath,
            'file_surat_persetujuan' => $file_surat_persetujuanPath,
            'file_sptjm' => $file_sptjmPath,
            'file_transkrip_kumulatif' => $file_transkrip_kumulatifPath,
            'file_keterangan_dokter' => $file_keterangan_dokterPath,
        ]);

        return redirect()->route('surat.kampusMengajar.index')->with('success', 'Surat Rekomendasi Kampus Mengajar berhasil diajukan.');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\SuratRekomendasiKampusMengajar  $suratRekomendasiKampusMengajar
     * @return \Illuminate\Http\Response
     */
    public function show(SuratRekomendasiKampusMengajar $suratRekomendasiKampusMengajar)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\SuratRekomendasiKampusMengajar  $suratRekomendasiKampusMengajar
     * @return \Illuminate\Http\Response
     */
    public function edit(SuratRekomendasiKampusMengajar $suratRekomendasiKampusMengajar)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\SuratRekomendasiKampusMengajar  $suratRekomendasiKampusMengajar
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, SuratRekomendasiKampusMengajar $suratRekomendasiKampusMengajar, $id)
    {
        //
        $request->validate([
            'status' => 'required',
            'catatan' => 'nullable|string|max:255',
        ]);

        $surat = SuratRekomendasiKampusMengajar::findOrFail($id);
        $surat->status = $request->status;
        $surat->catatan = $request->catatan;
        $surat->updated_at = now();
        $surat->save();

        return redirect()->route('fakultas.kampusMengajar.index')->with('success', 'Data berhasil diperbarui');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\SuratRekomendasiKampusMengajar  $suratRekomendasiKampusMengajar
     * @return \Illuminate\Http\Response
     */
    public function destroy(SuratRekomendasiKampusMengajar $suratRekomendasiKampusMengajar)
    {
        //
    }

    public function GetDataFakultas()
    {
        // Ambil semua data dari database
        $suratKampusMengajar = SuratRekomendasiKampusMengajar::orderBy('created_at', 'desc')->get();
        return view('fakultas.Layanan Sarjana.KampusMengajar.index', compact('suratKampusMengajar'));
    }

    public function showSuratKampusMengajar($id)
    {
        $data = SuratRekomendasiKampusMengajar::findOrFail($id);
        return view('fakultas.Layanan Sarjana.KampusMengajar.showData', compact('data'));
    }
}
