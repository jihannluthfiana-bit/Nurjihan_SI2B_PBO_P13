<?php
session_start(); 

if($_SESSION['status'] != "login"){ 
    header("location:login.php?pesan=belum_login"); 
    exit; 
} 

include('koneksi.php'); 
$db = new database(); 

// Fungsi Pencarian (Sudah benar)
if(isset($_GET['Cari']) && !empty($_GET['Cari'])){
    $data_barang = $db->cari_data($_GET['Cari']); 
} else {
    $data_barang = $db->tampil_data(); 
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Kelola Data Barang Pinky Cute</title>
    
    <style> 
        body { 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
            margin: 0; 
            padding: 20px;
            background-color: #FFF5F7; /* Hampir Putih, Soft Pink Background */
        }
        h3 { 
            color: #E75480; /* Pink Sedang untuk Judul */
            text-align: center;
            font-size: 2em;
            margin-bottom: 25px;
        }
        
        /* Kontainer Utama Tabel */
        .data-container {
            background: #FFFFFF;
            padding: 25px;
            border-radius: 15px; 
            box-shadow: 0 10px 30px rgba(231, 84, 128, 0.1); /* Bayangan soft pink */
        }
        
        table { 
            border-collapse: separate; 
            border-spacing: 0;
            width: 100%; 
            margin-top: 20px; 
            overflow: hidden;
        }
        
        th, td { 
            padding: 12px 10px; 
            text-align: left; 
            vertical-align: middle; 
            border-bottom: 1px solid #FFE4E1; /* Light Pink Border */
        }
        
        /* Header Tabel (Gaya Pink Muda Dominan) */
        th { 
            background-color: #F8BBD0; /* Pink Pastel/Light Pink Header */
            color: #5B5B5B;
            font-weight: 600;
            text-transform: uppercase;
        }
        tr:last-child td {
            border-bottom: none;
        }
        
        /* Warna Row Ganjil Genap */
        tr:nth-child(even) { background-color: #FFF0F5; } /* Lavender Blush */
        tr:hover { background-color: #FCE4EC; cursor: default; } /* Lebih Pink Saat Hover */
        
        /* Tombol Aksi */
        .btn { 
            padding: 8px 12px; 
            text-decoration: none; 
            border-radius: 8px; 
            color: white; 
            margin: 3px; 
            display: inline-block; 
            font-weight: 600;
            transition: transform 0.2s;
        }
        .btn:hover {
            transform: translateY(-2px); 
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        
        /* Palet Warna Pink/Peach untuk Tombol */
        .btn-tambah { background-color: #FFC0CB; color: #5B5B5B; } /* Pink Terang */
        .btn-print { background-color: #F4A460; } /* Sandy Brown (Peach) */
        .btn-edit { background-color: #FFDAB9; color: #5B5B5B;} /* Peach Puff (Sangat Muda) */
        .btn-hapus { background-color: #E75480; } /* Pink Sedang/Tua */
        .btn-cetak-satuan { background-color: #FFB6C1; color: #5B5B5B; } /* Light Pink */
        
        .search-form { margin-bottom: 15px; display: flex; gap: 10px; }
        .search-form input[type="text"] {
            padding: 10px;
            border: 1px solid #FFC0CB; /* Border Pink */
            border-radius: 8px;
            flex-grow: 1;
        }
        .search-form input[type="submit"] {
            background-color: #FFB6C1; /* Light Pink Submit */
            color: white;
            border: none;
            padding: 10px 15px;
            border-radius: 8px;
            cursor: pointer;
        }
        
        /* Gaya Khusus Gambar */
        img { 
            display: block; 
            max-width: 80px; 
            max-height: 80px; 
            object-fit: contain; 
            border-radius: 6px; 
            border: 2px solid #FFC0CB; /* Border Gambar Pink */
        }
        .image-cell { width: 100px; text-align: center; }
        .action-cell { width: 220px; text-align: center; white-space: nowrap; }
    </style>
</head>
<body>

<a href="index.php"> &lt;&lt; Kembali ke Menu Utama</a>
<h3 style="margin-top: 30px;">
    🎀 Data Barang Elektronik Jian 🎀
</h3>

<div class="data-container">
    
    <form method="get" action="tampil.php" class="search-form">
        <input type="text" name="Cari" placeholder="🔍 Cari Nama Barang atau Kode..." 
               value="<?php echo isset($_GET['Cari']) ? htmlspecialchars($_GET['Cari']) : ''; ?>">
        <input type="submit" value="Cari" style="color: #5B5B5B; background-color: #FFDAB9;"/>
        <?php if(isset($_GET['Cari']) && !empty($_GET['Cari'])): ?>
            <a href="tampil.php" class="btn btn-print" style="background-color: #F4A460;">Reset</a>
        <?php endif; ?>
    </form>

    <div style="margin-bottom: 20px;">
        <a href="tambah_barang.php" class="btn btn-tambah">➕ Tambah Data</a>
        <a href="cetak_barang.php" target="_blank" class="btn btn-print">🖨️ Print Semua Data</a>
    </div>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Kode Barang</th>
                <th>Nama Barang</th>
                <th>Stok 📦</th>
                <th>Harga Beli</th>
                <th>Harga Jual</th>
                <th class="image-cell">Foto 📸</th>
                <th class="action-cell">Aksi Cepat</th>
            </tr>
        </thead>
        <tbody>

            <?php 
            $no = 1; 
            if(!empty($data_barang) && is_array($data_barang)) { 
                foreach($data_barang as $row){

                    $harga_beli_formatted = "Rp. " . number_format($row['harga_beli'], 0, ',', '.'); 
                    $harga_jual_formatted = "Rp. " . number_format($row['harga_jual'], 0, ',', '.'); 

                    // Path Gambar KRUSIAL (TIDAK BERUBAH DARI VERSI ANDA YANG BENAR)
                    $image_path_url = 'gambar/' . htmlspecialchars($row['gambar_produk']); 
            ?>
            <tr>
                <td><?php echo $no++; ?></td>
                <td><?php echo htmlspecialchars($row['kd_barang']); ?></td>
                <td><?php echo htmlspecialchars($row['nama_barang']); ?></td>
                <td><?php echo htmlspecialchars($row['stok']); ?></td>
                <td><?php echo $harga_beli_formatted; ?></td>
                <td><?php echo $harga_jual_formatted; ?></td>

                <td class="image-cell">
                    <?php 
                    // Cek apakah nama file ada di database DAN file ada di folder server
                    if(!empty($row['gambar_produk']) && file_exists($image_path_url)){
                        // Menggunakan path yang benar untuk ditampilkan di browser
                        echo '<img src="' . $image_path_url . '" alt="Gambar Produk">';
                    } else {
                        // Menampilkan emoji jika gambar tidak ada
                        echo '❌';
                    }
                    ?>
                </td>
                <td class="action-cell">
                    <a href="edit_barang.php?id_barang=<?php echo htmlspecialchars($row['id_barang']); ?>" class="btn btn-edit">📝 Edit</a>
                    
                    <a href="cetak_satuan.php?id_barang=<?php echo htmlspecialchars($row['id_barang']); ?>" 
                        target="_blank" 
                        class="btn btn-cetak-satuan">🔖 Cetak</a>
                        
                    <a href="proses_barang.php?action=delete&id_barang=<?php echo htmlspecialchars($row['id_barang']); ?>" 
                        class="btn btn-hapus" 
                        onclick="return confirm('Yakin ingin menghapus data ini?')">🗑️ Hapus</a>
                </td>
                </tr>
            <?php 
                }
            } else { 
                echo "<tr><td colspan='8' style='text-align:center; padding: 20px; color: #E75480;'>😔 Tidak ada data ditemukan.</td></tr>";
            }
            ?>

        </tbody>
    </table>
</div>

</body>
</html>