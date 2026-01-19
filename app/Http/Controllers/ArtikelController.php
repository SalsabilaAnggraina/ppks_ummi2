<?php

namespace App\Http\Controllers;

use App\Models\Artikel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ArtikelController extends Controller
{
    public function index() {
        $data_artikel = Artikel::latest()->paginate(10);
        return view('admin.artikel.index', compact('data_artikel'));
    }

    public function create() {
        return view('admin.artikel.create');
    }

    public function store(Request $request) {
        $request->validate([
            'judul' => 'required',
            'deskripsi' => 'required',
            'foto' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        // Penamaan file rapi: artikel-judul-timestamp.jpg
        $file = $request->file('foto');
        $filename = 'artikel-' . str_replace(' ', '-', strtolower(substr($request->judul, 0, 20))) . '-' . time() . '.' . $file->getClientOriginalExtension();
        $fotoPath = $file->storeAs('artikel', $filename, 'public');

        Artikel::create([
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
            'foto' => $fotoPath,
        ]);

        return redirect()->route('admin.artikel')->with('success', 'Artikel berhasil diterbitkan!');
    }

    public function destroy($id) {
        $artikel = Artikel::findOrFail($id);
        if($artikel->foto) {
            Storage::disk('public')->delete($artikel->foto);
        }
        $artikel->delete();
        return redirect()->back()->with('success', 'Artikel berhasil dihapus!');
    }

    public function edit($id) {
        $artikel = Artikel::findOrFail($id);
        return view('admin.artikel.edit', compact('artikel'));
    }

    public function update(Request $request, $id) {
        $artikel = Artikel::findOrFail($id);
        $request->validate([
            'judul' => 'required',
            'deskripsi' => 'required',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = $request->only(['judul', 'deskripsi']);

        if ($request->hasFile('foto')) {
            if ($artikel->foto) { \Storage::disk('public')->delete($artikel->foto); }
            
            $file = $request->file('foto');
            $filename = 'artikel-' . str_replace(' ', '-', strtolower(substr($request->judul, 0, 20))) . '-' . time() . '.' . $file->getClientOriginalExtension();
            $data['foto'] = $file->storeAs('artikel', $filename, 'public');
        }

        $artikel->update($data);
        return redirect()->route('admin.artikel')->with('success', 'Artikel berhasil diperbarui!');
    }
}