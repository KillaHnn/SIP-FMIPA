<?php

namespace App\Http\Controllers;

use App\Models\SuratCuti;
use App\Models\SuratKetAktif;
use Illuminate\Http\Request;

class SuratKetAktifController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
        $suratKetAktif = SuratKetAktif::all();
        return view('user.Pengajuan.Ket-Aktif-setelah-Cuti.index', compact('suratKetAktif'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
        return view('user.Pengajuan.Ket-Aktif-setelah-Cuti.create');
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
            'tanggal_lapor' => 'required|date',
            'tahun_akademik_aktif' => 'required|string',
            'semester_aktif' => 'required|string',
            'file_pengantar' => 'required|file|mimes:pdf|max:3048',
            'file_surat_cuti' => 'required|file|mimes:pdf|max:3048',
            'file_bukti_spp' => 'required|file|mimes:pdf|max:3048',
        ]);

        $filePengantarPath = $request->file('file_pengantar')->store('surat_ket_aktif');
        $fileSuratCutiPath = $request->file('file_surat_cuti')->store('surat_ket_aktif');
        $fileBuktiSppPath = $request->file('file_bukti_spp')->store('surat_ket_aktif');

        SuratKetAktif::create([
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
            'tanggal_lapor' => $request->tanggal_lapor,
            'tahun_akademik_aktif' => $request->tahun_akademik_aktif,
            'semester_aktif' => $request->semester_aktif,
            'file_pengantar' => $filePengantarPath,
            'file_surat_cuti' => $fileSuratCutiPath,
            'file_bukti_spp' => $fileBuktiSppPath,
        ]);

        return redirect()->route('surat.ketAktif.index')->with('success', 'Surat Ket Aktif berhasil diajukan.');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    public function getDataCuti($nim)
    {
        $data = SuratCuti::where('nim', $nim)
            ->where('status', 'Diterima')
            ->orderBy('updated_at', 'desc')
            ->first();

        if ($data) {
            return response()->json($data);
        }

        return response()->json(['message' => 'Data tidak ditemukan atau belum dikonfirmasi.'], 404);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
        $request->validate([
            'status' => 'required',
            'catatan' => 'nullable|string|max:255',
        ]);

        $surat = SuratKetAktif::findOrFail($id);
        $surat->status = $request->status;
        $surat->catatan = $request->catatan;
        $surat->updated_at = now();
        $surat->save();

        return redirect()->route('fakultas.ketAktif.index')->with('success', 'Data berhasil diperbarui');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }

    public function GetDataFakultas()
    {
        // Ambil semua data dari database
        $suratKetAktif = SuratKetAktif::orderBy('created_at', 'desc')->get();
        return view('fakultas.Layanan Sarjana.KetAktif.index', compact('suratKetAktif'));
    }

    public function showSuratKetAktif($id)
    {
        $data = SuratKetAktif::findOrFail($id);
        return view('fakultas.Layanan Sarjana.KetAktif.showData', compact('data'));
    }
}
