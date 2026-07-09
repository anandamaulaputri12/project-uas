<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Peserta;
use Illuminate\Http\Request;

class PesertaController extends Controller
{
    // Menampilkan semua data peserta
    public function index()
    {
        return response()->json(Peserta::all(), 200);
    }

    // Menyimpan data peserta baru
    public function store(Request $request)
    {
        $request->validate([
            'nomor_identitas' => 'required',
            'nama' => 'required',
            'tempat_lahir' => 'required',
            'tanggal_lahir' => 'required|date',
            'agama' => 'required',
            'alamat' => 'required',
            'no_telepon' => 'required',
            'email' => 'required|email',
        ]);

        $peserta = Peserta::create($request->all());

        return response()->json([
            'message' => 'Data peserta berhasil ditambahkan',
            'data' => $peserta
        ], 201);
    }

    // Menampilkan satu data peserta
    public function show(string $id)
    {
        $peserta = Peserta::findOrFail($id);

        return response()->json($peserta);
    }

    // Update data peserta
    public function update(Request $request, string $id)
    {
        $peserta = Peserta::findOrFail($id);

        $peserta->update($request->all());

        return response()->json([
            'message' => 'Data peserta berhasil diupdate',
            'data' => $peserta
        ]);
    }

    // Hapus data peserta
    public function destroy(string $id)
    {
        $peserta = Peserta::findOrFail($id);
        $peserta->delete();

        return response()->json([
            'message' => 'Data peserta berhasil dihapus'
        ]);
    }
}