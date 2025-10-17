<?php

namespace App\Http\Controllers;
use App\Exports\AgencyExports;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

class PesananController extends Controller
{
    public function list_pesanan()
    {
        $request = Request::create('/select_api_pesanan', 'GET');
        $response = app()->handle($request);
        $data = json_decode($response->getContent(), true);

        $pesanan = $data['data'];
        return view('list_pesanan', compact('pesanan'));
    }

    public function tambah_pesanan()
    {
        $requestPelanggan = Request::create('/select_api_pelanggan', 'GET');
        $responsePelanggan = app()->handle($requestPelanggan);
        $dataPelanggan = json_decode($responsePelanggan->getContent(), true);
        $pelanggan = $dataPelanggan['data'] ?? [];

        $requestProduk = Request::create('/select_api_produk', 'GET');
        $responseProduk = app()->handle($requestProduk);
        $dataProduk = json_decode($responseProduk->getContent(), true);
        $produk = $dataProduk['data'] ?? [];

        $requestPesanan = Request::create('/select_api_pesanan', 'GET');
        $responsePesanan = app()->handle($requestPesanan);
        $dataPesanan = json_decode($responsePesanan->getContent(), true);
        $pesanan = $dataPesanan['data'] ?? [];

        return view('tambah_pesanan', compact('pelanggan', 'produk', 'pesanan'));
    }

    public function store_pesanan(Request $request)
    {
        $apiRequest = Request::create('/store_api_pesanan', 'POST', [
            'id_pelanggan' => $request->id_pelanggan,
            'id_produk' => $request->id_produk,
            'jumlah' => $request->jumlah,
            'status_pesanan' => $request->status_pesanan,
        ]);

        $response = app()->handle($apiRequest);
        $data = json_decode($response->getContent(), true);

        if (isset($data['success']) && $data['success'] === true) {
            $requestList = Request::create('/select_api_pesanan', 'GET');
            $responseList = app()->handle($requestList);
            $dataList = json_decode($responseList->getContent(), true);

            $pesanan = $dataList['data'] ?? [];
            return view('list_pesanan', compact('pesanan'));
        } else {
            return redirect()->route('tambah_pesanan');
        }
    }

    public function edit_pesanan($id)
    {
        $pesananrequest = Request::create("/show_api_pesanan/{$id}", 'GET');
        $pesananresponse = app()->handle($pesananrequest);
        $data = json_decode($pesananresponse->getContent(), true);
        $pesanan = $data['data'][0];

        $produkrequest = Request::create('/select_api_produk/', 'GET');
        $produkresponse = app()->handle($produkrequest);
        $data = json_decode($produkresponse->getContent(), true);
        $produk = $data['data'];

        $pelangganrequest = Request::create("/show_api_pelanggan/{$id}", 'GET');
        $pelangganresponse = app()->handle($pelangganrequest);
        $data = json_decode($pelangganresponse->getContent(), true);
        $pelanggan = $data['data'];

        return view('edit_pesanan', compact('pesanan', 'produk', 'pelanggan'));
    }

    public function update_pesanan($id, Request $request)
    {
        $internalRequest = Request::create("/update_api_pesanan/{$id}", 'POST', [
            'id_produk' => $request->id_produk,
            'jumlah' => $request->jumlah,
            'status_pesanan' => $request->status_pesanan,
        ]);

        $response = app()->handle($internalRequest);
        $data = json_decode($response->getContent(), true);

        $requestList = Request::create('/select_api_pesanan', 'GET');
        $pesananresponseList = app()->handle($requestList);
        $pesanandataList = json_decode($pesananresponseList->getContent(), true);
        $pesanan = $pesanandataList['data'] ?? [];

        if (isset($data['success']) && $data['success'] === true) {
            return view('list_pesanan', compact('pesanan'));
        } else {
            return redirect()->route('list_pesanan');
        }
    }

    public function delete_pesanan($id)
    {
        $request = Request::create("/delete_api_pesanan/{$id}", 'DELETE');

        $response = app()->handle($request);
        $data = json_decode($response->getContent(), true);

        if (isset($data['success']) && $data['success'] === true) {
            $reqList = Request::create('/select_api_pesanan', 'GET');
            $resList = app()->handle($reqList);
            $dataList = json_decode($resList->getContent(), true);

            $pesanan = $dataList['data'] ?? [];

            return view('list_pesanan', compact('pesanan'));
        } else {
            return redirect()->route('list_pesanan');
        }
    }
}
