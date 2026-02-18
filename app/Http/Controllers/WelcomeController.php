<?php

namespace App\Http\Controllers;

use App\Models\WelcomeContent;
use Illuminate\Http\Request;

class WelcomeController extends Controller
{
    //
    public function index()
    {
        $content = WelcomeContent::all();
        return view('welcome', compact('content'));
    }

    public function indexAdmin()
    {
        $contents = WelcomeContent::all();
        return view('admin.ContentWelcome.index-content', compact('contents'));
    }

    public function create()
    {
        return view('admin.ContentWelcome.create-content');
    }

    public function store(Request $request)
    {
        $request->validate([
            'Judul' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'jadwal_hari' => 'nullable|string|max:255',
            'jadwal_jam' => 'nullable|string|max:255',
        ]);

        WelcomeContent::create($request->all());

        return redirect()->route('content-welcome.index')->with('success', 'Content created successfully.');
    }

    public function edit($id)
    {
        $content = WelcomeContent::findOrFail($id);
        return view('admin.ContentWelcome.edit-content', compact('content'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'Judul' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'jadwal_hari' => 'nullable|string|max:255',
            'jadwal_jam' => 'nullable|string|max:255',
        ]);

        $content = WelcomeContent::findOrFail($id);
        $content->update($request->all());

        return redirect()->route('content-welcome.index')->with('success', 'Content updated successfully.');
    }

    public function destroy($id)
    {
        $content = WelcomeContent::findOrFail($id);
        $content->delete();

        return redirect()->route('content-welcome.index')->with('success', 'Content deleted successfully.');
    }
}
