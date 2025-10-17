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
    <title>List Pesanan</title>
</head>

<body>

    <header>
        <div>
            <a href="{{url('http://127.0.0.1:8000/home')}}">
                <h1>back</h1>
            </a>
        </div>
        <div>
            <h1>List Pesanan</h1>
        </div>
        <div>
            <a href="{{url('http://127.0.0.1:8000/tambah_pesanan')}}">
                <h4>Tambah pesanan</h4>
            </a>
        </div>
    </header>

    <main>
        <table>
            <tr>
                <th>Nama Pelanggan</th>
                <th>Nama Produk</th>
                <th>Jumlah</th>
                <th>Total Harga</th>
                <th>action</th>
            </tr>
            @foreach ($pesanan as $psn)
                <tr>
                    <th>{{ $psn['nama_pelanggan'] }}</th>
                    <th>{{ $psn['nama_produk'] }}</th>
                    <th>{{ $psn['jumlah'] }}</th>
                    <th>{{ $psn['total_harga'] }}</th>
                    <th>
                        <a href="{{ url('http://127.0.0.1:8000/edit_pesanan/' . $psn['id']) }}">
                        <p>Edit pesanan</p>
                        </a>

                        <a href="{{ url('http://127.0.0.1:8000/delete_pesanan/' . $psn['id']) }}">
                        <p>Hapus pesanan</p>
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
