<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\Kategori;
use App\Models\Status;
use App\Services\FastprintApiService;

class ImportProdukController extends Controller
{
    public function import(FastprintApiService $service)
    {
        $data = $service->fetchProduk();

        foreach ($data as $item) {

            // KATEGORI
            $kategori = Kategori::firstOrCreate([
                'nama_kategori' => $item['kategori']
            ]);

            // STATUS
            $status = Status::firstOrCreate([
                'nama_status' => $item['status']
            ]);

            // PRODUK
            Produk::create([
                'nama_produk' => $item['nama_produk'],
                'harga'       => $item['harga'],
                'kategori_id' => $kategori->id_kategori,
                'status_id'   => $status->id_status,
            ]);
        }

        return 'Import produk berhasil';
    }
}
