<?php
include "../../config/koneksi.php";
session_start();

if (!isset($_SESSION['status'])) {
    header("location:../login.php");
}

if (isset($_POST['simpan'])) {
    $judul      = mysqli_real_escape_string($koneksi, $_POST['judul']);
    $isi        = mysqli_real_escape_string($koneksi, $_POST['isi']);
    $kategori   = $_POST['kategori'];
    $tanggal    = date('Y-m-d');
    $id_user    = $_SESSION['id_user'];
    
    $gambar = $_FILES['gambar']['name'];
    $tmp    = $_FILES['gambar']['tmp_name'];
    $path   = "../../assets/uploads/";

    $gambar_baru = date('dmYHis').$gambar;

    if (move_uploaded_file($tmp, $path . $gambar_baru)) {
        $query = "INSERT INTO tb_berita VALUES (NULL, '$judul', '$isi', '$kategori', '$id_user', '$tanggal', '$gambar_baru')";
        
        if(mysqli_query($koneksi, $query)){
            echo "<script>alert('Berita Berhasil Ditambah'); window.location='tampil.php';</script>";
        } else {
            echo "Gagal menyimpan ke database: " . mysqli_error($koneksi);
        }
    } else {
        echo "<script>alert('Gagal Upload Gambar');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Berita</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    
    <style>
        body { background-color: #f3f4f6; font-family: 'Poppins', sans-serif; overflow-x: hidden; }
        .wrapper { display: flex; width: 100%; align-items: stretch; }
        
        #sidebar { min-width: 260px; max-width: 260px; min-height: 100vh; background: #1e293b; color: #fff; transition: all 0.3s; z-index: 100; }
        #sidebar .sidebar-header { padding: 25px 20px; background: #0f172a; border-bottom: 1px solid #334155; }
        #sidebar ul.components { padding: 15px 0; }
        #sidebar ul li a { padding: 15px 25px; font-size: 0.95rem; display: flex; align-items: center; color: #94a3b8; text-decoration: none; transition: 0.3s; border-left: 4px solid transparent; }
        #sidebar ul li a:hover, #sidebar ul li a.active { color: #fff; background: #334155; border-left: 4px solid #dc3545; }
        #sidebar ul li a i { margin-right: 15px; width: 20px; text-align: center; font-size: 1.1rem; }

        #content { width: 100%; min-height: 100vh; display: flex; flex-direction: column; }
        .top-navbar { background: #fff; padding: 15px 30px; box-shadow: 0 2px 10px rgba(0,0,0,0.03); display: flex; justify-content: space-between; align-items: center; }
    </style>
</head>
<body>

<div class="wrapper">
    <nav id="sidebar">
        <div class="sidebar-header">
            <h5 class="fw-bold mb-0 text-white"><i class="fas fa-fire text-danger me-2"></i>ADMIN PANEL</h5>
            <small style="color: #64748b;">Portal Berita v2.0</small>
        </div>
        <ul class="list-unstyled components">
            <li><a href="../index.php"><i class="fas fa-th-large"></i> Dashboard</a></li>
            <li><a href="tampil.php" class="active"><i class="fas fa-newspaper"></i> Data Berita</a></li>
            <li><a href="../kategori/tampil.php"><i class="fas fa-tags"></i> Data Kategori</a></li>
            <li><a href="../user/tampil.php"><i class="fas fa-users"></i> Manajemen User</a></li>
            <li class="mt-5 border-top border-secondary pt-3">
                <a href="../../index.php" target="_blank"><i class="fas fa-globe"></i> Lihat Website</a>
            </li>
            <li><a href="../logout.php" class="text-danger"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
        </ul>
    </nav>

    <div id="content">
        <nav class="top-navbar">
            <h5 class="mb-0 fw-bold text-dark">Tambah Berita</h5>
            <span class="badge bg-danger rounded-pill px-3 py-2">Admin Area</span>
        </nav>

        <div class="container-fluid p-4">
            <div class="card border-0 shadow-sm rounded-3">
                <div class="card-header bg-white py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Form Input Berita</h6>
                </div>
                <div class="card-body">
                    <form method="POST" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label class="fw-bold mb-1">Judul Berita</label>
                            <input type="text" name="judul" class="form-control" required placeholder="Masukkan judul berita...">
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="fw-bold mb-1">Kategori</label>
                                <select name="kategori" class="form-control" required>
                                    <option value="">-- Pilih Kategori --</option>
                                    <?php
                                    $sql_kat = mysqli_query($koneksi, "SELECT * FROM tb_kategori");
                                    while($k = mysqli_fetch_array($sql_kat)){
                                        echo "<option value='".$k['id_kategori']."'>".$k['kategori']."</option>";
                                    }
                                    ?>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="fw-bold mb-1">Gambar Utama</label>
                                <input type="file" name="gambar" class="form-control" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="fw-bold mb-1">Isi Berita</label>
                            <textarea name="isi" class="form-control" rows="8" required placeholder="Tulis isi berita lengkap di sini..."></textarea>
                        </div>
                        
                        <hr>
                        <div class="d-flex gap-2">
                            <button type="submit" name="simpan" class="btn btn-primary px-4"><i class="fas fa-save me-1"></i> Simpan</button>
                            <a href="tampil.php" class="btn btn-secondary px-4">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>