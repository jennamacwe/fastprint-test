<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\Kategori;
use App\Models\Status;
use Illuminate\Http\Request;

class ProdukController extends Controller
{
    public function index()
    {
        // $produk = Produk::with(['kategori', 'status'])
        //     ->whereHas('status', function ($q) {
        //         $q->where('nama_status', 'bisa dijual');
        //     })
        //     ->get();

        // return view('produk.index', compact('produk'));
        return view('produk.index', [
            'produk' => Produk::with(['kategori', 'status'])
                ->whereHas('status', function ($q) {
                    $q->where('nama_status', 'bisa dijual');
                })
                ->get(),
            'kategori' => Kategori::all(),
            'status' => Status::all()
        ]);
    }

    public function create()
    {
        return view('produk.create', [
            'kategori' => Kategori::all(),
            'status' => Status::all()
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_produk' => 'required',
            'harga' => 'required|numeric',
            'kategori_id' => 'required',
            'status_id' => 'required',
        ], [
            'nama_produk.required' => 'Nama produk wajib diisi',
            'harga.required' => 'Harga wajib diisi',
            'harga.numeric' => 'Harga harus berupa angka',
        ]);

        Produk::create($request->all());

        return redirect('/produk')->with('success', 'Produk berhasil ditambahkan');   
    }

    public function edit($id)
    {
        return view('produk.edit', [
            'produk' => Produk::findOrFail($id),
            'kategori' => Kategori::all(),
            'status' => Status::all()
        ]);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_produk' => 'required',
            'harga' => 'required|numeric',
            'kategori_id' => 'required',
            'status_id' => 'required',
        ], [
            'nama_produk.required' => 'Nama produk wajib diisi',
            'harga.required' => 'Harga wajib diisi',
            'harga.numeric' => 'Harga harus berupa angka',
        ]);

        $produk = Produk::findOrFail($id);
        $produk->update($request->all());

        return redirect('/produk')->with('success', 'Produk berhasil diupdate');
    }

    public function destroy($id)
    {
        Produk::findOrFail($id)->delete();
        return redirect('/produk')->with('success', 'Produk berhasil dihapus');
    }
}
