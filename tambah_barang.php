<!DOCTYPE html>
<html>
<head>
    <title>Tambah Data Barang</title>
    </head>
<body>
    <h1>Tambah Data Barang</h1>
    
    <form method="POST" action="proses_barang.php?action=add" enctype="multipart/form-data">
        
        <label>Kode Barang</label>
        <input type="text" name="kd_barang" required/>
        <br><br>

        <label>Nama Barang</label>
        <input type="text" name="nama_barang" required/>
        <br><br>

        <label>Stok</label>
        <input type="number" name="stok" min="0" required/> 
        <br><br>
        
        <label>Harga Beli</label>
        <input type="number" name="harga_beli" min="0" required/>
        <br><br>

        <label>Harga Jual</label>
        <input type="number" name="harga_jual" min="0" required/>
        <br><br>

        <label>Gambar Produk</label>
        <input type="file" name="gambar_produk" accept="image/*"/>
        <br><br>

        <input type="submit" name="submit" value="Simpan"/>
        <a href="tampil.php">Kembali</a>
    </form>
</body>
</html>