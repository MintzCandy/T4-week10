<?php include 'config/database.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Buku</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background-color:#f1f3f6;">

<div class="container py-5">

    <div class="row mb-4">
        <div class="col">
            <h3>Daftar Data Buku</h3>
        </div>
        <div class="col text-end">
            <a href="create.php" class="btn btn-success">Tambah Buku</a>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <table class="table table-striped table-hover align-middle">
                <thead class="table-secondary text-center">
                    <tr>
                        <th>No</th>
                        <th>Judul Buku</th>
                        <th>Pengarang</th>
                        <th>Penerbit</th>
                        <th>Tahun</th>
                        <th>Stok</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>

                <?php
                $no = 1;
                $query = mysqli_query($conn, "SELECT * FROM buku");

                while ($row = mysqli_fetch_assoc($query)) {
                ?>

                <tr>
                    <td class="text-center"><?= $no++ ?></td>
                    <td class="text-center"><?= $row['Judul'] ?></td>
                    <td class="text-center"><?= $row['Pengarang'] ?></td>
                    <td class="text-center"><?= $row['Penerbit'] ?></td>
                    <td class="text-center"><?= $row['Tahun_Terbit'] ?></td>
                    <td class="text-center">
                        <span class="badge bg-info text-dark"><?= $row['Stok'] ?></span>
                    </td>
                    <td class="text-center">
                        <a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-outline-warning">Edit</a>
                        <a href="delete.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-outline-danger"
                           onclick="return confirm('Hapus data ini?')">Hapus</a>
                    </td>
                </tr>

                <?php } ?>

                </tbody>
            </table>

        </div>
    </div>

</div>

</body>
</html>