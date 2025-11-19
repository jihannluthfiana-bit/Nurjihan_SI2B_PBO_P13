<?php
include('koneksi.php');
$db = new database();

$id_barang = $_GET['id_barang'];

// PERBAIKAN 1: tampil_edit_data di koneksi.php mengembalikan array asosiatif tunggal (BUKAN array hasil loop).
// Maka, kita tidak perlu menggunakan foreach. Cukup ambil hasilnya langsung.
$d = $db->tampil_edit_data($id_barang); 
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Data Barang</title>
    <style> 
        /* Tambahkan style dasar agar tampilan gambar saat ini lebih rapi */
        img { display: block; max-width: 100px; max-height: 100px; object-fit: cover; margin-bottom: 10px; }
        label { display: block; margin-top: 10px; font-weight: bold; }
        input[type="text"], input[type="number"], input[type="file"] { width: 300px; padding: 5px; margin-top: 5px; border: 1px solid #ccc; border-radius: 4px;}
        input[type="submit"] { margin-top: 20px; padding: 10px 15px; background-color: #28a745; color: white; border: none; border-radius: 4px; cursor: pointer; }
    </style>
</head>
<body>
    <h1>Edit Data Barang</h1>
    
    <form method="POST" action="proses_barang.php?action=edit" enctype="multipart/form-data">
        
        <input type="hidden" name="id_barang" value="<?php echo htmlspecialchars($d['id_barang']); ?>">
        
        <label>Kode Barang</label>
        <input type="text" name="kd_barang" value="<?php echo htmlspecialchars($d['kd_barang']); ?>" readonly/>
        
        <label>Nama Barang</label>
        <input type="text" name="nama_barang" value="<?php echo htmlspecialchars($d['nama_barang']); ?>" required/>
        
        <label>Stok</label>
        <input type="number" name="stok" value="<?php echo htmlspecialchars($d['stok']); ?>" min="0" required/>
        
        <label>Harga Beli</label>
        <input type="number" name="harga_beli" value="<?php echo htmlspecialchars($d['harga_beli']); ?>" min="0" required/>
        
        <label>Harga Jual</label>
        <input type="number" name="harga_jual" value="<?php echo htmlspecialchars($d['harga_jual']); ?>" min="0" required/>
        
        <label>Gambar Produk Saat Ini</label>
        <?php if (!empty($d['gambar_produk'])) : ?>
            <img src="gambar/<?php echo htmlspecialchars($d['gambar_produk']); ?>" alt="Gambar Produk Saat Ini"/>
        <?php else : ?>
            <p>Tidak Ada Gambar</p>
        <?php endif; ?>

        
        <label>Ganti Gambar Produk (kosongkan jika tidak ingin mengganti)</label>
        <input type="file" name="gambar_produk" accept="image/*"/>
        
        <input type="submit" name="submit" value="Simpan Perubahan"/>
        <a href="tampil.php">Kembali</a>
    </form>
</body>
</html>