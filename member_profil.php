<?php
session_start();
include "config/koneksi.php";

// Cek Login
if (!isset($_SESSION['status'])) {
    header("location:login.php");
}

$id_user = $_SESSION['id_user'];
$alert_type = "";
$alert_message = "";

// HITUNG STATISTIK (LOGIKA TETAP SAMA)
$d_baca = mysqli_fetch_array(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM tb_riwayat WHERE id_user='$id_user'"));
$total_dibaca = $d_baca['total'];

$d_masuk = mysqli_fetch_array(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM tb_riwayat WHERE id_user='$id_user'"));
$poin_masuk = $d_masuk['total'] * 10;

$d_keluar = mysqli_fetch_array(mysqli_query($koneksi, "SELECT SUM(poin_keluar) as total FROM tb_tukar_poin WHERE id_user='$id_user'"));
$poin_keluar = $d_keluar['total'];

$sisa_poin = $poin_masuk - $poin_keluar;

// --- LOGIKA UPDATE PROFIL ---
if (isset($_POST['update_profil'])) {
    $username_baru = $_POST['username'];
    $moto_baru     = mysqli_real_escape_string($koneksi, $_POST['moto']);
    $pass_baru     = $_POST['pass_baru'];
    $pass_konf     = $_POST['pass_konf'];
    
    $q_lama = mysqli_query($koneksi, "SELECT * FROM tb_user WHERE id_user='$id_user'");
    $d_lama = mysqli_fetch_array($q_lama);
    $pass_db = $d_lama['password'];
    $foto_db = $d_lama['foto'];
    $cover_db = isset($d_lama['foto_cover']) ? $d_lama['foto_cover'] : 'default_cover.jpg';

    $lanjut = true;

    if (!empty($pass_baru)) {
        if ($pass_baru == $pass_konf) {
            $pass_final = md5($pass_baru);
        } else {
            $alert_type = "error";
            $alert_message = "Konfirmasi Password Tidak Cocok!";
            $lanjut = false;
        }
    } else {
        $pass_final = $pass_db;
    }

    if ($lanjut) {
        // Upload Foto Profil
        $foto_nama = $_FILES['foto']['name'];
        $foto_tmp  = $_FILES['foto']['tmp_name'];
        $foto_final = (!empty($foto_nama)) ? "user_".date('dmYHis')."_".$foto_nama : $foto_db;
        if(!empty($foto_nama)) move_uploaded_file($foto_tmp, "assets/uploads/".$foto_final);

        // Upload Cover
        $cover_nama = $_FILES['foto_cover']['name'];
        $cover_tmp  = $_FILES['foto_cover']['tmp_name'];
        $cover_final = (!empty($cover_nama)) ? "cover_".date('dmYHis')."_".$cover_nama : $cover_db;
        if(!empty($cover_nama)) move_uploaded_file($cover_tmp, "assets/uploads/".$cover_final);

        $update = mysqli_query($koneksi, "UPDATE tb_user SET username='$username_baru', password='$pass_final', foto='$foto_final', foto_cover='$cover_final', moto='$moto_baru' WHERE id_user='$id_user'");
        
        if ($update) {
            $_SESSION['username'] = $username_baru;
            $alert_type = "success";
            $alert_message = "Profil Berhasil Diperbarui!";
        } else {
            $alert_type = "error";
            $alert_message = "Gagal update database!";
        }
    }
}

// --- LOGIKA KLAIM REWARD ---
if (isset($_POST['klaim_reward'])) {
    $nama_hadiah = $_POST['nama_hadiah'];
    $harga_poin  = $_POST['harga_poin'];

    if ($sisa_poin >= $harga_poin) {
        $simpan = mysqli_query($koneksi, "INSERT INTO tb_tukar_poin (id_user, nama_reward, poin_keluar) VALUES ('$id_user', '$nama_hadiah', '$harga_poin')");
        if ($simpan) {
            $alert_type = "success";
            $alert_message = "Berhasil menukar " . $nama_hadiah . "!";
            $sisa_poin -= $harga_poin; 
            $poin_keluar += $harga_poin;
        }
    } else {
        $alert_type = "error";
        $alert_message = "Poin Anda tidak cukup!";
    }
}

// Ambil Data User Terbaru
$query = mysqli_query($koneksi, "SELECT * FROM tb_user WHERE id_user='$id_user'");
$d = mysqli_fetch_array($query);
$foto_show = (!empty($d['foto']) && file_exists("assets/uploads/".$d['foto'])) ? "assets/uploads/".$d['foto'] : "assets/images/default.jpg";
$cover_show = (!empty($d['foto_cover']) && file_exists("assets/uploads/".$d['foto_cover'])) ? "assets/uploads/".$d['foto_cover'] : "assets/images/header.jpg";
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Member - PortalBerita</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <style>
        :root {
            --primary-gradient: linear-gradient(135deg, #FF416C 0%, #FF4B2B 100%);
            --secondary-bg: #f0f2f5;
            --glass-bg: rgba(255, 255, 255, 0.95);
            --card-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
            --hover-shadow: 0 15px 35px rgba(255, 75, 43, 0.15);
        }

        body { 
            background-color: var(--secondary-bg); 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            color: #4a5568;
            overflow-x: hidden;
        }

        /* Smooth Scrollbar */
        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: #f1f1f1; }
        ::-webkit-scrollbar-thumb { background: #cbd5e0; border-radius: 10px; }
        ::-webkit-scrollbar-thumb:hover { background: #a0aec0; }

        /* Animation Keyframes */
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes float {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-5px); }
            100% { transform: translateY(0px); }
        }

        .animate-in { animation: fadeInUp 0.6s ease-out forwards; opacity: 0; }
        .delay-100 { animation-delay: 0.1s; }
        .delay-200 { animation-delay: 0.2s; }
        .delay-300 { animation-delay: 0.3s; }

        /* Navbar Styling */
        .navbar { 
            background: rgba(255, 255, 255, 0.8); 
            backdrop-filter: blur(10px);
            box-shadow: 0 2px 15px rgba(0,0,0,0.03); 
            position: sticky;
            top: 0;
            z-index: 1000;
        }
        .navbar-brand { font-weight: 800; font-size: 24px; background: var(--primary-gradient); -webkit-background-clip: text; -webkit-text-fill-color: transparent; letter-spacing: -0.5px; }

        /* Profile Header */
        .profile-header-card { 
            background: white; 
            border-radius: 24px; 
            overflow: hidden; 
            box-shadow: var(--card-shadow); 
            margin-bottom: 30px; 
            border: none;
        }
        .header-bg { 
            height: 220px; 
            background-color: #333; 
            background-size: cover; 
            background-position: center; 
            position: relative; 
            transition: 0.5s;
        }
        .header-bg::after {
            content: '';
            position: absolute;
            top: 0; left: 0; width: 100%; height: 100%;
            background: linear-gradient(to bottom, rgba(0,0,0,0.1), rgba(0,0,0,0.4));
        }

        .header-content { padding: 0 40px 35px; position: relative; display: flex; align-items: flex-end; }
        
        .avatar-wrapper {
            margin-top: -75px;
            margin-right: 30px;
            position: relative;
            z-index: 5;
            transition: transform 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }
        .avatar-wrapper:hover { transform: scale(1.05); }

        .profile-pic { 
            width: 150px; height: 150px; 
            border-radius: 50%; 
            border: 6px solid white; 
            object-fit: cover; 
            box-shadow: 0 10px 25px rgba(0,0,0,0.15); 
            background: white; 
        }

        .btn-edit-avatar {
            width: 40px; height: 40px;
            background: var(--primary-gradient);
            color: white;
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            position: absolute;
            bottom: 10px; right: 5px;
            border: 3px solid white;
            cursor: pointer;
            transition: 0.3s;
            box-shadow: 0 4px 10px rgba(255, 75, 43, 0.3);
        }
        .btn-edit-avatar:hover { transform: rotate(15deg) scale(1.1); }

        .profile-name { font-weight: 800; font-size: 2rem; color: #1a202c; margin-bottom: 5px; letter-spacing: -0.5px; }
        .badge-status { 
            background: rgba(16, 185, 129, 0.1); 
            color: #10b981; 
            border: 1px solid rgba(16, 185, 129, 0.2);
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
        }

        .btn-change-cover { 
            position: absolute; top: 25px; right: 25px; z-index: 5; 
            background: rgba(255, 255, 255, 0.2); 
            backdrop-filter: blur(10px);
            color: white; 
            border: 1px solid rgba(255,255,255,0.4); 
            transition: 0.3s; 
            font-weight: 600;
        }
        .btn-change-cover:hover { background: white; color: #333; transform: translateY(-2px); }

        /* Navigation Tabs */
        .nav-pills { background: white; padding: 10px; border-radius: 16px; box-shadow: 0 5px 15px rgba(0,0,0,0.02); display: inline-flex; width: 100%; margin-bottom: 25px; }
        .nav-pills .nav-item { flex: 1; text-align: center; }
        .nav-pills .nav-link { 
            color: #64748b; 
            border-radius: 12px; 
            padding: 12px 20px; 
            font-weight: 600; 
            transition: 0.3s; 
            border: none;
            background: transparent;
        }
        .nav-pills .nav-link:hover { color: #FF4B2B; background: rgba(255, 75, 43, 0.05); }
        .nav-pills .nav-link.active { 
            background: var(--primary-gradient); 
            color: white; 
            box-shadow: 0 5px 15px rgba(255, 75, 43, 0.3); 
        }

        /* Card Content */
        .card-content { 
            background: white; 
            border-radius: 24px; 
            padding: 35px; 
            border: none; 
            box-shadow: var(--card-shadow); 
            min-height: 400px;
            position: relative;
        }
        .section-title { 
            font-weight: 800; 
            margin-bottom: 30px; 
            font-size: 1.25rem; 
            color: #2d3748;
            position: relative;
            padding-left: 15px;
        }
        .section-title::before {
            content: ''; position: absolute; left: 0; top: 50%; transform: translateY(-50%);
            height: 25px; width: 5px; background: var(--primary-gradient); border-radius: 10px;
        }

        /* Stat Boxes */
        .stat-box { 
            background: white; 
            border-radius: 20px; 
            padding: 25px; 
            text-align: center; 
            border: 1px solid #f0f0f0; 
            transition: 0.3s; 
            position: relative;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.02);
        }
        .stat-box::before {
            content: ''; position: absolute; top: 0; left: 0; width: 100%; height: 4px; background: var(--primary-gradient);
        }
        .stat-box:hover { transform: translateY(-5px); box-shadow: var(--hover-shadow); }
        .stat-num { font-size: 2.2rem; font-weight: 800; background: var(--primary-gradient); -webkit-background-clip: text; -webkit-text-fill-color: transparent; display: block; margin-bottom: 5px; }
        .stat-label { font-size: 0.85rem; color: #718096; text-transform: uppercase; font-weight: 700; letter-spacing: 1px; }

        /* Reward Card Styling */
        .reward-card { 
            background: white;
            border: 1px solid #edf2f7; 
            border-radius: 20px; 
            padding: 30px 20px; 
            text-align: center; 
            transition: 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275); 
            cursor: pointer; 
            height: 100%; 
            position: relative;
        }
        .reward-card:hover { 
            border-color: transparent; 
            box-shadow: var(--hover-shadow); 
            transform: translateY(-8px);
        }
        .reward-icon-bg {
            width: 70px; height: 70px; margin: 0 auto 20px;
            border-radius: 50%; display: flex; align-items: center; justify-content: center;
            font-size: 1.8rem; transition: 0.3s;
        }
        /* Icon Colors */
        .bg-icon-primary { background: rgba(255, 75, 43, 0.1); color: #FF4B2B; }
        .bg-icon-warning { background: rgba(245, 158, 11, 0.1); color: #f59e0b; }
        .bg-icon-success { background: rgba(16, 185, 129, 0.1); color: #10b981; }

        .reward-price { 
            font-weight: 800; color: #2d3748; font-size: 1.2rem; display: block; margin-bottom: 15px; 
        }
        .btn-klaim { 
            width: 100%; border-radius: 12px; font-weight: 700; padding: 10px; 
            transition: 0.3s; border: none;
        }
        .btn-outline-custom { background: #f7fafc; color: #4a5568; }
        .btn-outline-custom:hover { background: var(--primary-gradient); color: white; box-shadow: 0 4px 15px rgba(255, 75, 43, 0.4); }

        /* History Item */
        .history-item { 
            display: flex; align-items: center; 
            margin-bottom: 15px; padding: 15px; 
            border-radius: 16px; background: #fff; 
            border: 1px solid #f1f5f9; 
            text-decoration: none; color: #333; 
            transition: 0.2s; 
        }
        .history-item:hover { transform: translateX(5px); border-color: #FF4B2B; box-shadow: 0 5px 15px rgba(0,0,0,0.03); }
        .history-img { width: 90px; height: 70px; border-radius: 12px; object-fit: cover; margin-right: 20px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        .history-title { font-weight: 700; font-size: 1rem; line-height: 1.4; margin-bottom: 5px; color: #2d3748; }
        
        /* Form Inputs */
        .form-control {
            border-radius: 12px; padding: 12px 15px; border: 1px solid #e2e8f0; background-color: #f8fafc; font-size: 0.95rem;
        }
        .form-control:focus { background: white; border-color: #FF4B2B; box-shadow: 0 0 0 4px rgba(255, 75, 43, 0.1); }
        .btn-save { 
            background: var(--primary-gradient); border: none; 
            padding: 12px 40px; border-radius: 50px; 
            transition: 0.3s;
        }
        .btn-save:hover { transform: translateY(-2px); box-shadow: 0 10px 20px rgba(255, 75, 43, 0.3); }

        /* Responsive */
        @media (max-width: 768px) {
            .header-content { flex-direction: column; align-items: center; text-align: center; padding-bottom: 25px; }
            .avatar-wrapper { margin-right: 0; margin-top: -75px; }
            .nav-pills { flex-direction: column; }
            .nav-pills .nav-link { width: 100%; margin-bottom: 5px; }
            .section-title { text-align: center; padding-left: 0; }
            .section-title::before { display: none; }
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg py-3">
        <div class="container">
            <a class="navbar-brand" href="index.php">
    <i class="fas fa-newspaper me-2"></i>PORTAL<span class="text-dark">BERITA</span>
</a>
            
            <a href="index.php" class="btn btn-outline-dark btn-sm rounded-pill px-3 fw-bold">
                <i class="fas fa-arrow-left me-2"></i> Kembali
            </a>
        </div>
    </nav>

    <div class="container py-5">
        <form method="POST" enctype="multipart/form-data" id="mainForm">
            
            <div class="profile-header-card animate-in">
                <div class="header-bg" style="background-image: url('<?php echo $cover_show; ?>');">
                    <label for="upload-cover" class="btn btn-sm btn-change-cover rounded-pill px-3 py-2">
                        <i class="fas fa-camera me-2"></i> Ganti Sampul
                    </label>
                    <input type="file" name="foto_cover" id="upload-cover" class="d-none" accept="image/*" onchange="previewCover(this)">
                </div>

                <div class="header-content">
                    <div class="avatar-wrapper">
                        <img src="<?php echo $foto_show; ?>" class="profile-pic" id="preview-avatar">
                        <label for="upload-avatar" class="btn-edit-avatar">
                            <i class="fas fa-pen small"></i>
                        </label>
                        <input type="file" name="foto" id="upload-avatar" class="d-none" accept="image/*" onchange="previewAvatar(this)">
                    </div>

                    <div class="profile-text pt-3">
                        <h1 class="profile-name"><?php echo $d['username']; ?></h1>
                        <div class="d-flex align-items-center gap-2 mb-2 flex-wrap justify-content-center justify-content-md-start">
                            <span class="badge-status"><i class="fas fa-check-circle me-1"></i> Member Aktif</span>
                            <span class="text-muted small"><i class="far fa-calendar-alt me-1"></i> Bergabung 2024</span>
                        </div>
                        <p class="fst-italic text-muted mb-0">"<?php echo empty($d['moto']) ? 'Tulis status kamu di sini...' : $d['moto']; ?>"</p>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-lg-4 mb-4 animate-in delay-100">
                    <div class="card-content h-auto pb-4">
                        <h5 class="section-title">Statistik Akun</h5>
                        <div class="row g-3">
                            <div class="col-6">
                                <div class="stat-box">
                                    <span class="stat-num"><?php echo number_format($sisa_poin); ?></span>
                                    <span class="stat-label">Poin Aktif</span>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="stat-box">
                                    <span class="stat-num text-dark"><?php echo $total_dibaca; ?></span>
                                    <span class="stat-label">Artikel</span>
                                </div>
                            </div>
                        </div>
                        
                        <div class="mt-4 p-3 rounded-4 bg-light border border-light text-center">
                            <small class="text-muted d-block mb-2 fw-bold">PROGRESS LEVEL</small>
                            <div class="progress" style="height: 8px; border-radius: 10px;">
                                <div class="progress-bar" role="progressbar" style="width: 75%; background: var(--primary-gradient);" aria-valuenow="75" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                            <small class="text-muted mt-2 d-block">Sedikit lagi menuju level Gold!</small>
                        </div>
                    </div>
                </div>

                <div class="col-lg-8 animate-in delay-200">
                    <ul class="nav nav-pills" id="pills-tab" role="tablist">
                        <li class="nav-item"><button type="button" class="nav-link active" id="pills-reward-tab" data-bs-toggle="pill" data-bs-target="#pills-reward"><i class="fas fa-gift me-2"></i> Tukar Poin</button></li>
                        <li class="nav-item"><button type="button" class="nav-link" id="pills-edit-tab" data-bs-toggle="pill" data-bs-target="#pills-edit"><i class="fas fa-user-cog me-2"></i> Pengaturan</button></li>
                        <li class="nav-item"><button type="button" class="nav-link" id="pills-history-tab" data-bs-toggle="pill" data-bs-target="#pills-history"><i class="fas fa-history me-2"></i> Riwayat</button></li>
                    </ul>

                    <div class="tab-content" id="pills-tabContent">
                        
                        <div class="tab-pane fade show active" id="pills-reward">
                            <div class="card-content">
                                <h5 class="section-title">Katalog Hadiah Eksklusif</h5>
                                <div class="row g-4">
                                    <div class="col-md-4">
                                        <div class="reward-card">
                                            <div class="reward-icon-bg bg-icon-primary"><i class="fas fa-mobile-alt"></i></div>
                                            <h6 class="fw-bold mb-1">Pulsa 10rb</h6>
                                            <span class="reward-price">100 Poin</span>
                                            <button type="button" class="btn btn-outline-custom btn-klaim btn-tukar" data-nama="Pulsa 10rb" data-poin="100">Tukar Sekarang</button>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="reward-card">
                                            <div class="reward-icon-bg bg-icon-warning"><i class="fas fa-ticket-alt"></i></div>
                                            <h6 class="fw-bold mb-1">Voucher Belanja</h6>
                                            <span class="reward-price">200 Poin</span>
                                            <button type="button" class="btn btn-outline-custom btn-klaim btn-tukar" data-nama="Voucher" data-poin="200">Tukar Sekarang</button>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="reward-card">
                                            <div class="reward-icon-bg bg-icon-success"><i class="fas fa-tshirt"></i></div>
                                            <h6 class="fw-bold mb-1">Merchandise</h6>
                                            <span class="reward-price">500 Poin</span>
                                            <button type="button" class="btn btn-outline-custom btn-klaim btn-tukar" data-nama="Kaos" data-poin="500">Tukar Sekarang</button>
                                        </div>
                                    </div>
                                </div>

                                <div class="mt-5">
                                    <h6 class="fw-bold text-muted text-uppercase small mb-3 ls-1">Riwayat Penukaran</h6>
                                    <ul class="list-group list-group-flush rounded-3 overflow-hidden">
                                        <?php
                                        $q_tukar_log = mysqli_query($koneksi, "SELECT * FROM tb_tukar_poin WHERE id_user='$id_user' ORDER BY id_tukar DESC");
                                        if(mysqli_num_rows($q_tukar_log) > 0){
                                            while($ht = mysqli_fetch_array($q_tukar_log)){
                                                echo '<li class="list-group-item d-flex justify-content-between align-items-center py-3 border-light bg-light mb-2 rounded-3">
                                                        <span class="fw-bold text-dark"><i class="fas fa-check-circle text-success me-2"></i> '.$ht['nama_reward'].'</span>
                                                        <span class="badge bg-danger bg-opacity-10 text-danger rounded-pill px-3">-'.$ht['poin_keluar'].' Poin</span>
                                                      </li>';
                                            }
                                        } else { echo '<div class="text-center text-muted small py-4 bg-light rounded-3">Belum ada aktivitas penukaran.</div>'; }
                                        ?>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <div class="tab-pane fade" id="pills-edit">
                            <div class="card-content">
                                <h5 class="section-title">Edit Profil Kamu</h5>
                                <div class="row mb-4">
                                    <div class="col-md-6 mb-3">
                                        <label class="small fw-bold text-muted mb-2">Username</label>
                                        <input type="text" name="username" class="form-control" value="<?php echo $d['username']; ?>">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="small fw-bold text-muted mb-2">Moto / Status</label>
                                        <input type="text" name="moto" class="form-control" value="<?php echo $d['moto']; ?>">
                                    </div>
                                </div>
                                <hr class="border-light my-4">
                                <h6 class="fw-bold text-muted mb-3">Keamanan</h6>
                                <div class="row mb-4">
                                    <div class="col-md-6 mb-3">
                                        <label class="small fw-bold text-muted mb-2">Password Baru</label>
                                        <input type="password" name="pass_baru" class="form-control" placeholder="Biarkan kosong jika tidak diganti">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="small fw-bold text-muted mb-2">Ulangi Password</label>
                                        <input type="password" name="pass_konf" class="form-control" placeholder="Konfirmasi password baru">
                                    </div>
                                </div>
                                <div class="text-end">
                                    <button type="submit" name="update_profil" class="btn btn-save fw-bold text-white shadow-lg">Simpan Perubahan</button>
                                </div>
                            </div>
                        </div>

                        <div class="tab-pane fade" id="pills-history">
                            <div class="card-content">
                                <h5 class="section-title">Berita Terakhir Dibaca</h5>
                                <div class="history-list">
                                    <?php
                                    $q_riwayat = mysqli_query($koneksi, "SELECT tb_berita.*, tb_riwayat.waktu_akses, tb_kategori.kategori FROM tb_riwayat JOIN tb_berita ON tb_riwayat.id_berita = tb_berita.id_berita LEFT JOIN tb_kategori ON tb_berita.id_kategori = tb_kategori.id_kategori WHERE tb_riwayat.id_user = '$id_user' ORDER BY tb_riwayat.waktu_akses DESC LIMIT 10");
                                    if(mysqli_num_rows($q_riwayat) > 0){ while($r = mysqli_fetch_array($q_riwayat)){ ?>
                                    <a href="detail.php?id=<?php echo $r['id_berita']; ?>" class="history-item">
                                        <img src="assets/uploads/<?php echo $r['gambar']; ?>" class="history-img" onerror="this.src='assets/images/default.jpg'">
                                        <div class="w-100">
                                            <div class="d-flex justify-content-between align-items-start">
                                                <div class="history-title text-truncate" style="max-width: 80%;"><?php echo $r['judul']; ?></div>
                                                <small class="text-muted" style="font-size: 0.7rem;"><?php echo date('H:i', strtotime($r['waktu_akses'])); ?></small>
                                            </div>
                                            <div class="history-meta mt-1">
                                                <span class="badge bg-primary bg-opacity-10 text-primary me-2"><?php echo !empty($r['kategori']) ? $r['kategori'] : 'Umum'; ?></span>
                                                <span class="text-muted small"><i class="far fa-calendar me-1"></i> <?php echo date('d M Y', strtotime($r['waktu_akses'])); ?></span>
                                            </div>
                                        </div>
                                    </a>
                                    <?php }} else { echo "<div class='text-center py-5'><img src='assets/images/no-data.svg' style='width:100px; opacity:0.5;' class='mb-3'><p class='text-muted'>Belum ada artikel yang dibaca.</p></div>"; } ?>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

            <input type="hidden" name="nama_hadiah" id="input_nama_hadiah">
            <input type="hidden" name="harga_poin" id="input_harga_poin">
            <button type="submit" name="klaim_reward" id="btn_submit_reward" style="display: none;"></button>

        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function previewAvatar(input) { if (input.files && input.files[0]) { var reader = new FileReader(); reader.onload = function (e) { document.getElementById('preview-avatar').src = e.target.result; }; reader.readAsDataURL(input.files[0]); } }
        function previewCover(input) { if (input.files && input.files[0]) { var reader = new FileReader(); reader.onload = function (e) { document.querySelector('.header-bg').style.backgroundImage = 'url(' + e.target.result + ')'; }; reader.readAsDataURL(input.files[0]); } }
        
        // SWEETALERT LOGIC
        const btnTukar = document.querySelectorAll('.btn-tukar');
        btnTukar.forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                const nama = this.getAttribute('data-nama');
                const poin = this.getAttribute('data-poin');
                
                Swal.fire({
                    title: 'Tukar Poin?',
                    html: "Anda akan menukar <b>"+poin+" Poin</b><br>untuk mendapatkan <b>"+nama+"</b>",
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#FF4B2B',
                    cancelButtonColor: '#cbd5e0',
                    confirmButtonText: 'Ya, Tukar!',
                    cancelButtonText: 'Batal',
                    reverseButtons: true,
                    background: '#fff',
                    customClass: {
                        popup: 'rounded-4'
                    }
                }).then((result) => {
                    if (result.isConfirmed) {
                        document.getElementById('input_nama_hadiah').value = nama;
                        document.getElementById('input_harga_poin').value = poin;
                        document.getElementById('btn_submit_reward').click();
                    }
                })
            });
        });

        <?php if ($alert_type != "") { ?> 
            Swal.fire({ 
                icon: '<?php echo $alert_type; ?>', 
                title: '<?php echo ($alert_type == "success") ? "Berhasil!" : "Ups..."; ?>', 
                text: '<?php echo $alert_message; ?>', 
                confirmButtonColor: '#FF4B2B',
                timer: 3000,
                timerProgressBar: true
            }); 
        <?php } ?>
    </script>
</body>
</html>