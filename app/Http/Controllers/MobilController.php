<?php

namespace App\Http\Controllers;

use App\Models\Mobil;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MobilController extends Controller
{
    public function index()
    {
        $mobils = Mobil::paginate(10); // ← tambahkan paginate
        return view('mobils.index', compact('mobils'));
    }


    public function create()
    {
        return view('mobils.create', ['title' => 'Tambah Mobil']);
    }

    public function store(Request $request)
    {
        $request->validate([
            'merk' => 'required|string|max:100',
            'model' => 'required|string|max:100',
            'tahun' => 'required|integer|min:1900|max:' . (date('Y') + 1),
            'warna' => 'required|string|max:50',
            'harga' => 'required|numeric|min:0',
            'tipe_bahan_bakar' => 'required|in:Bensin,Solar,Listrik,Hybrid',
            'kapasitas_mesin' => 'required|integer|min:0|max:10000',
            'jumlah_tempat_duduk' => 'required|integer|min:1|max:20',
            'transmisi' => 'required|in:Manual,Automatic,CVT',
            'kilometer' => 'required|integer|min:0',
            'deskripsi' => 'nullable|string',
            'gambar' => 'nullable|image|mimes:jpg,png,jpeg,gif|max:2048',
            'nomor_plat' => 'nullable|string|max:15|unique:mobils,nomor_plat',
            'nomor_rangka' => 'nullable|string|max:50|unique:mobils,nomor_rangka',
            'nomor_mesin' => 'nullable|string|max:50|unique:mobils,nomor_mesin',
            'tersedia' => 'required|boolean',
        ]);

        $data = $request->all();

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('mobils', 'public');
        }

        Mobil::create($data);
        return redirect()->route('mobils.index')->with('success', 'Data berhasil ditambahkan');
    }

    public function show(Mobil $mobil)
    {
        return view('mobils.show', compact('mobil'));
    }

    public function edit(Mobil $mobil)
    {
        return view('mobils.create', ['title' => 'Edit Mobil', 'mobil' => $mobil]);
    }

    public function update(Request $request, Mobil $mobil)
    {
        $request->validate([
            'merk' => 'required|string|max:100',
            'model' => 'required|string|max:100',
            'tahun' => 'required|integer|min:1900|max:' . (date('Y') + 1),
            'warna' => 'required|string|max:50',
            'harga' => 'required|numeric|min:0',
            'tipe_bahan_bakar' => 'required|in:Bensin,Solar,Listrik,Hybrid',
            'kapasitas_mesin' => 'required|integer|min:0|max:10000',
            'jumlah_tempat_duduk' => 'required|integer|min:1|max:20',
            'transmisi' => 'required|in:Manual,Automatic,CVT',
            'kilometer' => 'required|integer|min:0',
            'deskripsi' => 'nullable|string',
            'gambar' => 'nullable|image|mimes:jpg,png,jpeg,gif|max:2048',
            'nomor_plat' => 'nullable|string|max:15|unique:mobils,nomor_plat,' . $mobil->id,
            'nomor_rangka' => 'nullable|string|max:50|unique:mobils,nomor_rangka,' . $mobil->id,
            'nomor_mesin' => 'nullable|string|max:50|unique:mobils,nomor_mesin,' . $mobil->id,
            'tersedia' => 'required|boolean',
        ]);

        $data = $request->all();

        if ($request->hasFile('gambar')) {
            // Delete old image if exists
            if ($mobil->gambar) {
                \Storage::disk('public')->delete($mobil->gambar);
            }
            $data['gambar'] = $request->file('gambar')->store('mobils', 'public');
        }

        $mobil->update($data);
        return redirect()->route('mobils.index')->with('success', 'Data berhasil diupdate');
    }

    public function destroy(Mobil $mobil)
    {
        // Delete image if exists
        if ($mobil->gambar) {
            Storage::disk('public')->delete($mobil->gambar);
        }

        $mobil->delete();
        return redirect()->route('mobils.index')->with('success', 'Data berhasil dihapus');
    }
}
