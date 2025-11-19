<?php

namespace App\Http\Controllers;

use App\Models\Kamar;
use App\Models\KategoriKamar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class KamarController extends Controller
{
    public function index()
    {
        $data = Kamar::with('kategori')->get();
        return view('kamar.index', compact('data'));
    }

    public function create()
    {
        $kategori = KategoriKamar::all();
        return view('kamar.create', compact('kategori'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_kategori' => 'required',
            'nama' => 'required',
            'jumlah_kamar' => 'required|integer',
            'ukuran_kamar' => 'required',
            'jumlah_ranjang' => 'required|integer',
            'kapasitas_kamar' => 'required|integer',
            'harga' => 'required|integer',
            'foto1' => 'nullable|image',
            'foto2' => 'nullable|image',
        ]);

        $data = $request->all();

        if ($request->hasFile('foto1')) {
            $data['foto1'] = $request->file('foto1')->store('kamar', 'public');
        }
        if ($request->hasFile('foto2')) {
            $data['foto2'] = $request->file('foto2')->store('kamar', 'public');
        }

        Kamar::create($data);

        return redirect()->route('kamar.index')->with('success', 'Data kamar berhasil ditambahkan.');
    }

    public function show($id)
    {
        $kamar = Kamar::with('kategori')->findOrFail($id);
        return view('kamar.detail', compact('kamar'));
    }

    public function edit($id)
    {
        $data = Kamar::findOrFail($id);
        $kategori = KategoriKamar::all();
        return view('kamar.edit', compact('data', 'kategori'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'id_kategori' => 'required',
            'nama' => 'required',
            'jumlah_kamar' => 'required|integer',
            'ukuran_kamar' => 'required',
            'jumlah_ranjang' => 'required|integer',
            'kapasitas_kamar' => 'required|integer',
            'harga' => 'required|integer',
            'foto1' => 'nullable|image',
            'foto2' => 'nullable|image',
        ]);

        $kamar = Kamar::findOrFail($id);
        $data = $request->all();

        if ($request->hasFile('foto1')) {
            if ($kamar->foto1 && Storage::disk('public')->exists($kamar->foto1)) {
                Storage::disk('public')->delete($kamar->foto1);
            }
            $data['foto1'] = $request->file('foto1')->store('kamar', 'public');
        }

        if ($request->hasFile('foto2')) {
            if ($kamar->foto2 && Storage::disk('public')->exists($kamar->foto2)) {
                Storage::disk('public')->delete($kamar->foto2);
            }
            $data['foto2'] = $request->file('foto2')->store('kamar', 'public');
        }

        $kamar->update($data);

        return redirect()->route('kamar.index')->with('success', 'Data kamar berhasil diupdate.');
    }

    public function destroy($id)
    {
        $kamar = Kamar::findOrFail($id);

        if ($kamar->foto1 && Storage::disk('public')->exists($kamar->foto1)) {
            Storage::disk('public')->delete($kamar->foto1);
        }
        if ($kamar->foto2 && Storage::disk('public')->exists($kamar->foto2)) {
            Storage::disk('public')->delete($kamar->foto2);
        }

        $kamar->delete();

        return redirect()->route('kamar.index')->with('success', 'Data kamar berhasil dihapus.');
    }
}
