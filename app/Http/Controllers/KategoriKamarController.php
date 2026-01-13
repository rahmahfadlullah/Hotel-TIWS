<?php

namespace App\Http\Controllers;

use App\Models\KategoriKamar;
use Illuminate\Http\Request;

class KategoriKamarController extends Controller
{
    public function index()
    {
        $data = KategoriKamar::all();
        return view('kategori.index', compact('data'));
    }

    public function create()
    {
        return view('kategori.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'deskripsi' => 'nullable'
        ]);

        KategoriKamar::create($request->all());

        return redirect()->route('kategori.index')
                         ->with('success', 'Data berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $data = KategoriKamar::findOrFail($id);
        return view('kategori.edit', compact('data'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required',
            'deskripsi' => 'nullable'
        ]);

        $data = KategoriKamar::findOrFail($id);
        $data->update($request->all());

        return redirect()->route('kategori.index')
                         ->with('success', 'Data berhasil diperbarui.');
    }

    public function destroy($id)
    {
        KategoriKamar::destroy($id);

        return redirect()->route('kategori.index')
                         ->with('success', 'Data berhasil dihapus.');
    }
}
