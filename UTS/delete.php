<?php
include 'database.php';

// Cek apakah ada ID yang dikirim melalui URL
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Query hapus
    $query = "DELETE FROM mahasiswa WHERE id='$id'";

    if (mysqli_query($conn, $query)) {
        header("Location: index.php?pesan=hapus_berhasil");
    } else {
        echo "Gagal menghapus: " . mysqli_error($conn);
    }
} else {
    header("Location: index.php");
}
?>