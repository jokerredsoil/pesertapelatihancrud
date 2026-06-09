<?php
// Pastikan path ke file koneksi benar (jika berada di folder data yang sama)
require_once 'connection.php'; 

if (isset($_GET['id'])) {
    // Ambil ID dan amankan dari SQL Injection (menggunakan type-casting integer)
    $id = (int)$_GET['id'];

    // Query hapus data berdasarkan id
    $sql = "DELETE FROM peserta WHERE id = $id";

    if ($conn->query($sql) === TRUE) {
        // Menggunakan JavaScript redirect karena sudah ada output 'echo alert'
        // Ditambahkan '../' agar keluar dari folder data/ menuju ke root (biodata.php)
        echo "<script>
                alert('Biodata berhasil dihapus!'); 
                window.location='../biodata.php';
              </script>";
        exit(); // Menghentikan eksekusi skrip selanjutnya
    } else {
        echo "<script>
                alert('Gagal menghapus data: " . $conn->error . "'); 
                window.location='../biodata.php';
              </script>";
        exit();
    }
} else {
    // Jika diakses tanpa parameter ID, langsung alihkan keluar folder ke biodata.php
    header("Location: ../biodata.php");
    exit();
}
?>