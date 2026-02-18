<?php

namespace App\Http\Controllers;

use App\Models\TemplateSurat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TemplateSuratController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
        $templates = TemplateSurat::all();
        return view ('admin.TemplateSuratPage.index', compact('templates'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
        return view('admin.TemplateSuratPage.create');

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
            'nama_template' => 'required',
            'deskripsi' => 'nullable',
            'file' => 'required|mimes:doc,docx,pdf|max:3048',
        ]);

        $path = $request->file('file')->store('template_surat', 'public');

        TemplateSurat::create([
            'nama_template' => $request->nama_template,
            'deskripsi' => $request->deskripsi,
            'file' => $path,
        ]);

        return redirect()->route('template-surat.index')->with('success', 'Template Surat Berhasil Ditambahkan');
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

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
        $template = TemplateSurat::findOrFail($id);
        return view('admin.TemplateSuratPage.edit', compact('template'));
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
        $template = TemplateSurat::findOrFail($id);

        $request->validate([
            'nama_template' => 'required',
            'deskripsi' => 'nullable',
            'file' => 'nullable|mimes:doc,docx,pdf|max:3048',
        ]);

        if ($request->hasFile('file')) {
            Storage::disk('public')->delete($template->file);
            $path = $request->file('file')->store('template_surat', 'public');
            $template->file = $path;
        }

        $template->nama_template = $request->nama_template;
        $template->deskripsi = $request->deskripsi;
        $template->save();

        return redirect()->route('template-surat.index')->with('success', 'Template Surat Berhasil Diperbarui');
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
        $template = TemplateSurat::findOrFail($id);
        Storage::disk('public')->delete($template->file);
        $template->delete();

        return redirect()->route('template-surat.index')->with('success', 'Template Surat Berhasil Dihapus');
    }

    public function downloadSurat()
    {
       $templates = TemplateSurat::all();
       return view('fakultas.TemplateSurat', compact('templates'));
    }
}
