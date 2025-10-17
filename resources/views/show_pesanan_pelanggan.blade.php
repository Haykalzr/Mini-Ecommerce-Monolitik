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
    <title>Pesanan Pelanggan</title>
</head>

<body>

    <header>
        <div>
            <a href="{{ url('http://127.0.0.1:8000/list_pelanggan') }}">
                <h1>back</h1>
            </a>
        </div>
        <div>
            <h1>List pesanan yang telah dibuat oleh pelanggan</h1>
        </div>
    </header>

    <main>
        <table>
            <tr>
                <th>Nama Produk</th>
                <th>Jumlah</th>
                <th>Total Harga</th>
            </tr>
            @foreach ($pesanan_pelanggan as $psn)
                <tr>
                    <th>{{ $psn['nama_produk'] }}</th>
                    <th>{{ $psn['jumlah'] }}</th>
                    <th>{{ $psn['total_harga'] }}</th>
                </tr>
            @endforeach

        </table>
    </main>

    {{-- <footer>
        <p>Tampilan Sederhana</p>
    </footer> --}}
</body>

</html>
