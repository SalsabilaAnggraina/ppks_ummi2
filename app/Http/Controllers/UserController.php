<?php

namespace App\Http\Controllers;

use App\Models\Artikel;
use App\Models\Pengurus;
use App\Models\Setting;
use Illuminate\Http\Request;

class UserController extends Controller
{
    /**
     * BERANDA
     * nampilin:
     * - 3 artikel
     * - 3 pengurus
     * - tombol wa
     */
    public function index()
    {
    return view('user.beranda', [
        'artikel' => Artikel::latest()->take(3)->get(),
        'pengurus' => Pengurus::where('status', 'Aktif')
                        ->orderBy('jabatan')
                        ->take(3)
                        ->get(),
        'nomor_hp' => Setting::where('key', 'nomor_hp')->first()
    ]);
    }


    /**
     * HALAMAN EDUKASI
     * nampilin semua artikel
     */
    public function edukasi()
    {
        $artikel = Artikel::latest()->get();

        return view('user.edukasi', compact('artikel'));
    }

    /**
     * DETAIL ARTIKEL
     * satu artikel full
     */
    public function detail($id)
    {
        $artikel = Artikel::findOrFail($id);

        return view('user.artikel_detail', compact('artikel'));
    }

    /**
     * HALAMAN STRUKTUR SATGAS
     * nampilin semua pengurus
     */
    public function struktur()
    {
    $pengurus = Pengurus::where('status', 'Aktif')
                    ->orderBy('jabatan')
                    ->get();

    return view('user.struktur', compact('pengurus'));
    }
}