<?php

namespace App\Http\Controllers;

use App\Models\SuratCuti;
use Illuminate\Http\Request;

class SuratCutiController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
        $suratCuti = SuratCuti::all();
        return view('user.Pengajuan.Cuti.index', compact('suratCuti'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
        return view('user.Pengajuan.Cuti.create');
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
            'tahun_akademik_cuti' => 'required|string',
            'semester_cuti' => 'required|string',
            'alasan_cuti' => 'required|string',
            'file_pengajuan' => 'required|file|mimes:pdf,jpg,jpeg,png|max:3048',
            'file_pengantarDept' => 'required|file|mimes:pdf,jpg,jpeg,png|max:3048',
            'file_suKet' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:3048',
        ]);

        $pengajuanPath = $request->file('file_pengajuan')->store('lampiran_pengajuan', 'public');
        $pengantarDeptPath = $request->file('file_pengantarDept')->store('lampiran_pengantarDept', 'public');
        $suKetPath = $request->file('file_suKet') ? $request->file('file_suKet')->store('lampiran_suKet', 'public') : null;

        SuratCuti::create([
            'nama' => $request->nama,
            'nim' => $request->nim,
            'no_hp' => $request->no_hp,
            'email' => $request->email,
            'departemen' => $request->departemen,
            'strata' => $request->strata,
            'program_studi' => $request->program_studi,
            'semester' => $request->semester,
            'tahun_akademik_cuti' => $request->tahun_akademik_cuti,
            'semester_cuti' => $request->semester_cuti,
            'alasan_cuti' => $request->alasan_cuti,
            'file_pengajuan' => $pengajuanPath,
            'file_pengantarDept' => $pengantarDeptPath,
            'file_suKet' => $suKetPath,
        ]);

        return redirect()->route('surat.cuti.index')->with('success', 'Surat Cuti Berhasil Dibuat');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\SuratCuti  $suratCuti
     * @return \Illuminate\Http\Response
     */
    public function show(SuratCuti $suratCuti)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\SuratCuti  $suratCuti
     * @return \Illuminate\Http\Response
     */
    public function edit(SuratCuti $suratCuti)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\SuratCuti  $suratCuti
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, SuratCuti $suratCuti, $id)
    {
        //
        $request->validate([
            'status' => 'required',
            'catatan' => 'nullable|string|max:255',
        ]);

        $surat = SuratCuti::findOrFail($id);
        $surat->status = $request->status;
        $surat->catatan = $request->catatan;
        $surat->updated_at = now();
        $surat->save();

        return redirect()->route('fakultas.suratCuti.index')->with('success', 'Data berhasil diperbarui');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\SuratCuti  $suratCuti
     * @return \Illuminate\Http\Response
     */
    public function destroy(SuratCuti $suratCuti)
    {
        //
    }
    public function GetDataFakultas()
    {
        // Ambil semua data dari database
        $suratCuti = SuratCuti::orderBy('created_at', 'desc')->get();
        return view('fakultas.Layanan Sarjana.CutiMhs.index', compact('suratCuti'));
    }

    public function showSuratCuti($id)
    {
        $data = SuratCuti::findOrFail($id);
        return view('fakultas.Layanan Sarjana.CutiMhs.showData', compact('data'));
    }
}
