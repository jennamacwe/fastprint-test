<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class FastprintApiService
{
    public function fetchProduk()
    {
        $username = 'tesprogrammer270126C19';
        $password = md5('bisacoding-27-01-26');

        $response = Http::asForm()->post(
            'https://recruitment.fastprint.co.id/tes/api_tes_programmer',
            [
                'username' => $username,
                'password' => $password,
            ]
        );

        if ($response->failed()) {
            throw new \Exception('Gagal mengambil data dari API');
        }

        return $response->json()['data'];
    }
}