<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Setting;
use Illuminate\Support\Facades\Hash;

class SettingController extends Controller
{
    public function index()
    {
        $nomor_hp = Setting::where('key', 'nomor_hp')->first();
        return view('admin.kontak', compact('nomor_hp'));
    }

    public function updateKontak(Request $request)
    {
        $request->validate([
            'nomor_hp' => 'required|numeric',
        ]);

        Setting::updateOrCreate(
            ['key' => 'nomor_hp'],
            ['value' => $request->nomor_hp]
        );

        return redirect()->back()->with('success', 'Nomor kontak berhasil diperbarui!');
    }

    public function settingView() 
    {
        return view('admin.setting');
    }

    public function updatePassword(Request $request) 
    {
        $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|min:8|confirmed',
        ]);

        if (!Hash::check($request->current_password, auth()->user()->password)) {
            return back()->withErrors(['current_password' => 'Password lama salah']);
        }

        auth()->user()->update([
            'password' => Hash::make($request->new_password)
        ]);

        return back()->with('success', 'Password berhasil diubah!');
    }
}