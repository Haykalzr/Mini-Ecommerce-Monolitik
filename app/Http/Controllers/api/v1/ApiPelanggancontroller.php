<?php

namespace App\Http\Controllers\api\v1;

use App\Http\Controllers\Controller;
use App\Models\Pelanggan;
use App\Models\Produk;
use App\Models\Pesanan;
use App\Models\LogAktivitas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\DB;

class ApiPelangganController extends Controller
{
        /**
     * @OA\Post(
     *     path="/api/store_pelanggan",
     *     tags={"Pelanggan"},
     *     summary="Menambahkan pelanggan baru",
     *     description="Endpoint ini digunakan untuk menambahkan data pelanggan baru ke dalam database.",
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"nama_pelanggan","email","alamat"},
     *             @OA\Property(property="nama_pelanggan", type="string", example="Haykal Zufar"),
     *             @OA\Property(property="email", type="string", example="haykal@gmail.com"),
     *             @OA\Property(property="alamat", type="string", example="Jl. Melati No. 25, Jakarta")
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Pelanggan berhasil ditambahkan",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string", example="Pengguna berhasil ditambahkan")
     *         )
     *     ),
     *     @OA\Response(
     *         response=401,
     *         description="Validasi gagal atau data tidak lengkap"
     *     )
     * )
     */
    public function store_api_pelanggan(Request $request)
    {
            $validator = Validator::make($request->all(),[
            'nama_pelanggan' => 'required',
            'email' => 'required',
            'alamat' => 'required'
        ],
            [
                'nama_pelanggan.required' => 'Masukan nama lengkap anda',
                'email.required' => 'Masukan email anda',
                'alamat.required' => 'Masukan alamat anda'
            ]
        );

        if($validator->fails()){
            return response()->json([
                'success' => false,
                'message' => 'Isi detail pengguna terlebih dahulu',
                'data'    => $validator->errors()
            ], 401);
        } else {
            $pelanggan = Pelanggan::create([
                'nama_pelanggan' => $request->input('nama_pelanggan'),
                'email' => $request->input('email'),
                'alamat' => $request->input('alamat')
            ]);

            if ($pelanggan) {
                $detail_aksi = $request->all();
                $detail_aksi_json = json_encode($detail_aksi);
                $log = LogAktivitas::create([
                    'tipe_aksi' => 'CREATE_PELANGGAN',
                    'detail_aksi' => $detail_aksi_json
                ]);
                return response()->json([
                    'success' => true,
                    'message' => 'Pengguna berhasil ditambahkan'
                ], 200);
            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'Pengguna gagal ditambahkan'
                ], 401);
            }
        }
    }
        

    /**
     * @OA\Get(
     *     path="/api/select_pelanggan",
     *     tags={"Pelanggan"},
     *     summary="Menampilkan semua pelanggan",
     *     @OA\Response(
     *         response=200,
     *         description="Daftar pelanggan berhasil ditampilkan"
     *     )
     * )
     */
    public function select_api_pelanggan()
    {
        // $request = Request::create('/select_api_produk', 'GET');
        // $response = app()->handle($request);
        // $data = json_decode($response->getContent(), true);

        $pelanggan = Pelanggan::oldest()->get();
        return response()->json([
            'success' => true,
            'message' => 'Data seluruh pelanggan berhasil ditampilkan',
            'data'    => $pelanggan
        ], 200);
    }

        /**
     * @OA\Get(
     *     path="/api/show_pelanggan/{id}",
     *     tags={"Pelanggan"},
     *     summary="Menampilkan detail pelanggan berdasarkan ID",
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         description="ID pelanggan",
     *         @OA\Schema(type="integer", example=1)
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Data pelanggan ditemukan"
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Pelanggan tidak ditemukan"
     *     )
     * )
     */
    public function show_api_pelanggan($id)
    {
        $pelanggan = Pelanggan::whereId($id)->first();

        if($pelanggan){
            return response()->json([
            'success' => true,
            'message' => 'Berikut ini data pelanggan terkait',
            'data'    => $pelanggan
            ], 200);
        } else {
            return response()->json([
                'success' => false,
                'message' => 'Pelanggan tidak ditemukan',
                'data'    => ''
            ], 404);
        }
    }

    /**
     * @OA\Get(
     *     path="/api/show_pesanan_pelanggan/{id}",
     *     tags={"Pelanggan"},
     *     summary="Menampilkan semua pesanan dari pelanggan tertentu",
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         description="id_pelanggan",
     *         @OA\Schema(type="integer", example=1)
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Pesanan pelanggan berhasil ditampilkan"
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Tidak ada pesanan untuk pelanggan ini"
     *     )
     * )
     */
    public function show_api_pesanan_pelanggan($id)
    {
        $pesanan = DB::table('pesanans')
        ->join('pelanggans', 'pelanggans.id', '=', 'pesanans.id_pelanggan')
        ->join('produks', 'produks.id', '=', 'pesanans.id_produk')
        ->where('pelanggans.id', $id)
        ->select('produks.nama_produk', 'pesanans.jumlah', 'pesanans.total_harga', 'pesanans.status_pesanan')
        ->get();

        if($pesanan){
            return response()->json([
                'success' => true,
                'message' => 'Berikut ini pesanan yang dibuat oleh pengguna',
                'data'    => $pesanan
            ], 200);
        } else {
            return response()->json([
                'success' => false,
                'message' => 'Tidak ada pesanan yang dibuat oleh pengguna',
                'data'    => ''
            ], 404);
        }
    }

    /**
     * @OA\Put(
     *     path="/api/update_pelanggan/{id}",
     *     tags={"Pelanggan"},
     *     summary="Memperbarui data pelanggan berdasarkan ID",
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         description="ID pelanggan yang akan diperbarui",
     *         @OA\Schema(type="integer", example=3)
     *     ),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"nama_pelanggan","email","alamat"},
     *             @OA\Property(property="nama_pelanggan", type="string", example="Budi Santoso"),
     *             @OA\Property(property="email", type="string", example="budi@example.com"),
     *             @OA\Property(property="alamat", type="string", example="Jl. Mawar No. 10, Surabaya")
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Data pelanggan berhasil diperbarui"
     *     ),
     *     @OA\Response(
     *         response=401,
     *         description="Gagal memperbarui data pelanggan"
     *     )
     * )
     */
    public function update_api_pelanggan($id, Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama_pelanggan' => 'required',
            'email' => 'required',
            'alamat' => 'required'
        ],
            [
                'nama_pelanggan.required' => 'Masukan nama lengkap anda',
                'email.required' => 'Masukan email anda',
                'alamat.required' => 'Masukan alamat anda'
            ]
        );

        if($validator->fails()){
            return response()->json([
                'success' => false,
                'message' => 'Mohon isi data diri anda dengan benar'
            ]);
        } else {
            $pelanggan = Pelanggan::whereId($id)->update([
                'nama_pelanggan' => $request->input('nama_pelanggan'),
                'email' => $request->input('email'),
                'alamat' => $request->input('alamat')
            ]);
        }
            if ($pelanggan){
                $detail_aksi = $request->all();
                $detail_aksi_json = json_encode($detail_aksi);
                $log = LogAktivitas::create([
                    'tipe_aksi' => 'UDPATE_PELANGGAN',
                    'detail_aksi' => $detail_aksi_json
                ]);
                return response()->json([
                    'success' => true,
                    'message' => 'Data diri pengguna berhasil diedit'
                ], 200);
            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'Data diri pengguna gagal diedit'
                ], 401);
            }
    }

    /**
     * @OA\Delete(
     *     path="/api/delete_pelanggan/{id}",
     *     tags={"Pelanggan"},
     *     summary="Menghapus data pelanggan berdasarkan ID",
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         description="ID pelanggan yang akan dihapus",
     *         @OA\Schema(type="integer", example=5)
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Pelanggan berhasil dihapus"
     *     ),
     *     @OA\Response(
     *         response=401,
     *         description="Gagal menghapus pelanggan"
     *     )
     * )
     */
    public function delete_api_pelanggan($id)
    {
        $pelanggan = Pelanggan::find($id);
        if($pelanggan){
            $detail_aksi_json = json_encode($pelanggan->toArray());
            $pelanggan->delete();
                $log = LogAktivitas::create([ 
                    'tipe_aksi' => 'DELETE_PELANGGAN',
                    'detail_aksi' => $detail_aksi_json
                ]);
            return response()->json([
                'success' => true,
                'message' => 'Data pengguna berhasil dihapus'
            ], 200);
        } else {
            return response()->json([
                'success' => false,
                'message' => 'Data pengguna gagal dihapus'
            ]);
        }
    }
}
