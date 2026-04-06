<?php
include 'database.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id      = $_POST['id'];
    $nim     = $_POST['nim'];
    $nama    = $_POST['nama'];
    $jurusan = $_POST['jurusan'];
    $alamat  = $_POST['alamat'];

    // Query update berdasarkan ID
    $sql = "UPDATE mahasiswa SET nim='$nim', nama='$nama', jurusan='$jurusan', alamat='$alamat' WHERE id='$id'";

    if (mysqli_query($conn, $sql)) {
        header("Location: index.php?pesan=update_berhasil");
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>