<?php

namespace App\Http\Controllers;

use App\Models\SuratPerpanjangMS;
use Illuminate\Http\Request;

class SuratPerpanjangMSController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
        $suratPerpanjangMS = SuratPerpanjangMS::all();
        return view('user.Pengajuan.PerpanjangMasaStudi.index', compact('suratPerpanjangMS'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
        return view('user.Pengajuan.PerpanjangMasaStudi.create');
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
            'departemen' => 'required|in:Statistika,Geofisika dan Meteorologi,Biologi,Kimia,Matematika,Ilmu Komputer,Fisika,Biokimia',
            'strata' => 'required|in:S1,S2,S3',
            'program_studi' => 'required|string',
            'tahun_akademik' => 'required|string',
            'semester' => 'required|in:Ganjil,Genap',
            'dosen_pembimbing' => 'required|string',
            'tahun_akhir_perpanjang' => 'required|string',
            'file_tabel' => 'required|file|mimes:pdf,jpg,jpeg,png|max:3048',
        ]);

        $filePath = $request->file('file_tabel')->store('lampiran_pengajuan', 'public');

        SuratPerpanjangMS::create([
            'nama' => $request->input('nama'),
            'nim' => $request->input('nim'),
            'no_hp' => $request->input('no_hp'),
            'email' => $request->input('email'),
            'departemen' => $request->input('departemen'),
            'strata' => $request->input('strata'),
            'program_studi' => $request->input('program_studi'),
            'tahun_akademik' => $request->input('tahun_akademik'),
            'semester' => $request->input('semester'),
            'dosen_pembimbing' => $request->input('dosen_pembimbing'),
            'tahun_akhir_perpanjang' => $request->input('tahun_akhir_perpanjang'),
            'file_tabel' => $filePath,
        ]);

        return redirect()->route('surat.perpanjang.index')->with('success', 'Pengajuan Surat Perpanjangan Masa Studi berhasil dikirim.');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\SuratPerpanjangMS  $suratPerpanjangMS
     * @return \Illuminate\Http\Response
     */
    public function show(SuratPerpanjangMS $suratPerpanjangMS)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\SuratPerpanjangMS  $suratPerpanjangMS
     * @return \Illuminate\Http\Response
     */
    public function edit(SuratPerpanjangMS $suratPerpanjangMS)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\SuratPerpanjangMS  $suratPerpanjangMS
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, SuratPerpanjangMS $suratPerpanjangMS, $id) 
    {
        //
        $request->validate([
            'status' => 'required|in:pending,disetujui,ditolak',
            'catatan' => 'nullable|string|max:255',
        ]);

        $surat = SuratPerpanjangMS::findOrFail($id);
        $surat->status = $request->status;
        $surat->catatan = $request->catatan;
        $surat->updated_at = now();
        $surat->save();

        return redirect()->route('fakultas.perpanjangMS.index')->with('success', 'Data berhasil diperbarui');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\SuratPerpanjangMS  $suratPerpanjangMS
     * @return \Illuminate\Http\Response
     */
    public function destroy(SuratPerpanjangMS $suratPerpanjangMS)
    {
        //
    }

    public function GetDataFakultas()
    {
        // Ambil semua data dari database
        $suratPerpanjangMS = SuratPerpanjangMS::orderBy('created_at', 'desc')->get();
        return view('fakultas.Layanan Sarjana.PerpanjangMS.index', compact('suratPerpanjangMS'));
    }

    public function showSuratPerpanjangMS($id)
    {
        $data = SuratPerpanjangMS::findOrFail($id);
        return view('fakultas.Layanan Sarjana.PerpanjangMS.showData', compact('data'));
    }
}
