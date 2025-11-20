<?php
require 'koneksi.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $nama     = $koneksi->real_escape_string($_POST['nama']);
    $email    = $koneksi->real_escape_string($_POST['email']);
    $komentar = $koneksi->real_escape_string($_POST['komentar']);

    $sql = "INSERT INTO tamu(nama, email, komentar)
                VALUES('$nama', '$email', '$komentar')";

    $query = $koneksi->query($sql);

    //cek apakah query berhasil atau gagal
    if ($query) {
        echo "Berhasil menyimpan data";
        header("Location: index.php"); //redirect langsung kehalaman index
    } else {
        // Tampilkan pesan error SQL jika gagal
        echo "Gagal menyimpan data. Error: " . $koneksi->error;
    }
    
    $koneksi->close();

} else {
    echo "Akses tidak diizinkan. Mohon kirim data melalui form.";
}
?>