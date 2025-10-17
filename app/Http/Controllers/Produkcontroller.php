<?php

namespace App\Http\Controllers;
use App\Exports\AgencyExports;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

class Produkcontroller extends Controller
{
    public function list_produk()
    {
        $request = Request::create('/select_api_produk', 'GET');
        $response = app()->handle($request);
        $data = json_decode($response->getContent(), true);

        $produk = $data['data'];

        return view('list_produk', compact('produk'));
    }

    public function tambah_produk()
    {
        return view('tambah_produk');
    }

    public function store_produk(Request $request)
    {
        $apiRequest = Request::create('/store_api_produk', 'POST', [
            'nama_produk' => $request->nama_produk,
            'deskripsi' => $request->deskripsi,
            'harga' => $request->harga,
            'stok' => $request->stok,
        ]);

        $response = app()->handle($apiRequest);

        $data = json_decode($response->getContent(), true);

        if (isset($data['success']) && $data['success'] === true) {
            $reqList = Request::create('/select_api_produk', 'GET');
            $resList = app()->handle($reqList);
            $dataList = json_decode($resList->getContent(), true);

            $produk = $dataList['data'] ?? [];

            return view('list_produk', compact('produk'));
        } else {
            return redirect()->route('tambah_produk');
        }
    }

    public function edit_produk($id)
    {
        $request = Request::create("/show_api_produk/{$id}", 'GET');
        $response = app()->handle($request);
        $data = json_decode($response->getContent(), true);

        $produk = $data['data'][0] ?? null;

        return view('edit_produk', compact('produk'));
    }

    public function update_produk($id, Request $request)
    {
        $apiRequest = Request::create("/update_api_produk/{$id}", 'PUT', [
            'nama_produk' => $request->nama_produk,
            'deskripsi' => $request->deskripsi,
            'harga' => $request->harga,
            'stok' => $request->stok,
        ]);
        $apiResponse = app()->handle($apiRequest);
        $data = json_decode($apiResponse->getContent(), true);

        if (isset($data['success']) && $data['success'] === true) {
            $reqList = Request::create('/select_api_produk', 'GET');
            $resList = app()->handle($reqList);
            $dataList = json_decode($resList->getContent(), true);

            $produk = $dataList['data'] ?? [];

            return view('list_produk', compact('produk'));
        } else {
            return redirect()->route('list_produk');
        }
    }

    public function delete_produk($id)
    {
        $request = Request::create("/delete_api_produk/{$id}", 'DELETE');

        $response = app()->handle($request);
        $data = json_decode($response->getContent(), true);

        if (isset($data['success']) && $data['success'] === true) {
            $reqList = Request::create('/select_api_produk', 'GET');
            $resList = app()->handle($reqList);
            $dataList = json_decode($resList->getContent(), true);

            $produk = $dataList['data'] ?? [];

            return view('list_produk', compact('produk'));
        } else {
            return redirect()->route('list_produk');
        }
    }
}
