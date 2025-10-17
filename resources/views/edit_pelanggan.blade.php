<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Edit Pelanggan</title>
</head>

<body>
    <header>
        <div>
            <a href="{{ url('http://127.0.0.1:8000/list_pelanggan') }}">
                <h1>back</h1>
            </a>
        </div>
        <div>
            <h1>Edit Pelanggan</h1>
        </div>
    </header>

    <main>
        <form method="POST" action="{{('http://127.0.0.1:8000/update_pelanggan/' . $pelanggan['id'])}}">
            @csrf
            @method('PUT')
            <div>
                <h3>Nama Pelanggan</h3>
            </div>
            <div>
                <input class="kotak" type="text" name="nama_pelanggan" value="{{$pelanggan['nama_pelanggan']}}"/>
            </div>
            <div>
                <h3>Email Pelanggan</h3>
            </div>
            <div>
                <input class="kotak" type="text" name="email" value="{{$pelanggan['email']}}"/>
            </div>
            <div>
                <h3>Alamat Pelanggan</h3>
            </div>
            <div>
                <input class="kotak" type="text" name="alamat" value="{{$pelanggan['alamat']}}"/>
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
