<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use Illuminate\Http\Request;

class BukuApiController extends Controller
{

    public function index()
    {
        $buku = Buku::all();
        return response()->json([
            'status' => 'success',
            'data' => $buku
        ], 200);
    }

    public function show($id)
    {
        $buku = Buku::find($id);
        if (!$buku) {
            return response()->json(['status' => 'error', 'message' => 'Buku tidak ditemukan'], 404);
        }
        return response()->json(['status' => 'success', 'data' => $buku], 200);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul' => 'required|string',
            'penulis' => 'required|string',
            'kategori' => 'required|string',
            'isbn' => 'required|string',
            'tahun' => 'required|integer',
            'penerbit' => 'required|string',
            'halaman' => 'required|integer',
            'deskripsi' => 'nullable|string',
        ]);

        $buku = Buku::create($validated);

        return response()->json([
            'status' => 'success',
            'message' => 'Buku berhasil ditambahkan',
            'data' => $buku
        ], 201);
    }

    public function update(Request $request, $id)
    {
        $buku = Buku::find($id);
        if (!$buku) {
            return response()->json(['status' => 'error', 'message' => 'Buku tidak ditemukan'], 404);
        }

        $validated = $request->validate([
            'judul' => 'sometimes|required|string',
            'penulis' => 'sometimes|required|string',
            'kategori' => 'sometimes|required|string',
            'isbn' => 'sometimes|required|string',
            'tahun' => 'sometimes|required|integer',
            'penerbit' => 'sometimes|required|string',
            'halaman' => 'sometimes|required|integer',
            'deskripsi' => 'nullable|string',
        ]);

        $buku->update($validated);

        return response()->json([
            'status' => 'success',
            'message' => 'Buku berhasil diperbarui',
            'data' => $buku
        ], 200);
    }

    public function destroy($id)
    {
        $buku = Buku::find($id);
        if (!$buku) {
            return response()->json(['status' => 'error', 'message' => 'Buku tidak ditemukan'], 404);
        }

        $buku->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Buku berhasil dihapus'
        ], 200);
    }
}