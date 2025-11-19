<?php

include('koneksi.php');

$koneksi = new database();

$action = $_GET['action'];

if($action == "add"){
    // Memanggil fungsi tambah_data, yang sudah memiliki logika alert dan redirect di dalamnya (di file koneksi.php)
    $koneksi->tambah_data(
        $_POST['kd_barang'], 
        $_POST['nama_barang'], 
        $_POST['stok'], 
        $_POST['harga_beli'], 
        $_POST['harga_jual'], 
        $_FILES['gambar_produk']['name']
    );
    // 🛑 PERBAIKAN: Baris header('location:tampil.php'); DIBUANG di sini. 
    // Redirect akan ditangani oleh function tambah_data di koneksi.php setelah alert berhasil.
}
else if($action == "edit"){
    // Asumsi: id_barang ada di POST (dari hidden field form edit)
    $koneksi->edit_data(
        $_POST['id_barang'], 
        $_POST['nama_barang'], 
        $_POST['stok'], 
        $_POST['harga_beli'], 
        $_POST['harga_jual'], 
        $_FILES['gambar_produk']['name']
    );
    // Redirect juga ditangani oleh edit_data di koneksi.php
}
else if($action == "delete"){
    $id_barang = $_GET['id_barang'];
    $koneksi->delete_data($id_barang);
    header('location:tampil.php');
    exit; // Tambahkan exit untuk praktik yang lebih baik
}
else if($action == "print_satuan"){
    // Fungsi ini tidak ada di koneksi.php. Perlu didefinisikan atau logika cetak langsung di sini.
    $nama_barang = $_POST['nama_barang'];
    // $koneksi->satuan_print($nama_barang); // Baris ini mungkin menghasilkan error jika fungsi tidak ada
    header('location:cetak2.php?nama_barang=' . urlencode($nama_barang));
    exit;
}
else if($action == "login"){
    // Fungsi ini tidak ada di koneksi.php.
    $koneksi->login($_POST['username'], $_POST['password']); 
}
else if($action == "logout"){
    // Fungsi ini tidak ada di koneksi.php.
    $koneksi->logout(); 
}
?>