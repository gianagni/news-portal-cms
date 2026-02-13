<?php
session_start();
include "../config/koneksi.php";

// Cek Login
if (!isset($_SESSION['status'])) {
    header("location:login.php");
}

$id_user = $_SESSION['id_user'];

// --- LOGIKA UPDATE PROFIL ADMIN ---
if (isset($_POST['update_profil'])) {
    $username_baru = $_POST['username'];
    $moto_baru     = mysqli_real_escape_string($koneksi, $_POST['moto']);
    $pass_baru     = $_POST['pass_baru'];
    $pass_konf     = $_POST['pass_konf'];
    
    $q_lama = mysqli_query($koneksi, "SELECT * FROM tb_user WHERE id_user='$id_user'");
    $d_lama = mysqli_fetch_array($q_lama);
    $pass_db = $d_lama['password'];
    $foto_db = $d_lama['foto'];

    $lanjut_update = true;

    // 1. Cek Password
    if (!empty($pass_baru)) {
        if ($pass_baru == $pass_konf) {
            $pass_final = md5($pass_baru);
        } else {
            echo "<script>alert('Konfirmasi Password Tidak Cocok!');</script>";
            $lanjut_update = false;
        }
    } else {
        $pass_final = $pass_db;
    }

    // 2. Upload Foto
    if ($lanjut_update) {
        $foto_nama = $_FILES['foto']['name'];
        $foto_tmp  = $_FILES['foto']['tmp_name'];
        
        if (!empty($foto_nama)) {
            $foto_final = "user_" . date('dmYHis') . "_" . $foto_nama;
            move_uploaded_file($foto_tmp, "../assets/uploads/" . $foto_final);
        } else {
            $foto_final = $foto_db;
        }
    }

    // 3. Simpan
    if ($lanjut_update) {
        // PERBAIKAN: Ganti $password_final jadi $pass_final
        $update = mysqli_query($koneksi, "UPDATE tb_user SET username='$username_baru', password='$pass_final', foto='$foto_final', moto='$moto_baru' WHERE id_user='$id_user'");
        
        if ($update) {
            $_SESSION['username'] = $username_baru; 
            echo "<script>alert('Profil Admin Berhasil Diperbarui!'); window.location='profil.php';</script>";
        } else {
            echo "<script>alert('Gagal update database!');</script>";
        }
    }
}

// Ambil Data
$query = mysqli_query($koneksi, "SELECT * FROM tb_user WHERE id_user='$id_user'");
$d = mysqli_fetch_array($query);

$img_src = "../assets/images/default.jpg";
if (!empty($d['foto']) && file_exists("../assets/uploads/" . $d['foto'])) {
    $img_src = "../assets/uploads/" . $d['foto'];
} elseif (file_exists("../assets/images/profil.jpg")) {
    $img_src = "../assets/images/profil.jpg";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Saya - Admin</title>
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

        .card-visual { background: white; border-radius: 20px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.05); text-align: center; height: 100%; }
        .visual-header { height: 140px; background: linear-gradient(45deg, #1e293b, #334155); position: relative; }
        .visual-header::after { content: ''; position: absolute; top: -50%; left: -20%; width: 200%; height: 200%; background: radial-gradient(circle, rgba(255,255,255,0.1) 10%, transparent 10.1%); background-size: 20px 20px; opacity: 0.3; }

        .visual-avatar-wrapper { position: relative; width: 140px; height: 140px; margin: -70px auto 15px; }
        .visual-avatar { width: 100%; height: 100%; object-fit: cover; border-radius: 50%; border: 5px solid white; box-shadow: 0 5px 20px rgba(0,0,0,0.15); background: white; }
        .btn-camera { position: absolute; bottom: 5px; right: 5px; background: #dc3545; color: white; width: 40px; height: 40px; border-radius: 50%; display: flex; justify-content: center; align-items: center; cursor: pointer; border: 3px solid white; transition: 0.3s; box-shadow: 0 4px 10px rgba(220, 53, 69, 0.3); }
        .btn-camera:hover { transform: scale(1.1); background: #b02a37; }

        .card-form { background: white; border-radius: 20px; padding: 40px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); height: 100%; }
        .form-title { font-weight: 700; color: #333; margin-bottom: 25px; border-left: 5px solid #dc3545; padding-left: 15px; }
        .form-control { background-color: #f8f9fa; border: 1px solid #eee; padding: 12px 15px; border-radius: 10px; margin-bottom: 5px; }
        .form-control:focus { background-color: #fff; border-color: #dc3545; box-shadow: 0 0 0 0.2rem rgba(220, 53, 69, 0.1); }
        .btn-save { background: linear-gradient(to right, #dc3545, #ff4b2b); border: none; padding: 12px 40px; border-radius: 50px; font-weight: 600; color: white; transition: 0.3s; box-shadow: 0 5px 15px rgba(220, 53, 69, 0.3); }
        .btn-save:hover { transform: translateY(-3px); box-shadow: 0 8px 20px rgba(220, 53, 69, 0.4); }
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
            <li><a href="index.php"><i class="fas fa-th-large"></i> Dashboard</a></li>
            <li><a href="berita/tampil.php"><i class="fas fa-newspaper"></i> Data Berita</a></li>
            <li><a href="kategori/tampil.php"><i class="fas fa-tags"></i> Data Kategori</a></li>
            <li><a href="user/tampil.php"><i class="fas fa-users"></i> Manajemen User</a></li>
            <li class="mt-5 border-top border-secondary pt-3"><a href="../index.php" target="_blank"><i class="fas fa-globe"></i> Lihat Website</a></li>
            <li><a href="logout.php" class="text-danger" onclick="confirmLogout(event)"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
        </ul>
    </nav>

    <div id="content">
        <nav class="top-navbar">
            <h5 class="mb-0 fw-bold text-dark">Profil Saya</h5>
            <a href="index.php" class="btn btn-outline-secondary btn-sm rounded-pill px-3"><i class="fas fa-arrow-left me-1"></i> Kembali</a>
        </nav>

        <div class="container-fluid p-4">
            <form method="POST" enctype="multipart/form-data">
                <div class="row g-4">
                    <div class="col-md-4">
                        <div class="card-visual pb-4">
                            <div class="visual-header"></div>
                            
                            <div class="visual-avatar-wrapper">
                                <img src="<?php echo $img_src; ?>" class="visual-avatar" id="preview">
                                <label for="file-upload" class="btn-camera" title="Ganti Foto">
                                    <i class="fas fa-camera"></i>
                                </label>
                                <input type="file" name="foto" id="file-upload" class="d-none" accept="image/*" onchange="previewImage(this)">
                            </div>

                            <h4 class="fw-bold mb-1"><?php echo $d['username']; ?></h4>
                            <p class="text-muted small mb-3">Administrator</p>
                            
                            <div class="d-flex justify-content-center gap-2 mb-4">
                                <span class="badge bg-danger bg-opacity-10 text-danger px-3 py-2 rounded-pill border border-danger border-opacity-25"><?php echo strtoupper($d['level']); ?></span>
                                <span class="badge bg-success bg-opacity-10 text-success px-3 py-2 rounded-pill border border-success border-opacity-25"><?php echo strtoupper($d['status']); ?></span>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-8">
                        <div class="card-form">
                            <h4 class="form-title">Edit Informasi Akun</h4>
                            
                            <div class="mb-3">
                                <label class="fw-bold small mb-1">Username</label>
                                <input type="text" name="username" class="form-control" value="<?php echo $d['username']; ?>" required>
                            </div>

                            <div class="mb-4">
                                <label class="fw-bold small mb-1">Status / Moto (Muncul di Dashboard)</label>
                                <input type="text" name="moto" class="form-control" value="<?php echo $d['moto']; ?>" placeholder="Apa yang sedang Anda pikirkan?">
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="fw-bold small mb-1">Ganti Password</label>
                                    <input type="password" name="pass_baru" class="form-control" placeholder="Kosongkan jika tetap">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="fw-bold small mb-1">Konfirmasi Password</label>
                                    <input type="password" name="pass_konf" class="form-control" placeholder="Ulangi password baru">
                                </div>
                            </div>

                            <div class="text-end mt-4">
                                <button type="submit" name="update_profil" class="btn-save">
                                    <i class="fas fa-check-circle me-2"></i> Simpan Perubahan
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    function previewImage(input) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function (e) {
                document.getElementById('preview').src = e.target.result;
            }
            reader.readAsDataURL(input.files[0]);
        }
    }

    function confirmLogout(event) {
        event.preventDefault();
        var urlToRedirect = event.currentTarget.getAttribute('href'); 
        Swal.fire({
            title: 'Yakin mau keluar?',
            text: "Sesi admin akan diakhiri.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#858796',
            confirmButtonText: 'Ya, Logout!',
            cancelButtonText: 'Batal',
            reverseButtons: true
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = urlToRedirect;
            }
        })
    }
</script>
</body>
</html>