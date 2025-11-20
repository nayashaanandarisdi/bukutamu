<?php
require 'koneksi.php';

// Cek apakah ID sudah dikirim melalui URL
if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$id = $koneksi->real_escape_string($_GET['id']);
$result = $koneksi->query("SELECT * FROM tamu WHERE id = '$id'");

// Cek apakah data dengan ID tersebut ditemukan
if ($result->num_rows == 0) {
    echo "Data tidak ditemukan.";
    exit();
}

$data_lama = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Buku Tamu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
</head>

<body>
    <div class="container mt-5" style="max-width: 720px;">
        <h2 class="mb-4">Edit Buku Tamu ID: <?= $data_lama['id'] ?></h2>

        <form action="update.php" method="POST">
            <input type="hidden" name="id" value="<?= $data_lama['id'] ?>">

            <div class="row mb-3">
                <label for="inputNama" class="col-sm-2 col-form-label">Nama</label>
                <div class="col-sm-10">
                    <input type="text" class="form-control" id="inputNama" name="nama" value="<?= $data_lama['nama'] ?>" required>
                </div>
            </div>

            <div class="row mb-3">
                <label for="inputEmail" class="col-sm-2 col-form-label">Email</label>
                <div class="col-sm-10">
                    <input type="email" class="form-control" id="inputEmail" name="email" value="<?= $data_lama['email'] ?>" required>
                </div>
            </div>

            <div class="row mb-3">
                <label for="inputKomentar" class="col-sm-2 col-form-label">Komentar</label>
                <div class="col-sm-10">
                    <textarea class="form-control" id="inputKomentar" name="komentar" rows="5" required><?= $data_lama['komentar'] ?></textarea>
                </div>
            </div>

            <div class="row">
                <div class="col-sm-10 offset-sm-2">
                    <button type="submit" class="btn btn-success">Update Data</button>
                    <a href="index.php" class="btn btn-secondary">Batal</a>
                </div>
            </div>
        </form>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>

</html>