<?php

namespace App\Http\Controllers;

use App\Models\Pengurus;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PengurusController extends Controller
{
    public function index() {
        $data_pengurus = Pengurus::all();
        return view('admin.pengurus.index', compact('data_pengurus'));
    }

    public function create() {
        return view('admin.pengurus.create');
    }

    public function store(Request $request) {
        $request->validate([
            'nama' => 'required',
            'jabatan' => 'required',
            'periode' => 'required',
            'status' => 'required',
            'foto' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        // Variabel $fotoPath harus ada di dalam sini (dalam fungsi store)
        $fotoPath = $request->file('foto')->store('pengurus', 'public');

        Pengurus::create([
            'nama' => $request->nama,
            'jabatan' => $request->jabatan,
            'periode' => $request->periode,
            'foto' => $fotoPath,
            'status' => $request->status,
        ]);

        return redirect()->route('admin.pengurus')->with('success', 'Data pengurus berhasil ditambahkan!');
    }

    public function edit($id) {
        $pengurus = Pengurus::findOrFail($id);
        return view('admin.pengurus.edit', compact('pengurus'));
    }

    public function update(Request $request, $id) {
        $pengurus = Pengurus::findOrFail($id);
        
        $request->validate([
            'nama' => 'required',
            'jabatan' => 'required',
            'periode' => 'required',
            'status' => 'required',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = $request->only(['nama', 'jabatan', 'periode', 'status']);

        $data['status'] = str_replace('_', ' ', $request->status);

        if ($request->hasFile('foto')) {
            if ($pengurus->foto) { 
                Storage::disk('public')->delete($pengurus->foto); 
            }
            $data['foto'] = $request->file('foto')->store('pengurus', 'public');
        }

        $pengurus->update($data);

        return redirect()->route('admin.pengurus')->with('success', 'Perubahan data berhasil disimpan!');
    }

    public function destroy($id) {
        $pengurus = Pengurus::findOrFail($id);
        if ($pengurus->foto) {
            Storage::disk('public')->delete($pengurus->foto);
        }
        $pengurus->delete();
        
        return redirect()->route('admin.pengurus')->with('success', 'Data pengurus telah dihapus!');
    }

    public function restore($id)
    {
        $pengurus = Pengurus::findOrFail($id);
        $pengurus->update([
            'status' => 'aktif'
        ]);

        return redirect()->route('admin.pengurus')->with('success', 'Pengurus telah diaktifkan kembali!');
    }
}