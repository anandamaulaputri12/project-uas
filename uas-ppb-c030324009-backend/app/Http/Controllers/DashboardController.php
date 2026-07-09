<?php

namespace App\Http\Controllers;

use App\Models\Peserta;

class DashboardController extends Controller
{
    public function index()
    {
        if (auth()->check() && auth()->user()->role === 'peserta') {
            return redirect()->route('peserta.dashboard');
        }

        $totalPeserta = Peserta::count();
        $pesertaTerbaru = Peserta::latest()->take(5)->get();

        return view('dashboard', compact('totalPeserta', 'pesertaTerbaru'));
    }

    public function peserta()
    {
        $user = auth()->user();
        $peserta = Peserta::where('email', $user->email)->first();

        return view('peserta-dashboard', compact('user', 'peserta'));
    }

    public function showProfil()
    {
        $user = auth()->user();
        $peserta = Peserta::where('email', $user->email)->first();

        return view('peserta-profil', compact('user', 'peserta'));
    }

    public function storeProfil(\Illuminate\Http\Request $request)
    {
        $request->validate([
            'pelatihan' => 'required|string|max:150',
            'nomor_identitas' => 'required|string|max:50',
            'tempat_lahir' => 'required|string|max:100',
            'tanggal_lahir' => 'required|date',
            'agama' => 'required|string|max:30',
            'alamat' => 'required|string',
            'no_telepon' => 'required|string|max:20',
        ]);

        $user = auth()->user();
        
        Peserta::updateOrCreate(
            ['email' => $user->email],
            [
                'pelatihan' => $request->pelatihan,
                'nomor_identitas' => $request->nomor_identitas,
                'nama' => $user->name,
                'tempat_lahir' => $request->tempat_lahir,
                'tanggal_lahir' => $request->tanggal_lahir,
                'agama' => $request->agama,
                'alamat' => $request->alamat,
                'no_telepon' => $request->no_telepon,
            ]
        );

        return redirect()->back()
            ->with('success', 'Data profil berhasil diperbarui.');
    }
}