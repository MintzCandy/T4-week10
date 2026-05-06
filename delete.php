<?php
require_once 'config/database.php'; 

if (!empty($_GET['id'])) {
    $id = $_GET['id'];

    mysqli_query($conn, "DELETE FROM buku WHERE id=$id");
}

header("Location: index.php");
?>