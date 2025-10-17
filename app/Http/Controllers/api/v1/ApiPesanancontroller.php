<?php

namespace App\Http\Controllers\api\v1;

use App\Http\Controllers\Controller;
use App\Models\Pelanggan;
use App\Models\Produk;
use App\Models\Pesanan;
use App\Models\LogAktivitas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

class ApiPesanancontroller extends Controller
{
        /**
     * @OA\Post(
     *     path="/api/store_pesanan",
     *     tags={"Pesanan"},
     *     summary="Tambah pesanan baru",
     *     description="Membuat pesanan baru untuk pelanggan dan otomatis mengurangi stok produk.",
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"id_pelanggan", "id_produk", "jumlah", "status_pesanan"},
     *             @OA\Property(property="id_pelanggan", type="integer", example=1),
     *             @OA\Property(property="id_produk", type="integer", example=2),
     *             @OA\Property(property="jumlah", type="integer", example=3),
     *             @OA\Property(property="status_pesanan", type="string", example="Menunggu konfirmasi")
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Pesanan berhasil dibuat",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string", example="Pesanan berhasil dibuat")
     *         )
     *     ),
     *     @OA\Response(
     *         response=400,
     *         description="Stok tidak mencukupi"
     *     ),
     *     @OA\Response(
     *         response=401,
     *         description="Validasi gagal atau pesanan gagal dibuat"
     *     )
     * )
     */
    public function store_api_pesanan(Request $request)
    {
        $validator = Validator::make($request->all(),[
            'id_pelanggan' => 'required',
            'id_produk' => 'required',
            'jumlah' => 'required',
            'status_pesanan' => 'required'
        ],
            [
                'id_pelanggan.required' => 'Masukan nama pelanggan',
                'id_produk.required' => 'Masukan produk yang dipesan',
                'jumlah.required' => 'Masukan jumlah barang yang dipesan',
                'status_pesanan.required' => 'Masukan jumlah barang yang dipesan'
            ]
        );

        if($validator->fails()){
            return response()->json([
                'success' => false,
                'message' => 'Lengkapi detail pesanan terlebih dahulu',
                'data'    => $validator->errors()
            ], 401);
            
        } else {

            $produk = Produk::find($request->id_produk);
            if($produk->stok < $request->jumlah){
                return response()->json([
                    'success' => false,
                    'message' => 'Stok tidak mencukupi'
                ], 400);

            } else {
                $total = $produk->harga * $request->jumlah;
                $pesanan = Pesanan::create([
                'id_pelanggan' => $request->input('id_pelanggan'),
                'id_produk' => $request->input('id_produk'),
                'jumlah' => $request->input('jumlah'),
                'total_harga' => $total,
                'status_pesanan' => $request->input('status_pesanan')
                ]);

                $produk = Produk::find($request->id_produk);
                $produk->stok -= $request->jumlah;
                $produk->save();
            }
        }   
            if ($pesanan) {
                $detail_aksi = $request->all();
                $detail_aksi_json = json_encode([
                    'id_pesanan' => $pesanan->id,
                    $detail_aksi,
                    'sisa_stok' => $produk->stok,
                    'tanggal_pesanan' => $pesanan->tanggal_pesanan
                ]);

                $log = LogAktivitas::create([
                    'tipe_aksi' => 'CREATE_PESANAN',
                    'detail_aksi' => $detail_aksi_json
                ]);
                return response()->json([
                    'success' => true,
                    'message' => 'Pesanan berhasil dibuat'
                ], 200);
            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'Pesanan gagal dibuat'
                ], 401);
            }
        
    }

    /**
     * @OA\Get(
     *     path="/api/select_pesanan",
     *     tags={"Pesanan"},
     *     summary="Ambil semua data pesanan",
     *     description="Menampilkan seluruh daftar pesanan beserta nama pelanggan dan produk.",
     *     @OA\Response(
     *         response=200,
     *         description="Data seluruh pesanan berhasil ditampilkan",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string", example="Data seluruh pesanan berhasil ditampilkan"),
     *             @OA\Property(property="data", type="array",
     *                 @OA\Items(
     *                     @OA\Property(property="nama_pelanggan", type="string", example="Andi"),
     *                     @OA\Property(property="nama_produk", type="string", example="Laptop ASUS ROG"),
     *                     @OA\Property(property="jumlah", type="integer", example=2),
     *                     @OA\Property(property="total_harga", type="integer", example=50000000),
     *                     @OA\Property(property="status_pesanan", type="string", example="Dikirim")
     *                 )
     *             )
     *         )
     *     )
     * )
     */
    public function select_api_pesanan()
    {
        $pesanan = DB::table('pesanans')
        ->join('pelanggans', 'pelanggans.id', '=', 'pesanans.id_pelanggan')
        ->join('produks', 'produks.id', '=', 'pesanans.id_produk')
        ->select('pesanans.id', 'pesanans.id_produk', 'pelanggans.nama_pelanggan', 'produks.nama_produk', 'pesanans.jumlah', 'pesanans.total_harga', 'pesanans.status_pesanan')
        ->get();

        return response()->json([
            'success' => true,
            'message' => 'Data seluruh pesanan berhasil ditampilkan',
            'data'    => $pesanan
        ], 200);
    }

    /**
     * @OA\Get(
     *     path="/api/show_pesanan/{id}",
     *     tags={"Pesanan"},
     *     summary="Ambil data pesanan berdasarkan ID",
     *     @OA\Parameter(
     *         name="id",
     *         description="ID pesanan",
     *         required=true,
     *         in="path",
     *         @OA\Schema(type="integer", example=1)
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Data pesanan berhasil ditemukan",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string", example="Berikut ini data pesanan terkait"),
     *             @OA\Property(property="data", type="array",
     *                 @OA\Items(
     *                     @OA\Property(property="nama_pelanggan", type="string", example="Andi"),
     *                     @OA\Property(property="nama_produk", type="string", example="Laptop ASUS ROG"),
     *                     @OA\Property(property="jumlah", type="integer", example=2),
     *                     @OA\Property(property="total_harga", type="integer", example=50000000),
     *                     @OA\Property(property="status_pesanan", type="string", example="Dikirim")
     *                 )
     *             )
     *         )
     *     ),
     *     @OA\Response(response=401, description="Pesanan tidak ditemukan")
     * )
     */
    public function show_api_pesanan($id)
    {
        $pesanan = DB::table('pesanans')
        ->join('pelanggans', 'pelanggans.id', '=', 'pesanans.id_pelanggan')
        ->join('produks', 'produks.id', '=', 'pesanans.id_produk')
        ->where('pesanans.id', $id)
        ->select('pesanans.id', 'pesanans.id_produk', 'pelanggans.nama_pelanggan', 'produks.nama_produk', 'pesanans.jumlah', 'pesanans.total_harga', 'pesanans.status_pesanan')
        ->get();

        if($pesanan){
            return response()->json([
            'success' => true,
            'message' => 'Berikut ini data pesanan terkait',
            'data'    => $pesanan
            ], 200);
        } else {
            return response()->json([
                'success' => false,
                'message' => 'Pesanan tidak ditemukan',
                'data'    => ''
            ], 401);
        }
    }

    /**
     * @OA\Put(
     *     path="/api/update_pesanan/{id}",
     *     tags={"Pesanan"},
     *     summary="Update data pesanan",
     *     description="Mengubah data pesanan, menghitung ulang total harga, dan menyesuaikan stok produk.",
     *     @OA\Parameter(
     *         name="id",
     *         description="ID pesanan yang ingin diubah",
     *         required=true,
     *         in="path",
     *         @OA\Schema(type="integer", example=3)
     *     ),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"id_pelanggan", "id_produk", "jumlah", "status_pesanan"},
     *             @OA\Property(property="id_pelanggan", type="integer", example=1),
     *             @OA\Property(property="id_produk", type="integer", example=2),
     *             @OA\Property(property="jumlah", type="integer", example=5),
     *             @OA\Property(property="status_pesanan", type="string", example="Diproses")
     *         )
     *     ),
     *     @OA\Response(response=200, description="Pesanan berhasil diedit"),
     *     @OA\Response(response=400, description="Stok tidak mencukupi"),
     *     @OA\Response(response=401, description="Pesanan gagal diedit")
     * )
     */
    public function update_api_pesanan($id, Request $request)
    {
        $validator = Validator::make(
            $request->all(),
            [
                'id_produk' => 'required',
                'jumlah' => 'required',
                'status_pesanan' => 'required',
            ],
            [
                'id_produk.required' => 'Masukan produk yang dipesan',
                'jumlah.required' => 'Masukan jumlah barang yang dipesan',
                'status_pesanan.required' => 'Masukan jumlah barang yang dipesan',
            ],
        );

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Mohon isi data pesanan dengan benar',
            ]);
        } else {
            $pesanan = Pesanan::find($id);
            $produk = Produk::find($request->id_produk);
            if ($pesanan['id_produk'] != $request->id_produk) {
                if ($produk->stok < $request->jumlah) {
                    return response()->json(
                        [
                            'success' => false,
                            'message' => 'Stok tidak mencukupi',
                        ],
                        400,
                    );
                } else {

                    $produklama = $pesanan->id_produk;
                    $stoklama = Produk::find($produklama);
                    $stoklama->stok += $pesanan->jumlah;
                    $stoklama->save();

                    
                    $produk->stok -= $request->jumlah;
                    $produk->save();

                    $total = $produk->harga * $request->jumlah;

                    $pesanan = Pesanan::find($id)->update([
                        'id_produk' => $request->input('id_produk'),
                        'jumlah' => $request->input('jumlah'),
                        'total_harga' => $total,
                        'status_pesanan' => $request->input('status_pesanan'),
                    ]);
                }
            } else {
                if ($produk->stok < $request->jumlah) {
                    return response()->json(
                        [
                            'success' => false,
                            'message' => 'Stok tidak mencukupi',
                        ],
                        400,
                    );
                } else {
                    if ($pesanan->jumlah != $request->jumlah) {
                        $produk = Produk::find($request->id_produk);

                        $jumlahLama = $pesanan->jumlah;
                        $jumlahBaru = $request->jumlah;

                        $totalBaru = $produk->harga * $jumlahBaru;

                        $selisih = $jumlahBaru - $jumlahLama;

                        $produk->stok -= $selisih;
                        $produk->save();

                        $total = $produk->harga * $request->jumlah;

                        $pesanan = Pesanan::find($id)->update([
                            'id_produk' => $request->input('id_produk'),
                            'jumlah' => $request->input('jumlah'),
                            'total_harga' => $total,
                            'status_pesanan' => $request->input('status_pesanan'),
                        ]);
                    return response()->json([
                        'success' => true,
                        'message' => 'Pesanan berhasil diperbarui',
                    ]);
                } else {
                    return response()->json(
                        [
                            'success' => false,
                            'message' => 'Stok tidak ada perubahan ',
                        ],
                        200,
                    );
                }
            }
        }
    }
}

    /**
     * @OA\Delete(
     *     path="/api/delete_pesanan/{id}",
     *     tags={"Pesanan"},
     *     summary="Hapus pesanan",
     *     description="Menghapus data pesanan dan otomatis mengembalikan stok produk.",
     *     @OA\Parameter(
     *         name="id",
     *         description="ID pesanan yang akan dihapus",
     *         required=true,
     *         in="path",
     *         @OA\Schema(type="integer", example=5)
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Data pesanan berhasil dihapus"
     *     ),
     *     @OA\Response(
     *         response=401,
     *         description="Data pesanan gagal dihapus"
     *     )
     * )
     */
    public function delete_api_pesanan($id)
    {
        $pesanan = Pesanan::find($id);
        if($pesanan){
            $detail_aksi_json = json_encode($pesanan->toArray());
                
            $produk = Produk::find($pesanan->id_produk);
            $produk->stok += $pesanan->jumlah;
            $produk->save();
            
            $pesanan->delete();

                $log = LogAktivitas::create([
                    'tipe_aksi' => 'DELETE_PESANAN',
                    'detail_aksi' => $detail_aksi_json
                ]);
            return response()->json([
                'success' => true,
                'message' => 'Data pesanan berhasil dihapus'
            ], 200);
        } else {
            return response()->json([
                'success' => false,
                'message' => 'Data pesanan gagal dihapus'
            ], 401);
        }
    }

}
