<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Edit Pesanan</title>
</head>

<body>

    <header>
        <div>
            <a href="{{ url('http://127.0.0.1:8000/list_pesanan') }}">
                <h1>back</h1>
            </a>
        </div>
        <div>
            <h1>Edit Pesanan</h1>
        </div>
    </header>

    <main>
        <form method="POST" action="{{ ('http://127.0.0.1:8000/update_pesanan/' . $pesanan['id']) }}">
            @csrf
            <div>
                <h3>Nama Produk</h3>
            </div>
            <div>
                <select name="id_produk">
                    @foreach ($produk as $pr)
                        <option value="{{ $pr['id'] }}" 
                            {{ isset($pesanan) && $pesanan['id_produk'] == $pr['id'] ? 'selected' : '' }}>
                            {{ $pr['nama_produk'] }}
                </option>
                    @endforeach
                </select>
            </div>
            <div>
                <h3>Jumlah Produk</h3>
            </div>
            <div>
                <input type="text" name="jumlah" value="{{ $pesanan['jumlah'] ?? '' }}" />
            </div>
            <div>
                <h3>Status Pesanan</h3>
            </div>
            <div>
                <select name="status_pesanan" value="{{ $pesanan['status_pesanan'] ?? ''}}">
                    <option value="PENDING">PENDING</option>
                    <option value="PROCESSING">PROCESSING</option>
                    <option value="SHIPPED">SHIPPED</option>
                    <option value="DELIVERED">DELIVERED</option>
                    <option value="CANCELED">CANCELED</option>
                </select>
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
