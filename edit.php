<?php
 require_once 'config/database.php'; 

 $id = $_GET['id'];

 $query = mysqli_query($conn, "SELECT * FROM buku WHERE id=$id");
 $buku = mysqli_fetch_assoc($query);

    if (isset($_POST['update'])) {

     $judul = $_POST['judul'];
     $pengarang = $_POST['pengarang'];
     $penerbit = $_POST['penerbit'];
     $tahun = $_POST['tahun'];
     $stok = $_POST['stok'];

     mysqli_query($conn, "UPDATE buku SET 
        judul='$judul',
        pengarang='$pengarang',
        penerbit='$penerbit',
        tahun_terbit='$tahun',
        stok='$stok'
        WHERE id=$id
    ");

    header("Location: index.php");}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Ubah Data Buku</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background-color:#eef1f5;">

<div class="container py-5">

    <div class="row justify-content-center">
        <div class="col-md-6">

            <div class="card shadow-sm border-0 rounded-3">
                <div class="card-header bg-warning">
                    <h5 class="mb-0">Edit Data Buku</h5>
                </div>

                <div class="card-body">

                    <form method="post">

                        <div class="mb-3">
                            <label class="form-label">Judul Buku</label>
                            <input type="text" name="judul" value="<?= $buku['Judul'] ?>" class="form-control">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Pengarang</label>
                            <input type="text" name="pengarang" value="<?= $buku['Pengarang'] ?>" class="form-control">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Penerbit</label>
                            <input type="text" name="penerbit" value="<?= $buku['Penerbit'] ?>" class="form-control">
                        </div>

                        <div class="row">
                            <div class="col-6 mb-3">
                                <label class="form-label">Tahun Terbit</label>
                                <input type="number" name="tahun" value="<?= $buku['Tahun_Terbit'] ?>" class="form-control">
                            </div>

                            <div class="col-6 mb-3">
                                <label class="form-label">Stok Buku</label>
                                <input type="number" name="stok" value="<?= $buku['Stok'] ?>" class="form-control">
                            </div>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="index.php" class="btn btn-outline-secondary">Kembali</a>
                            <button type="submit" name="update" class="btn btn-warning">Simpan Perubahan</button>
                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>

</div>

</body>
</html>