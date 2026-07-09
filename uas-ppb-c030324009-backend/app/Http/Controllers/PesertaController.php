<?php

namespace App\Http\Controllers;

use App\Models\Peserta;
use Illuminate\Http\Request;

class PesertaController extends Controller
{

    /**
     * Menampilkan seluruh data peserta.
     */
    public function index()
    {
        $pesertas = Peserta::all();
        return view('peserta.index', compact('pesertas'));
    }

    /**
     * Menampilkan form tambah peserta.
     */
    public function create()
    {
        return view('peserta.create');
    }

    /**
     * Menyimpan data peserta ke database.
     */
    public function store(Request $request)
    {
        $request->validate([
            'pelatihan' => 'required|string|max:150',
            'nomor_identitas' => 'required|string|max:50',
            'nama' => 'required|string|max:150',
            'tempat_lahir' => 'required|string|max:100',
            'tanggal_lahir' => 'required|date',
            'agama' => 'required|string|max:30',
            'alamat' => 'required|string',
            'no_telepon' => 'required|string|max:20',
            'email' => 'required|email|max:100',
        ]);

        Peserta::create([
            'pelatihan' => $request->pelatihan,
            'nomor_identitas' => $request->nomor_identitas,
            'nama' => $request->nama,
            'tempat_lahir' => $request->tempat_lahir,
            'tanggal_lahir' => $request->tanggal_lahir,
            'agama' => $request->agama,
            'alamat' => $request->alamat,
            'no_telepon' => $request->no_telepon,
            'email' => $request->email,
        ]);

        return redirect()->route('peserta.index')
            ->with('success', 'Data peserta berhasil ditambahkan.');
    }

    /**
     * Menampilkan form edit.
     */
    public function edit($id)
    {
        $peserta = Peserta::findOrFail($id);
        return view('peserta.edit', compact('peserta'));
    }

    /**
     * Mengupdate data peserta.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'pelatihan' => 'required|string|max:150',
            'nomor_identitas' => 'required|string|max:50',
            'nama' => 'required|string|max:150',
            'tempat_lahir' => 'required|string|max:100',
            'tanggal_lahir' => 'required|date',
            'agama' => 'required|string|max:30',
            'alamat' => 'required|string',
            'no_telepon' => 'required|string|max:20',
            'email' => 'required|email|max:100',
        ]);

        $peserta = Peserta::findOrFail($id);

        $peserta->update([
            'pelatihan' => $request->pelatihan,
            'nomor_identitas' => $request->nomor_identitas,
            'nama' => $request->nama,
            'tempat_lahir' => $request->tempat_lahir,
            'tanggal_lahir' => $request->tanggal_lahir,
            'agama' => $request->agama,
            'alamat' => $request->alamat,
            'no_telepon' => $request->no_telepon,
            'email' => $request->email,
        ]);

        return redirect()->route('peserta.index')
            ->with('success', 'Data peserta berhasil diperbarui.');
    }

    /**
     * Menghapus data peserta.
     */
    public function destroy($id)
    {
        $peserta = Peserta::findOrFail($id);
        $peserta->delete();

        return redirect()->route('peserta.index')
            ->with('success', 'Data peserta berhasil dihapus.');
    }
}