<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Tambah Pesanan</title>
</head>

<body>

    <header>
        <div>
            <a href="{{ url('http://127.0.0.1:8000/list_pesanan')}}">
                <h1>back</h1>
            </a>
        </div>
        <div>
            <h1>Tambah Pesanan Baru</h1>
        </div>
    </header>

    <main>
        <form method="POST" action="{{url('http://127.0.0.1:8000/store_pesanan/')}}">
            @csrf
            <div>
                <h3>Nama Pelanggan</h3>
            </div>
            <div>
                <select name="id_pelanggan">
                    @foreach ($pelanggan as $pelanggan)
                    <option value="{{$pelanggan['id']}}">{{$pelanggan['nama_pelanggan']}}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <h3>Nama Produk</h3>
            </div>
            <div>
                <select name="id_produk">
                    @foreach ($produk as $produk)
                    <option value="{{$produk['id']}}">{{$produk['nama_produk']}}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <h3>Jumlah Produk</h3>
            </div>
            <div>
                <input type="text" name="jumlah" />
            </div>
            <div>
                <h3>Status Pesanan</h3>
            </div>
            <div>
                <select name="status_pesanan">
                    <option value="PENDING">PENDING</option>
                    <option value="PROCESSING">PROCESSING</option>
                    <option value="SHIPPED">SHIPPED</option>
                    <option value="DELIVERED">DELIVERED</option>
                    <option value="CANCELED">CANCELED</option>
                </select>
            </div>
            <div>
                <button type="submit">Tambah</button>
            </div>
        </form>
    </main>

    {{-- <footer>
        <p>Tampilan Sederhana</p>
    </footer> --}}
</body>

</html>
