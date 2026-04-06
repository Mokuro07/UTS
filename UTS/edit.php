<?php
include 'database.php';
$id = $_GET['id'];
$data = mysqli_query($conn, "SELECT * FROM mahasiswa WHERE id='$id'");
$d = mysqli_fetch_array($data);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Data Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-10">
                <div class="card shadow border-0">
                    <div class="card-header bg-warning py-3">
                        <h4 class="mb-0 text-center">Formulir Pembaruan Data</h4>
                    </div>
                    <div class="card-body p-4">
                        <form action="update.php" method="POST">
                            <input type="hidden" name="id" value="<?php echo $d['id']; ?>">
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold">Nomor Induk Mahasiswa (NIM)</label>
                                    <input type="text" name="nim" class="form-control form-control-lg" value="<?php echo $d['nim']; ?>" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold">Nama Lengkap</label>
                                    <input type="text" name="nama" class="form-control form-control-lg" value="<?php echo $d['nama']; ?>" required>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Jurusan</label>
                                <input type="text" name="jurusan" class="form-control form-control-lg" value="<?php echo $d['jurusan']; ?>" required>
                            </div>

                            <div class="mb-4">
                                <label class="form-label fw-bold">Alamat Rumah</label>
                                <textarea name="alamat" class="form-control" rows="4" required><?php echo $d['alamat']; ?></textarea>
                            </div>

                            <div class="d-flex gap-3">
                                <button type="submit" class="btn btn-primary btn-lg px-5">Update Data</button>
                                <a href="index.php" class="btn btn-outline-secondary btn-lg px-5">Batal</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>