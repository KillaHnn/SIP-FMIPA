<?php

namespace App\Http\Controllers;

use App\Models\SuratKeterangan;
use Illuminate\Http\Request;

class SuratKeteranganController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
        $suratKeterangan = SuratKeterangan::all();
        return view('user.Pengajuan.Keterangan.index', compact('suratKeterangan'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
        return view('user.Pengajuan.Keterangan.create');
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
            'tahun_akademik' => 'required|string',
            'semester' => 'required|string',
            'keperluan_surat' => 'required|string',
            'file_ktm' => 'required|file|mimes:pdf,jpg,jpeg,png|max:3048',
            'file_spp' => 'required|file|mimes:pdf,jpg,jpeg,png|max:3048',
        ]);

        $ktmPath = $request->file('file_ktm')->store('lampiran_ktm', 'public');
        $sppPath = $request->file('file_spp')->store('lampiran_spp', 'public');

        SuratKeterangan::create([
            'nama' => $request->nama,
            'nim' => $request->nim,
            'no_hp' => $request->no_hp,
            'email' => $request->email,
            'departemen' => $request->departemen,
            'strata' => $request->strata,
            'program_studi' => $request->program_studi,
            'tahun_akademik' => $request->tahun_akademik,
            'semester' => $request->semester,
            'keperluan_surat' => $request->keperluan_surat,
            'file_ktm' => $ktmPath,
            'file_spp' => $sppPath,
            'status' => 'pending',
        ]);

        return redirect()->route('surat.keterangan.index')->with('success', 'Pengajuan berhasil disimpan.');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\SuratKeterangan  $suratKeterangan
     * @return \Illuminate\Http\Response
     */
    public function show(SuratKeterangan $suratKeterangan)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\SuratKeterangan  $suratKeterangan
     * @return \Illuminate\Http\Response
     */
    public function edit(SuratKeterangan $suratKeterangan)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\SuratKeterangan  $suratKeterangan
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, SuratKeterangan $suratKeterangan, $id)
    {
        //
        $request->validate([
            'status' => 'required',
            'catatan' => 'nullable|string|max:255',
        ]);

        $surat = SuratKeterangan::findOrFail($id);
        $surat->status = $request->status;
        $surat->catatan = $request->catatan;
        $surat->updated_at = now();
        $surat->save();

        return redirect()->route('fakultas.suratKeterangan.index')->with('success', 'Data berhasil diperbarui');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\SuratKeterangan  $suratKeterangan
     * @return \Illuminate\Http\Response
     */
    public function destroy(SuratKeterangan $suratKeterangan)
    {
        //
    }

    public function GetDataFakultas()
    {
        // Ambil semua data dari database
        $suratKeterangan = SuratKeterangan::orderBy('created_at', 'desc')->get();
        return view('fakultas.Layanan Sarjana.KetLainnya.index', compact('suratKeterangan'));
    }

    public function showSuratKeterangan($id)
    {
        $data = SuratKeterangan::findOrFail($id);
        return view('fakultas.Layanan Sarjana.KetLainnya.showData', compact('data'));
    }
}
