<?php
class database{

    var $host = "localhost";
    var $username = "root";
    var $password = ""; 
    var $database = "belajar_oop3";
    var $koneksi;

    function __construct(){
        $this->koneksi = mysqli_connect($this->host, $this->username, $this->password, $this->database);
        if(mysqli_connect_error()){
            die("Koneksi database gagal : " . mysqli_connect_error());
        }
    }
    // ... (tampil_data, cari_data, tampil_data_by_id tidak berubah)

    function tampil_data(){
        $data = mysqli_query($this->koneksi, "SELECT * FROM tb_barang ORDER BY id_barang DESC");
        $hasil = [];
        while($row = mysqli_fetch_assoc($data)){
            $hasil[] = $row;
        }
        return $hasil;
    }
    
    function cari_data($keyword){
        $keyword = $this->koneksi->real_escape_string($keyword);
        $query = "SELECT * FROM tb_barang WHERE kd_barang LIKE '%$keyword%' OR nama_barang LIKE '%$keyword%'";
        $data = mysqli_query($this->koneksi, $query);
        $hasil = [];
        while($row = mysqli_fetch_assoc($data)){ 
            $hasil[] = $row;
        }
        return $hasil;
    }
    
    function tampil_data_by_id($id_barang){
        $id_barang = $this->koneksi->real_escape_string($id_barang);
        $data = mysqli_query($this->koneksi, "SELECT * FROM tb_barang WHERE id_barang='$id_barang'");
        $hasil = [];
        while($row = mysqli_fetch_assoc($data)){
            $hasil[] = $row;
        }
        return $hasil;
    }


    function tambah_data($kd_barang, $nama_barang, $stok, $harga_beli, $harga_jual, $gambar_produk){
        // === PERBAIKAN KRITIS UNTUK AKSES $_FILES ===
        global $_FILES; 
        
        $kd_barang = $this->koneksi->real_escape_string($kd_barang);
        $nama_barang = $this->koneksi->real_escape_string($nama_barang);

        if($gambar_produk != "") {
            $ekstensi_diperbolehkan = array('png', 'jpg', 'jpeg');
            $x = explode('.', $gambar_produk); 
            $ekstensi = strtolower(end($x));
            
            // Variabel ini sekarang akan berfungsi karena $_FILES sudah di-scope global
            $file_tmp = $_FILES['gambar_produk']['tmp_name']; 
            
            $angka_acak = rand(1, 999);
            $nama_gambar_baru = $angka_acak . '-' . $gambar_produk;
            $target_dir = 'gambar/'; 

            if(in_array($ekstensi, $ekstensi_diperbolehkan)) {
                if(move_uploaded_file($file_tmp, $target_dir . $nama_gambar_baru)){
                    $query = "INSERT INTO tb_barang (kd_barang, nama_barang, stok, harga_beli, harga_jual, gambar_produk) 
                              VALUES ('$kd_barang', '$nama_barang', '$stok', '$harga_beli', '$harga_jual', '$nama_gambar_baru')";
                } else {
                    echo "<script>alert('Gagal mengupload file! (Server error)'); window.location='tambah_barang.php';</script>";
                    return;
                }
            } else {
                echo "<script>alert('Ekstensi gambar salah!'); window.location='tambah_barang.php';</script>";
                return;
            }
        } else {
            $query = "INSERT INTO tb_barang (kd_barang, nama_barang, stok, harga_beli, harga_jual, gambar_produk) 
                      VALUES ('$kd_barang', '$nama_barang', '$stok', '$harga_beli', '$harga_jual', '')";
        }

        $result = mysqli_query($this->koneksi, $query);
        if(!$result){
            die("Query gagal: " . mysqli_error($this->koneksi));
        } else {
            echo "<script>alert('Data berhasil ditambahkan!'); window.location='tampil.php';</script>";
        }
    }

    function tampil_edit_data($id_barang){
        $id_barang = $this->koneksi->real_escape_string($id_barang);
        $data = mysqli_query($this->koneksi, "SELECT * FROM tb_barang WHERE id_barang='$id_barang'");
        return mysqli_fetch_assoc($data);
    }

    function edit_data($id_barang, $nama_barang, $stok, $harga_beli, $harga_jual, $gambar_produk){
        
        // === PERBAIKAN KRITIS UNTUK AKSES $_FILES ===
        global $_FILES;
        
        $nama_barang = $this->koneksi->real_escape_string($nama_barang);
        $id_barang = $this->koneksi->real_escape_string($id_barang);

        if($gambar_produk != "") {
            $ekstensi_diperbolehkan = array('png', 'jpg', 'jpeg');
            $x = explode('.', $gambar_produk); 
            $ekstensi = strtolower(end($x));
            
            // Variabel ini sekarang akan berfungsi
            $file_tmp = $_FILES['gambar_produk']['tmp_name'];
            
            $angka_acak = rand(1, 999);
            $nama_gambar_baru = $angka_acak . '-' . $gambar_produk;
            $target_dir = 'gambar/'; 
            
            if(in_array($ekstensi, $ekstensi_diperbolehkan)) {
                if(move_uploaded_file($file_tmp, $target_dir . $nama_gambar_baru)){

                    // Hapus gambar lama
                    $data_lama = $this->tampil_edit_data($id_barang); 
                    $gambar_lama = $data_lama['gambar_produk'];
                    if(!empty($gambar_lama) && file_exists($target_dir . $gambar_lama)){
                        unlink($target_dir . $gambar_lama);
                    }
                    
                    $query = "UPDATE tb_barang SET 
                                 nama_barang='$nama_barang',
                                 stok='$stok',
                                 harga_beli='$harga_beli',
                                 harga_jual='$harga_jual',
                                 gambar_produk='$nama_gambar_baru'
                               WHERE id_barang='$id_barang'";
                } else {
                    echo "<script>alert('Gagal mengupload file! (Server error)'); window.location='edit_barang.php?id_barang=$id_barang';</script>";
                    return;
                }
            } else {
                echo "<script>alert('Ekstensi gambar salah!'); window.location='edit_barang.php?id_barang=$id_barang';</script>";
                return;
            }
        } else {
            $query = "UPDATE tb_barang SET 
                          nama_barang='$nama_barang',
                          stok='$stok',
                          harga_beli='$harga_beli',
                          harga_jual='$harga_jual'
                        WHERE id_barang='$id_barang'";
        }

        $result = mysqli_query($this->koneksi, $query);
        if(!$result){
            die("Query gagal: " . mysqli_error($this->koneksi));
        } else {
            echo "<script>alert('Data berhasil diubah!'); window.location='tampil.php';</script>";
        }
    }

    function delete_data($id_barang){
        // ... (Logika hapus gambar dan data sudah benar)
        $data_lama = $this->tampil_edit_data($id_barang);
        $gambar_lama = $data_lama['gambar_produk'];
        $target_dir = 'gambar/';
        
        if(!empty($gambar_lama) && file_exists($target_dir . $gambar_lama)){
            unlink($target_dir . $gambar_lama);
        }
        
        mysqli_query($this->koneksi, "DELETE FROM tb_barang WHERE id_barang='$id_barang'");
    }

    // ...
}
?>