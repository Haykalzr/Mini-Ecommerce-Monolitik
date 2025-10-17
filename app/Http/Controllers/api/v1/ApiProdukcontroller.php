<?php

namespace App\Http\Controllers\api\v1;

use App\Http\Controllers\Controller;
use App\Models\Produk;
use App\Models\LogAktivitas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ApiProdukController extends Controller
{
    /**
     * @OA\Post(
     *     path="/api/store_produk",
     *     summary="Tambah produk baru",
     *     tags={"Produk"},
     *     description="Menambahkan produk baru ke database.",
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"nama_produk", "deskripsi", "harga", "stok"},
     *             @OA\Property(property="nama_produk", type="string", example="Laptop ASUS ROG"),
     *             @OA\Property(property="deskripsi", type="string", example="Laptop gaming kelas atas"),
     *             @OA\Property(property="harga", type="number", example=25000000),
     *             @OA\Property(property="stok", type="integer", example=10)
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Produk berhasil ditambahkan",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string", example="Detail produk berhasil ditambahkan")
     *         )
     *      ),
     *     @OA\Response(
     *         response=401,
     *         description="Produk gagal ditambahkan",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=false),
     *             @OA\Property(property="message", type="string", example="Detail produk gagal ditambahkan")
     *         )
     *      )
     * )
     */
    public function store_api_produk(Request $request)
    {
        $validator = Validator::make($request->all(),[
            'nama_produk' => 'required',
            'deskripsi' => 'required',
            'harga' => 'required',
            'stok' => 'required'
        ],
            [
                'nama_produk.required' => 'Masukan nama produk',
                'deskripsi.required' => 'Masukan deskripsi untuk produk ini',
                'harga.required' => 'Masukan harga untuk produk ini',
                'stok.required' => 'Masukan stok untuk produk ini'
            ]
        );

        if($validator->fails()){
            return response()->json([
                'success' => false,
                'message' => 'Isi detail produk terlebih dahulu',
                'data'    => $validator->errors()
            ], 401);
        } else {
            $produk = Produk::create([
                'nama_produk' => $request->input('nama_produk'),
                'deskripsi' => $request->input('deskripsi'),
                'harga' => $request->input('harga'),
                'stok' => $request->input('stok')
            ]);

            if ($produk) {
                $detail_aksi = $request->all();
                $detail_aksi_json = json_encode($detail_aksi);
                $log = LogAktivitas::create([
                    'tipe_aksi' => 'CREATE_PRODUCT',
                    'detail_aksi' => $detail_aksi_json
                ]);
                return response()->json([
                    'success' => true,
                    'message' => 'Detail produk berhasil ditambahkan'
                ], 200);
            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'Detail produk gagal ditambahkan'
                ], 401);
            }
        }
    }

    /**
     * @OA\Get(
     *     path="/api/produk",
     *     summary="Ambil semua produk",
     *     tags={"Produk"},
     *     description="Menampilkan seluruh data produk dari database.",
     *     @OA\Response(
     *         response=200,
     *         description="Data produk berhasil ditampilkan"
     *     )
     * )
     */
    public function select_api_produk()
    {
        $produk = Produk::oldest()->get();
        return response()->json([
            'success' => true,
            'message' => 'Data seluruh produk berhasil ditampilkan',
            'data'    => $produk
        ], 200);
    }

       /**
     * @OA\Get(
     *     path="/api/show_produk/{id}",
     *     summary="Tampilkan detail suatu produk",
     *     tags={"Produk"},
     *     description="Menampilkan satu produk berdasarkan ID.",
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="ID Produk",
     *         required=true,
     *         @OA\Schema(type="integer", example=1)
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Produk ditemukan"
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Produk tidak ditemukan"
     *     )
     * )
     */
    public function show_api_produk($id)
    {
        $produk = Produk::whereId($id)->get();

        if($produk){
            return response()->json([
            'success' => true,
            'message' => 'Berikut ini data produk terkait',
            'data'    => $produk
            ], 200);
        } else {
            return response()->json([
                'success' => false,
                'message' => 'Produk tidak ditemukan',
                'data'    => ''
            ], 404);
        }
    }

    /**
     * @OA\Get(
     *     path="/api/low_stock/{stok}",
     *     summary="Cek produk berdasarkan stok",
     *     tags={"Produk"},
     *     description="Menampilkan produk dengan stok tertentu.",
     *     @OA\Parameter(
     *         name="stok",
     *         in="path",
     *         required=true,
     *         description="Nilai stok yang ingin dicari",
     *         @OA\Schema(type="integer", example=5)
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Produk ditemukan"
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Produk tidak ditemukan"
     *     )
     * )
     */
    public function api_low_stock($stok, Request $request)
    {
    $stok = Produk::where('stok', $request->stok)->get();

        if($stok){
            return response()->json([
            'success' => true,
            'message' => 'Berikut ini data produk terkait',
            'data'    => $stok
            ], 200);
        } else {
            return response()->json([
                'success' => false,
                'message' => 'Produk tidak ditemukan',
                'data'    => ''
            ], 404);
        }
    }

    /**
     * @OA\Put(
     *     path="/api/update_produk/{id}",
     *     summary="Perbarui data produk",
     *     tags={"Produk"},
     *     description="Memperbarui data produk berdasarkan ID.",
     *     @OA\Parameter(   
     *         name="id",
     *         in="path",
     *         required=true,
     *         description="ID Produk",
     *         @OA\Schema(type="integer", example=1)
     *     ),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"nama_produk", "deskripsi", "harga", "stok"},
     *             @OA\Property(property="nama_produk", type="string", example="Monitor LG UltraWide"),
     *             @OA\Property(property="deskripsi", type="string", example="Monitor lebar untuk desain grafis"),
     *             @OA\Property(property="harga", type="number", example=3500000),
     *             @OA\Property(property="stok", type="integer", example=12)
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Produk berhasil diperbarui"
     *     ),
     *     @OA\Response(
     *         response=401,
     *         description="Validasi gagal"
     *     )
     * )
     */
    public function update_api_produk($id, Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama_produk' => 'required',
            'deskripsi' => 'required',
            'harga' => 'required',
            'stok' => 'required'
        ],
            [
                'nama_produk.required' => 'Masukan nama produk',
                'deskripsi.required' => 'Masukan deksripsi produk',
                'harga.required' => 'Masukan harga produk',
                'stok.required' => 'Masukan stok produk'
            ]
        );

        if($validator->fails()){
            return response()->json([
                'success' => false,
                'message' => 'Mohon isi form dengan benar'
            ], 401);
        } else {
            $produk = Produk::whereId($id)->update([
                'nama_produk' => $request->input('nama_produk'),
                'deskripsi' => $request->input('deskripsi'),
                'harga' => $request->input('harga'),
                'stok' => $request->input('stok')
            ]);
        }
            if ($produk){
                $detail_aksi = $request->all();
                $detail_aksi_json = json_encode($detail_aksi);
                $log = LogAktivitas::create([
                    'tipe_aksi' => 'UPDATE_PRODUCT',
                    'detail_aksi' => $detail_aksi_json
                ]);
                return response()->json([
                    'success' => true,
                    'message' => 'Detail produk berhasil diedit'
                ], 200);
            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'Detail produk gagal diedit'
                ], 401);
            }
    }
     /**
     * @OA\Delete(
     *     path="/api/delete_produk/{id}",
     *     summary="Hapus produk",
     *     tags={"Produk"},
     *     description="Menghapus produk berdasarkan ID.",
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="ID Produk",
     *         required=true,
     *         @OA\Schema(type="integer", example=1)
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Produk berhasil dihapus"
     *     ),
     *     @OA\Response(
     *         response=401,
     *         description="Produk gagal dihapus"
     *     )
     * )
     */
    public function delete_api_produk($id)
    {
        $produk = Produk::find($id);

        if($produk){
                $detail_aksi_json = json_encode($produk->toArray());
                $produk->delete();
                $log = LogAktivitas::create([
                    'tipe_aksi' => 'DELETE_PRODUCT',
                    'detail_aksi' => $detail_aksi_json
                ]);
            return response()->json([
                'success' => true,
                'message' => 'Data produk berhasil dihapus'
            ], 200);
        } else {
            return response()->json([
                'success' => false,
                'message' => 'Data produk gagal dihapus'
            ],401);
        }
    }
}
