<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Home</title>
</head>

<body>

    <head>
        <h1>Tampilan sederhana untuk berinteraksi dengan endpoint API</h1>
    </head>

    <main>
        <div>
            <div>
                <a href="{{ route('list_pelanggan') }}">
                    <h4>Data Pelanggan</h4>
                </a>
            </div>
            <div>
                <a href="{{ route('list_produk') }}">
                    <h4>Data Produk</h4>
                </a>
            </div>
            <div>
                <a href="{{route('list_pesanan')}}">
                    <h4>Data Pesanan</h4>
                </a>
            </div>
        </div>
    </main>

    {{-- <footer>
        <p>Tampilan Sederhana</p>
    </footer> --}}
</body>

</html>
