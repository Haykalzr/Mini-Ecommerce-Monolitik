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
    <title>List Pelanggan</title>
</head>

<body>

    <header>
        <div>
            <a href="{{url('http://127.0.0.1:8000/home')}}">
                <h1>back</h1>
            </a>
        </div>
        <div>
            <h1>Detail Data pelanggan</h1>
        </div>
        <div>
            <a href="{{url('http://127.0.0.1:8000/tambah_pelanggan')}}">
                <h4>Tambah Pelanggan</h4>
            </a>
        </div>
    </header>

    <main>
        <table>
            <tr>
                <th>Nama pelanggan</th>
                <th>Email</th>
                <th>Alamat</th>
                <th>Action</th>
            </tr>
            @foreach ($pelanggan as $pelanggan)
                <tr>
                    <th>{{ $pelanggan['nama_pelanggan'] }}</th>
                    <th>{{ $pelanggan['email'] }}</th>
                    <th>{{ $pelanggan['alamat'] }}</th>
                    <th>
                        <a href="{{ url('http://127.0.0.1:8000/show_pesanan_pelanggan/' . $pelanggan['id']) }}">
                        <p>Pesanan yang dibuat</p>
                        </a>

                        <a href="{{ url('http://127.0.0.1:8000/edit_pelanggan/' . $pelanggan['id']) }}">
                        <p>Edit Pelanggan</p>
                        </a>

                        <a href="{{ url('http://127.0.0.1:8000/delete_pelanggan/' . $pelanggan['id']) }}">
                        <p>Hapus Pelanggan</p>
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
