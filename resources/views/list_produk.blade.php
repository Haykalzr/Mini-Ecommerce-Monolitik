<!DOCTYPE html>
<html lang="en">
<style>
    table {
        font-family: arial, sans-serif;
        border-collapse: collapse;
        width: 50%;
    }

    td,
    th {
        border: 1px solid #ddd;
        text-align: left;
        padding: 8px;
    }

    tr :nth-child {
        background-color: #ddd;
    }
</style>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>List Produk</title>
</head>

<body>

    <header>
        <div>
            <a href="{{url('http://127.0.0.1:8000/home')}}">
                <h1>back</h1>
            </a>
        </div>
        <div>
            <h1>Data Produk</h1>
        </div>
        <div>
            <a href="{{url('http://127.0.0.1:8000/tambah_produk')}}">
                <h4>Tambah Produk</h4>
            </a>
        </div>
    </header>

    <main>
        <table>
            <tr>
                <th>Nama produk</th>
                <th>Deskripsi</th>
                <th>Harga</th>
                <th>Stok Produk</th>
                <th>Action</th>
            </tr>
            @foreach ($produk as $prod)
                <tr>
                    <th>{{ $prod['nama_produk'] }}</th>
                    <th>{{ $prod['deskripsi'] }}</th>
                    <th>{{ $prod['harga'] }}</th>
                    <th>{{ $prod['stok'] }}</th>
                    <th>
                        <a href="{{ url('http://127.0.0.1:8000/edit_produk/' . $prod['id']) }}">
                        <p>Edit Produk</p>
                        </a>

                        <a href="{{ url('http://127.0.0.1:8000/delete_produk/' . $prod['id']) }}">
                        <p>Hapus Produk</p>
                        </a>
                    </th>
                </tr>
            @endforeach

        </table>
    </main>

    {{-- <footer>
        <p>Tampilan Sederhana</p>
    </footer> --}}
</body>

</html>
