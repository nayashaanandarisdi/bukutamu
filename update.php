<?php
// Hubungkan ke file koneksi database
require 'koneksi.php';

// Cek apakah data dikirim melalui metode POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // ID digunakan untuk menentukan baris mana yang akan diupdate
    $id       = $koneksi->real_escape_string($_POST['id']); 
    $nama     = $koneksi->real_escape_string($_POST['nama']);
    $email    = $koneksi->real_escape_string($_POST['email']);
    $komentar = $koneksi->real_escape_string($_POST['komentar']);

    // Buat Query UPDATE
    $sql = "UPDATE tamu SET 
                nama = '$nama', 
                email = '$email', 
                komentar = '$komentar' 
            WHERE id = '$id'";

    // Jalankan Query
    $query = $koneksi->query($sql);

    // Periksa hasil query
    if ($query) {
        // Jika berhasil, redirect kembali ke halaman daftar data (index.php)
        header("Location: index.php?status=update_sukses");
        exit(); // Hentikan eksekusi script
    } else {
        // Tampilkan pesan error jika update gagal
        echo "Gagal mengupdate data. Error: " . $koneksi->error;
    }
    
    $koneksi->close();

} else {
    // Jika akses tidak melalui form POST (misalnya langsung diakses di browser)
    echo "Akses tidak diizinkan. Mohon update data melalui formulir edit.";
}
?>