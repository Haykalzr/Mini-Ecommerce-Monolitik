<?php

namespace App\Http\Controllers;
use App\Exports\AgencyExports;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

class Pelanggancontroller extends Controller
{
    public function list_pelanggan()
    {
        $request = Request::create('/select_api_pelanggan', 'GET');
        $response = app()->handle($request);
        $data = json_decode($response->getContent(), true);

        $pelanggan = $data['data'];
        return view('list_pelanggan', compact('pelanggan'));
    }

    public function tambah_pelanggan()
    {
        return view('tambah_pelanggan');
    }

public function store_pelanggan(Request $request)
{
    $apiRequest = Request::create('/store_api_pelanggan', 'POST', [
        'nama_pelanggan' => $request->nama_pelanggan,
        'email' => $request->email,
        'alamat' => $request->alamat,
    ]);

    $response = app()->handle($apiRequest);
    $data = json_decode($response->getContent(), true);

    if (isset($data['success']) && $data['success'] === true) {
        $requestList = Request::create('/select_api_pelanggan', 'GET');
        $responseList = app()->handle($requestList);
        $dataList = json_decode($responseList->getContent(), true);

        $pelanggan = $dataList['data'] ?? [];

        return view('list_pelanggan', compact('pelanggan'));
    } else {
        return redirect()->route('tambah_pelanggan');
    }
}

    public function edit_pelanggan($id)
    {
        $request = Request::create("/show_api_pelanggan/{$id}", 'GET');
        $response = app()->handle($request);
        $data = json_decode($response->getContent(), true);

        $pelanggan = $data['data'];

        return view('edit_pelanggan', compact('pelanggan'));
    }

    public function update_pelanggan($id, Request $request)
    {
        $request = Request::create("/update_api_pelanggan/{$id}", 'PUT', [
            'nama_pelanggan' => $request->nama_pelanggan,
            'email' => $request->email,
            'alamat' => $request->alamat
        ]);
        $response = app()->handle($request);
        $data = json_decode($response->getContent(), true);

        $requestList = Request::create('/select_api_pelanggan', 'GET');
        $responseList = app()->handle($requestList);
        $dataList = json_decode($responseList->getContent(), true);

        $pelanggan = $dataList['data'] ?? [];

        return view('list_pelanggan', compact('pelanggan'));
    }

public function delete_pelanggan($id)
{
    $request = Request::create("/delete_api_pelanggan/{$id}", 'DELETE');

    $response = app()->handle($request);
    $data = json_decode($response->getContent(), true);

    if (isset($data['success']) && $data['success'] === true) {
        $reqList = Request::create('/select_api_pelanggan', 'GET');
        $resList = app()->handle($reqList);
        $dataList = json_decode($resList->getContent(), true);

        $pelanggan = $dataList['data'] ?? [];

        return view('list_pelanggan', compact('pelanggan'));
    } else {
        return redirect()->route('list_pelanggan');
    }
}

public function show_pesanan_pelanggan($id)
{
    $reqPelanggan = Request::create('/select_api_pelanggan', 'GET');
    $resPelanggan = app()->handle($reqPelanggan);
    $dataPelanggan = json_decode($resPelanggan->getContent(), true);
    $pelanggan = $dataPelanggan['data'] ?? [];

    $reqPesanan = Request::create("/show_api_pesanan_pelanggan/{$id}", 'GET');
    $resPesanan = app()->handle($reqPesanan);
    $dataPesanan = json_decode($resPesanan->getContent(), true);
    $pesanan_pelanggan = $dataPesanan['data'] ?? [];

    return view('show_pesanan_pelanggan', compact('pelanggan', 'pesanan_pelanggan'));
}
}
