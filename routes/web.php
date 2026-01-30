<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ImportProdukController;
use App\Http\Controllers\ProdukController;
use Illuminate\Support\Facades\Http;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return redirect('/produk');
});


Route::get('/test-api', function () {
    $username = 'tesprogrammer270126C19'; // SESUAI HEADER
    $password = md5('bisacoding-27-01-26'); // SESUAI TANGGAL HARI INI

    $response = Http::asForm()->post(
        'https://recruitment.fastprint.co.id/tes/api_tes_programmer',
        [
            'username' => $username,
            'password' => $password,
        ]
    );

    return [
        'status' => $response->status(),
        'headers' => $response->headers(),
        'cookies' => $response->cookies(),
        'body' => $response->json(),
    ];
});

Route::get('/import-produk', [ImportProdukController::class, 'import']);
Route::get('/produk', [ProdukController::class, 'index']);

Route::get('/produk/create', [ProdukController::class, 'create']);
Route::post('/produk', [ProdukController::class, 'store']);

Route::get('/produk/{id}/edit', [ProdukController::class, 'edit']);
Route::post('/produk/{id}', [ProdukController::class, 'update']);

Route::get('/produk/{id}/delete', [ProdukController::class, 'destroy']);