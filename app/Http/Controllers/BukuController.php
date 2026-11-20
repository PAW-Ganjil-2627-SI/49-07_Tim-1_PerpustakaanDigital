<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use Illuminate\Http\Request;

class BukuController extends Controller
{
   
    public function index(Request $request)
    {
        $q = $request->q;

        $buku = Buku::when($q, function ($query) use ($q) {
            $query->where('judul', 'like', "%$q%")
                  ->orWhere('penulis', 'like', "%$q%");
        })->orderByDesc('id')->get();

        return view('buku.index', compact('buku', 'q'));
    }

  
    public function create()
    {
        return view('buku.create');
    }

   
    public function store(Request $request)
    {
        Buku::create($this->validasi($request));

        return redirect()->route('buku.index')
            ->with('sukses', 'Buku berhasil ditambahkan!');
    }

   
    public function show(Buku $buku)
    {
        return view('buku.show', compact('buku'));
    }


    public function edit(Buku $buku)
    {
        return view('buku.edit', compact('buku'));
    }


    public function update(Request $request, Buku $buku)
    {
        $buku->update($this->validasi($request));

        return redirect()->route('buku.show', $buku)
            ->with('sukses', 'Buku berhasil diperbarui!');
    }


    public function destroy(Buku $buku)
    {
        $buku->delete();

        return redirect()->route('buku.index')
            ->with('sukses', 'Buku berhasil dihapus!');
    }

    private function validasi(Request $request): array
    {
        return $request->validate([
            'judul'     => 'required|max:150',
            'penulis'   => 'required|max:100',
            'kategori'  => 'required|max:50',
            'isbn'      => 'nullable|max:30',
            'tahun'     => 'nullable|integer|min:1000|max:2100',
            'penerbit'  => 'nullable|max:100',
            'halaman'   => 'nullable|integer|min:1',
            'deskripsi' => 'nullable',
        ]);
    }
}
