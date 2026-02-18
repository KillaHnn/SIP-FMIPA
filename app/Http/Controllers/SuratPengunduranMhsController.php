<?php

namespace App\Http\Controllers;

use App\Models\SuratPengunduranMhs;
use Illuminate\Http\Request;

class SuratPengunduranMhsController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
        $suratPengunduranMhs = SuratPengunduranMhs::all();
        return view('user.Pengajuan.Pengunduran-Diri.index', compact('suratPengunduranMhs'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
        return view('user.Pengajuan.Pengunduran-Diri.create');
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
            'thn_akademik_pengunduran' => 'required|string',
            'tanggal_pengunduran' => 'required|date',
            'tahun_terakhir_aktif' => 'required|string',
            'file_ktm' => 'required|file|mimes:pdf,jpg,jpeg,png|max:3048',
            'file_pengajuan' => 'required|file|mimes:pdf,jpg,jpeg,png|max:3048',
            'file_pengantarDept' => 'required|file|mimes:pdf,jpg,jpeg,png|max:3048',
        ]);

        $ktmPath = $request->file('file_ktm')->store('lampiran_ktm', 'public');
        $pengajuanPath = $request->file('file_pengajuan')->store('lampiran_pengajuan', 'public');
        $pengantarDeptPath = $request->file('file_pengantarDept')->store('lampiran_pengantarDept', 'public');

        SuratPengunduranMhs::create([
            'nama' => $request->input('nama'),
            'nim' => $request->input('nim'),
            'no_hp' => $request->input('no_hp'),
            'email' => $request->input('email'),
            'departemen' => $request->input('departemen'),
            'strata' => $request->input('strata'),
            'program_studi' => $request->input('program_studi'),
            'tahun_akademik' => $request->input('tahun_akademik'),
            'semester' => $request->input('semester'),
            'thn_akademik_pengunduran' => $request->input('thn_akademik_pengunduran'),
            'tanggal_pengunduran' => $request->input('tanggal_pengunduran'),
            'tahun_terakhir_aktif' => $request->input('tahun_terakhir_aktif'),
            'file_ktm' => $ktmPath,
            'file_pengajuan' => $pengajuanPath,
            'file_pengantarDept' => $pengantarDeptPath,
        ]);

        return redirect()->route('surat.pengunduran.index')->with('success', 'Surat Pengunduran Mahasiswa berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\SuratPengunduranMhs  $suratPengunduranMhs
     * @return \Illuminate\Http\Response
     */
    public function show(SuratPengunduranMhs $suratPengunduranMhs)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\SuratPengunduranMhs  $suratPengunduranMhs
     * @return \Illuminate\Http\Response
     */
    public function edit(SuratPengunduranMhs $suratPengunduranMhs)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\SuratPengunduranMhs  $suratPengunduranMhs
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, SuratPengunduranMhs $suratPengunduranMhs, $id)
    {
        //
        $request->validate([
            'status' => 'required',
            'catatan' => 'nullable|string|max:255',
        ]);

        $surat = SuratPengunduranMhs::findOrFail($id);
        $surat->status = $request->status;
        $surat->catatan = $request->catatan;
        $surat->updated_at = now();
        $surat->save();

        return redirect()->route('fakultas.pengunduranMhs.index')->with('success', 'Data berhasil diperbarui');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\SuratPengunduranMhs  $suratPengunduranMhs
     * @return \Illuminate\Http\Response
     */
    public function destroy(SuratPengunduranMhs $suratPengunduranMhs)
    {
        //
    }

    public function GetDataFakultas()
    {
        // Ambil semua data dari database
        $suratPengunduranMhs = SuratPengunduranMhs::orderBy('created_at', 'desc')->get();
        return view('fakultas.Layanan Sarjana.PengunduranMhs.index', compact('suratPengunduranMhs'));
    }

    public function showSuratPengunduran($id)
    {
        $data = SuratPengunduranMhs::findOrFail($id);
        return view('fakultas.Layanan Sarjana.PengunduranMhs.showData', compact('data'));
    }
}

