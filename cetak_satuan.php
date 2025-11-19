// FILE BARU: cetak_satuan.php

<?php
session_start(); 

if($_SESSION['status'] != "login"){ 
    header("location:login.php?pesan=belum_login"); 
    exit; 
} 

include('koneksi.php'); 
$db = new database(); 

// 1. Ambil ID Barang dari URL
if(!isset($_GET['id_barang']) || empty($_GET['id_barang'])){
    echo "ID Barang tidak ditemukan.";
    exit;
}

$id_barang = $_GET['id_barang'];
// Asumsi: Anda memiliki fungsi untuk mengambil data barang berdasarkan ID
$data_barang = $db->tampil_data_by_id($id_barang); 

if(empty($data_barang)){
    echo "Data barang tidak ditemukan.";
    exit;
}

// Data tunggal yang diambil
$row = $data_barang[0]; 

$harga_beli_formatted = "Rp. " . number_format($row['harga_beli'], 0, ',', '.'); 
$harga_jual_formatted = "Rp. " . number_format($row['harga_jual'], 0, ',', '.'); 

// === PERBAIKAN KRUSIAL DI SINI ===
// Tambahkan folder 'gambar/' di depan nama file untuk path yang benar
$image_path_url = 'gambar/' . htmlspecialchars($row['gambar_produk']); 
// =================================

?>
<!DOCTYPE html>
<html>
<head>
    <title>Cetak Barang: <?php echo htmlspecialchars($row['nama_barang']); ?></title>
    <style> 
        body { font-family: Arial, sans-serif; margin: 20px; }
        .container { width: 600px; margin: 0 auto; border: 1px solid #ccc; padding: 20px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th, td { padding: 8px; text-align: left; border: 1px solid #ddd; }
        img { max-width: 150px; height: auto; display: block; margin-top: 10px; }
        
        /* CSS Khusus untuk Pencetakan */
        @media print {
            .btn-back, button { display: none; } /* Sembunyikan tombol Kembali dan Cetak saat print */
            body { margin: 0; }
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Detail Data Barang</h2>
        <table>
            <tr>
                <th style="width: 150px;">Kode Barang</th>
                <td><?php echo htmlspecialchars($row['kd_barang']); ?></td>
            </tr>
            <tr>
                <th>Nama Barang</th>
                <td><?php echo htmlspecialchars($row['nama_barang']); ?></td>
            </tr>
            <tr>
                <th>Stok</th>
                <td><?php echo htmlspecialchars($row['stok']); ?></td>
            </tr>
            <tr>
                <th>Harga Beli</th>
                <td><?php echo $harga_beli_formatted; ?></td>
            </tr>
            <tr>
                <th>Harga Jual</th>
                <td><?php echo $harga_jual_formatted; ?></td>
            </tr>
            <tr>
                <th>Gambar Produk</th>
                <td>
                    <?php 
                    // Kita juga harus cek apakah file-nya benar-benar ada di server
                    if(!empty($row['gambar_produk']) && file_exists($image_path_url)){
                        // Menggunakan path yang sudah diperbaiki
                        echo '<img src="' . $image_path_url . '" alt="Gambar Produk">';
                    } else {
                        echo 'Tidak Ada Gambar';
                    }
                    ?>
                </td>
            </tr>
        </table>
        
        <button onclick="window.print()">Cetak Halaman Ini</button>
        <a href="tampil.php" class="btn-back">Kembali ke Daftar</a>
    </div>
</body>
</html>