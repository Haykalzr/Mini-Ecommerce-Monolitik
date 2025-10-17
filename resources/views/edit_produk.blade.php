<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Edit Produk</title>
</head>

<body>

    <header>
        <div>
            <a href="{{ url('http://127.0.0.1:8000/list_produk') }}">
                <h1>back</h1>
            </a>
        </div>
        <div>
            <h1>Edit Produk</h1>
        </div>
    </header>

    <main>
        <form method="POST" action="{{('http://127.0.0.1:8000/update_produk/' . $produk['id'])}}">
            @csrf
            @method('PUT')
            <div>
                <h3>Nama Produk</h3>
            </div>
            <div>
                <input class="kotak" type="text" name="nama_produk" value="{{$produk['nama_produk']}}"/>
            </div>
            <div>
                <h3>Deskripsi Produk</h3>
            </div>
            <div>
                <input class="kotak" type="text" name="deskripsi" value="{{$produk['deskripsi']}}"/>
            </div>
            <div>
                <h3>Harga Produk</h3>
            </div>
            <div>
                <input class="kotak" type="text" name="harga" value="{{$produk['harga']}}"/>
            </div>
            <div>
                <h3>Stock Produk</h3>
            </div>
            <div>
                <input class="kotak" type="text" name="stok" value="{{$produk['stok']}}"/>
            </div>
            <div>
                <button type="submit">Simpan</button>
            </div>
        </form>
    </main>

    {{-- <footer>
        <p>Tampilan Sederhana</p>
    </footer> --}}
</body>

</html>
