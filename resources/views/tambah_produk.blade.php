<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Tambah Produk</title>
</head>

<body>

    <header>
        <div>
            <a href="{{ url('http://127.0.0.1:8000/list_produk')}}">
                <h1>back</h1>
            </a>
        </div>
        <div>
            <h1>Tambah Produk Baru</h1>
        </div>
    </header>

    <main>
        <form method="POST" action="{{url('http://127.0.0.1:8000/store_produk/')}}">
            @csrf
            <div>
                <h3>Nama Produk</h3>
            </div>
            <div>
                <input type="text" name="nama_produk"/>
            </div>
            <div>
                <h3>Deskripsi Produk</h3>
            </div>
            <div>
                <input type="text" name="deskripsi"/>
            </div>
            <div>
                <h3>Harga Produk</h3>
            </div>
            <div>
                <input type="text" name="harga"/>
            </div>
            <div>
                <h3>Stock Produk</h3>
            </div>
            <div>
                <input type="text" name="stok"/>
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
