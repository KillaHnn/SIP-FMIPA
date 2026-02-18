<?php

namespace App\Http\Controllers;

use App\Models\SuratMagang;
use Illuminate\Http\Request;

class SuratMagangController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
        $suratRekomenMagang = SuratMagang::all();
        return view('user.Pengajuan.Rekomendasi-Magang.index', compact('suratRekomenMagang'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
        return view('user.Pengajuan.Rekomendasi-Magang.create');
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
            'lokasi_kegiatan' => 'required|string',
            'jenis_kegiatan' => 'required|string',
            'file_pengantarDept' => 'required|file|mimes:pdf|max:3048',
            'file_surat_persetujuan' => 'required|file|mimes:pdf|max:3048',
            'file_sptjm' => 'required|file|mimes:pdf|max:3048',
        ]);
        $file_pengantarDeptPath = $request->file('file_pengantarDept')->store('surat-magang');
        $file_surat_persetujuanPath = $request->file('file_surat_persetujuan')->store('surat-magang');
        $file_sptjmPath = $request->file('file_sptjm')->store('surat-magang');

        SuratMagang::create([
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
            'lokasi_kegiatan' => $request->lokasi_kegiatan,
            'jenis_kegiatan' => $request->jenis_kegiatan,
            'file_pengantarDept' => $file_pengantarDeptPath,
            'file_surat_persetujuan' => $file_surat_persetujuanPath,
            'file_sptjm' => $file_sptjmPath,
        ]);

        return redirect()->route('surat.rekomenMagang.index')->with('success', 'Surat Magang berhasil diajukan.');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\SuratMagang  $suratMagang
     * @return \Illuminate\Http\Response
     */
    public function show(SuratMagang $suratMagang)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\SuratMagang  $suratMagang
     * @return \Illuminate\Http\Response
     */
    public function edit(SuratMagang $suratMagang)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\SuratMagang  $suratMagang
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, SuratMagang $suratMagang, $id)
    {
        //
        $request->validate([
            'status' => 'required',
            'catatan' => 'nullable|string|max:255',
        ]);

        $surat = SuratMagang::findOrFail($id);
        $surat->status = $request->status;
        $surat->catatan = $request->catatan;
        $surat->updated_at = now();
        $surat->save();

        return redirect()->route('fakultas.rekomenMagang.index')->with('success', 'Data berhasil diperbarui');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\SuratMagang  $suratMagang
     * @return \Illuminate\Http\Response
     */
    public function destroy(SuratMagang $suratMagang)
    {
        //
    }

    public function GetDataFakultas()
    {
        // Ambil semua data dari database
        $suratMagang = SuratMagang::orderBy('created_at', 'desc')->get();
        return view('fakultas.Layanan Sarjana.Magang.index', compact('suratMagang'));
    }

    public function showSuratMagang($id)
    {
        $data = SuratMagang::findOrFail($id);
        return view('fakultas.Layanan Sarjana.Magang.showData', compact('data'));
    }
}
