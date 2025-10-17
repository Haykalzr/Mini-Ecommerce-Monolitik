<?php

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Homecontroller;
use App\Http\Controllers\Pelanggancontroller;
use App\Http\Controllers\Produkcontroller;
use App\Http\Controllers\Pesanancontroller;

use App\Http\Controllers\Api\v1\ApiProdukcontroller;
use App\Http\Controllers\Api\v1\ApiPelanggancontroller;
use App\Http\Controllers\Api\v1\ApiPesanancontroller;

Route::get('/', function () {
    return view('welcome');
});

Route::get('home', [Homecontroller::class, 'home'])->name('home');

Route::post('store_api_pelanggan', [ApiPelanggancontroller::class, 'store_api_pelanggan'])->name('store_api_pelanggan');
Route::get('select_api_pelanggan', [ApiPelanggancontroller::class, 'select_api_pelanggan'])->name('select_api_pelanggan');
Route::get('show_api_pelanggan/{id}', [ApiPelanggancontroller::class, 'show_api_pelanggan'])->name('show_api_pelanggan');
Route::put('update_api_pelanggan/{id}', [ApiPelanggancontroller::class, 'update_api_pelanggan'])->name('update_api_pelanggan');
Route::delete('delete_api_pelanggan/{id}', [ApiPelanggancontroller::class, 'delete_api_pelanggan'])->name('delete_api_pelanggan');
Route::get('show_api_pesanan_pelanggan/{id}', [ApiPelanggancontroller::class, 'show_api_pesanan_pelanggan'])->name('show_api_pesanan_pelanggan');

Route::get('list_pelanggan', [Pelanggancontroller::class, 'list_pelanggan'])->name('list_pelanggan');
Route::get('show_pesanan_pelanggan/{id}', [Pelanggancontroller::class, 'show_pesanan_pelanggan'])->name('show_pesanan_pelanggan');
Route::get('delete_pelanggan/{id}', [Pelanggancontroller::class, 'delete_pelanggan'])->name('delete_pelanggan');
Route::get('tambah_pelanggan', [Pelanggancontroller::class, 'tambah_pelanggan'])->name('tambah_pelanggan');
Route::post('store_pelanggan', [Pelanggancontroller::class, 'store_pelanggan'])->name('store_pelanggan');
Route::get('edit_pelanggan/{id}', [Pelanggancontroller::class, 'edit_pelanggan'])->name('edit_pelanggan');
Route::put('update_pelanggan/{id}', [Pelanggancontroller::class, 'update_pelanggan'])->name('update_pelanggan');

Route::get('list_produk', [Produkcontroller::class, 'list_produk'])->name('list_produk');
Route::get('delete_produk/{id}', [Produkcontroller::class, 'delete_produk'])->name('delete_produk');
Route::get('tambah_produk', [Produkcontroller::class, 'tambah_produk'])->name('tambah_produk');
Route::post('store_produk', [Produkcontroller::class, 'store_produk'])->name('store_produk');
Route::get('edit_produk/{id}', [Produkcontroller::class, 'edit_produk'])->name('edit_produk');
Route::put('update_produk/{id}', [Produkcontroller::class, 'update_produk'])->name('update_produk');

Route::post('store_api_produk', [ApiProdukcontroller::class, 'store_api_produk'])->name('store_api_produk');
Route::get('select_api_produk', [ApiProdukcontroller::class, 'select_api_produk'])->name('select_api_produk');
Route::get('show_api_produk/{id}', [ApiProdukcontroller::class, 'show_api_produk'])->name('show_api_produk');
Route::put('update_api_produk/{id}', [ApiProdukcontroller::class, 'update_api_produk'])->name('update_api_produk');
Route::delete('delete_api_produk/{id}', [ApiProdukcontroller::class, 'delete_api_produk'])->name('delete_api_produk');
Route::get('low_api_stock/{stok}', [ApiProdukcontroller::class, 'low_api_stock'])->name('low_api_stock');

Route::get('list_pesanan', [Pesanancontroller::class, 'list_pesanan'])->name('list_pesanan');
Route::get('delete_pesanan/{id}', [Pesanancontroller::class, 'delete_pesanan'])->name('delete_pesanan');
Route::get('tambah_pesanan', [Pesanancontroller::class, 'tambah_pesanan'])->name('tambah_pesanan');
Route::post('store_pesanan', [Pesanancontroller::class, 'store_pesanan'])->name('store_pesanan');
Route::get('edit_pesanan/{id}', [Pesanancontroller::class, 'edit_pesanan'])->name('edit_pesanan');
Route::post('update_pesanan/{id}', [Pesanancontroller::class, 'update_pesanan'])->name('update_pesanan');

Route::post('store_api_pesanan', [ApiPesanancontroller::class, 'store_api_pesanan'])->name('store_api_pesanan');
Route::get('select_api_pesanan', [ApiPesanancontroller::class, 'select_api_pesanan'])->name('select_api_pesanan');
Route::get('show_api_pesanan/{id}', [ApiPesanancontroller::class, 'show_api_pesanan'])->name('show_api_pesanan');
Route::post('update_api_pesanan/{id}', [ApiPesanancontroller::class, 'update_api_pesanan'])->name('update_api_pesanan');
Route::delete('delete_api_pesanan/{id}', [ApiPesanancontroller::class, 'delete_api_pesanan'])->name('delete_api_pesanan');