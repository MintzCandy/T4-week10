<?php
require_once 'config/database.php'; ?>

<?php
    if (isset($_POST['simpan'])) {
    $Judul     = $_POST['Judul'];
    $Pengarang = $_POST['Pengarang'];
    $Penerbit  = $_POST['Penerbit'];
    $Tahun     = $_POST['Tahun'];
    $Stok      = $_POST['Stok'];

mysqli_query($conn,"INSERT INTO Buku (Judul, Pengarang, Penerbit, Tahun_Terbit, Stok) 
        VALUES ('$Judul', '$Pengarang', '$Penerbit', '$Tahun', '$Stok')");

header("Location: index.php");
exit;}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Form Input Buku</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background: linear-gradient(135deg, #eef2f7, #dbe6f6);">

<div class="container py-5">

    <div class="row justify-content-center">
        <div class="col-md-6">

            <div class="card border-0 shadow-lg rounded-4">
                <div class="card-header bg-primary text-white text-center rounded-top-4">
                    <h4 class="mb-0">Tambah Data Buku</h4>
                </div>

                <div class="card-body p-4">

                    <form method="post">

                        <div class="mb-3">
                            <label class="form-label">Judul Buku</label>
                            <input type="text" name="Judul" class="form-control" placeholder="Masukkan judul buku" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Nama Pengarang</label>
                            <input type="text" name="Pengarang" class="form-control" placeholder="Masukkan nama pengarang" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Nama Penerbit</label>
                            <input type="text" name="Penerbit" class="form-control" placeholder="Masukkan penerbit" required>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Tahun Terbit</label>
                                <input type="number" name="Tahun" class="form-control" placeholder="Contoh: 2026" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Jumlah_Stok</label>
                                <input type="number" name="Stok" class="form-control" placeholder="0" required>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="index.php" class="btn btn-outline-secondary">Kembali</a>
                            <button type="submit" name="simpan" class="btn btn-primary">Simpan Data</button>
                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>

</div>

</body>
</html>