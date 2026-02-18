<?php

namespace App\Http\Controllers;

use App\Models\SuratTunjangan;
use Illuminate\Http\Request;

class SuratTunjanganController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
        $suratTunjangan = SuratTunjangan::all();
        return view('user.Pengajuan.Tunjangan.index', compact('suratTunjangan'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        // Show the form for creating a new resource
        return view('user.Pengajuan.Tunjangan.createSurat');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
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
            'nama_ortu' => 'required|string',
            'nip_nrp_ortu' => 'required|string',
            'pangkat_golongan' => 'required|string',
            'nama_instansi' => 'required|string',
            'file_ktm' => 'required|file|mimes:pdf,jpg,jpeg,png|max:3048',
            'file_spp' => 'required|file|mimes:pdf,jpg,jpeg,png|max:3048',
        ]);

        $ktmPath = $request->file('file_ktm')->store('lampiran_ktm', 'public');
        $sppPath = $request->file('file_spp')->store('lampiran_spp', 'public');

        SuratTunjangan::create([
            'nama' => $request->nama,
            'nim' => $request->nim,
            'no_hp' => $request->no_hp,
            'email' => $request->email,
            'departemen' => $request->departemen,
            'strata' => $request->strata,
            'program_studi' => $request->program_studi,
            'tahun_akademik' => $request->tahun_akademik,
            'semester' => $request->semester,
            'nama_ortu' => $request->nama_ortu,
            'nip_nrp_ortu' => $request->nip_nrp_ortu,
            'pangkat_golongan' => $request->pangkat_golongan,
            'nama_instansi' => $request->nama_instansi,
            'file_ktm' => $ktmPath,
            'file_spp' => $sppPath,
            'status' => 'pending',
        ]);

        return redirect()->route('surat.tunjangan.index')->with('success', 'Pengajuan berhasil disimpan.');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\SuratTunjangan  $suratTunjangan
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        // Find the SuratTunjangan by id
        // $suratTunjangan = SuratTunjangan::findOrFail($id);
        // // Return the show view with the data
        // return view('user.Pengajuan.Tunjangan.show', compact('suratTunjangan'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\SuratTunjangan  $suratTunjangan
     * @return \Illuminate\Http\Response
     */
    
    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\SuratTunjangan  $suratTunjangan
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, SuratTunjangan $suratTunjangan, $id)
    {
        //
        $request->validate([
            'status' => 'required',
            'catatan' => 'nullable|string|max:255',
        ]);

        $surat = SuratTunjangan::findOrFail($id);
        $surat->status = $request->status;
        $surat->catatan = $request->catatan;
        $surat->updated_at = now();
        $surat->save();

        return redirect()->route('fakultas.tunjanganAnak.index')->with('success', 'Data berhasil diperbarui');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\SuratTunjangan  $suratTunjangan
     * @return \Illuminate\Http\Response
     */

    public function GetDataFakultas()
    {
        // Ambil semua data dari database
        $suratTunjangan = SuratTunjangan::orderBy('created_at', 'desc')->get();
        return view('fakultas.Layanan Sarjana.TunjanganAnak.index', compact('suratTunjangan'));
    }

    public function showSuratTunjangan($id)
    {
        $data = SuratTunjangan::findOrFail($id);
        return view('fakultas.Layanan Sarjana.TunjanganAnak.showData', compact('data'));
    }
}
