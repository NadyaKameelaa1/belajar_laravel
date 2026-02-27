<!DOCTYPE html>
<html>
<head>
    <title>Edit Produk</title>
</head>
<body>

<h2>Edit Produk</h2>

<form action="/produk/{{ $data->id }}" method="POST">
    @csrf
    @method('PUT')

    <label>Nama Produk:</label><br>
    <input type="text" name="nama_produk" value="{{ $data->nama_produk }}"><br><br>

    <label>Harga:</label><br>
    <input type="number" name="harga" value="{{ $data->harga }}"><br><br>

    <label>Deskripsi:</label><br>
    <textarea name="deskripsi">{{ $data->deskripsi }}</textarea><br><br>

    <button type="submit">Update</button>
</form>

</body>
</html>

