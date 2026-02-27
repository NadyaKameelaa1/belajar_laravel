<!DOCTYPE html>
<html>
<head>
    <title>Tambah Produk</title>
</head>
<body>

<h2>Tambah Produk</h2>

<form action="/produk" method="POST">
    @csrf
    <label>Nama Produk:</label><br>
    <input type="text" name="nama_produk" placeholder="Nama Produk..."><br><br>
    <label>Harga:</label><br>
    <input type="number" name="harga" placeholder="Harga..."><br><br>
    <label>Deskripsi:</label><br>
    <textarea name="deskripsi" placeholder="Deskripsi..."></textarea><br><br>
    <button type="submit">Simpan</button>
</form>

</body>
</html>


