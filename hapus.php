<?php
require 'koneksi.php';

// Pastikan parameter ID ada
if (isset($_GET['id'])) {
    
    // Sanitasi input ID untuk mencegah SQL Injection (PENTING!)
    $id = $koneksi->real_escape_string($_GET['id']);

    // Query Hapus
    $sql = "DELETE FROM tamu WHERE id = '$id'";
    $query = $koneksi->query($sql);

    if ($query) {
        // Redirect kembali ke halaman daftar data setelah berhasil
        header("Location: index.php?status=hapus_sukses");
        exit(); 
    } else {
        // Tampilkan pesan error jika gagal
        echo "Gagal menghapus data. Error: " . $koneksi->error;
    }

} else {
    echo "ID tidak ditemukan.";
}

$koneksi->close();
?>