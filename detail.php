<?php
session_start();
include "config/koneksi.php";

if(isset($_GET['id'])){
    $id_berita = $_GET['id'];
} else {
    header("location:index.php");
}

// 1. Ambil Data Berita
$query = mysqli_query($koneksi, "
    SELECT tb_berita.*, tb_user.username, tb_kategori.kategori 
    FROM tb_berita 
    LEFT JOIN tb_user ON tb_berita.id_user = tb_user.id_user
    LEFT JOIN tb_kategori ON tb_berita.id_kategori = tb_kategori.id_kategori
    WHERE id_berita = '$id_berita'
");
$d = mysqli_fetch_array($query);

// 2. LOGIKA PENCATAT RIWAYAT & NOTIFIKASI POIN
$show_poin_notif = false; 

if(isset($_SESSION['status']) && $_SESSION['status'] == "login"){
    $id_user_login = $_SESSION['id_user'];
    
    // Cek sudah baca belum
    $cek_baca = mysqli_query($koneksi, "SELECT * FROM tb_riwayat WHERE id_user='$id_user_login' AND id_berita='$id_berita'");
    
    if(mysqli_num_rows($cek_baca) == 0){
        // Kalau belum, catat & tambah poin
        $simpan = mysqli_query($koneksi, "INSERT INTO tb_riwayat (id_user, id_berita) VALUES ('$id_user_login', '$id_berita')");
        if($simpan){
            $show_poin_notif = true; 
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $d['judul']; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        body { background-color: #fcfcfc; font-family: 'Poppins', sans-serif; color: #333; }
        
        /* NAVBAR */
        .navbar { background-color: #ffffff; box-shadow: 0 2px 15px rgba(0,0,0,0.05); padding: 12px 0; z-index: 100; }
        .navbar-brand { font-weight: 800; font-size: 24px; color: #dc3545 !important; letter-spacing: -0.5px; }
        .nav-link { text-transform: uppercase; font-size: 13px; font-weight: 600; color: #555 !important; margin: 0 10px; transition: color 0.3s; }
        .nav-link:hover, .nav-link.active { color: #dc3545 !important; }

        /* KONTEN BERITA */
        .detail-container { background: white; padding: 40px; border-radius: 15px; box-shadow: 0 5px 20px rgba(0,0,0,0.03); margin-bottom: 30px; }
        .detail-category { color: #dc3545; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; font-size: 0.8rem; margin-bottom: 10px; display: block; }
        .detail-title { font-weight: 800; color: #1a202c; font-size: 2.2rem; line-height: 1.3; margin-bottom: 20px; }
        .detail-meta { color: #64748b; font-size: 0.9rem; margin-bottom: 25px; padding-bottom: 20px; border-bottom: 1px solid #f1f5f9; display: flex; align-items: center; }
        .detail-meta i { color: #dc3545; margin-right: 5px; }
        .detail-img { width: 100%; border-radius: 12px; margin-bottom: 30px; max-height: 500px; object-fit: cover; box-shadow: 0 10px 30px rgba(0,0,0,0.05); }
        .detail-content { font-size: 1.05rem; line-height: 1.9; color: #4a5568; text-align: justify; }

        /* SIDEBAR */
        .sidebar-title { font-weight: 800; font-size: 1rem; margin-bottom: 20px; color: #2d3748; text-transform: uppercase; letter-spacing: 0.5px; border-left: 4px solid #dc3545; padding-left: 15px; }
        .cat-item { display: flex; justify-content: space-between; align-items: center; background: white; padding: 12px 20px; border-radius: 10px; margin-bottom: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.02); text-decoration: none; color: #555; border: 1px solid transparent; transition: all 0.3s ease; font-weight: 600; font-size: 0.9rem; }
        .cat-item:hover { background: #dc3545; color: white; transform: translateX(5px); box-shadow: 0 8px 20px rgba(220, 53, 69, 0.2); }
        .related-item { display: flex; align-items: center; margin-bottom: 20px; text-decoration: none; }
        .related-thumb { width: 80px; height: 80px; border-radius: 10px; object-fit: cover; margin-right: 15px; }
        .related-info h6 { font-size: 0.95rem; color: #333; font-weight: 700; line-height: 1.4; margin-bottom: 5px; transition: 0.2s; }
        .related-item:hover h6 { color: #dc3545; }
        .related-info small { color: #888; font-size: 0.8rem; }

        /* FOOTER */
        footer { background-color: #1a252f; color: #b2b9be; padding-top: 60px; margin-top: 80px; border-top: 5px solid #dc3545; }
        footer h5 { color: #ffffff; font-weight: 700; margin-bottom: 20px; font-size: 1.1rem; text-transform: uppercase; letter-spacing: 1px; }
        footer p, footer li { font-size: 0.9rem; line-height: 1.6; }
        footer .social-icon { display: inline-block; width: 35px; height: 35px; line-height: 35px; background: rgba(255,255,255,0.1); text-align: center; border-radius: 50%; margin-right: 10px; color: white; transition: 0.3s; }
        footer .social-icon:hover { background: #dc3545; transform: translateY(-3px); }
        .copyright { background: #151e26; padding: 20px 0; margin-top: 50px; border-top: 1px solid rgba(255,255,255,0.05); }

        @media print {
            .navbar, footer, .sidebar-col, .btn-print, .btn-back, .share-buttons, .breadcrumb { display: none !important; }
            .col-lg-8 { width: 100% !important; flex: 0 0 100%; max-width: 100%; }
            .detail-container { box-shadow: none; border: none; padding: 0; }
            body { background-color: white; }
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg sticky-top">
        <div class="container">
            <a class="navbar-brand" href="index.php"><i class="fas fa-newspaper me-2"></i>PORTAL<span class="text-dark">BERITA</span></a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"><span class="fas fa-bars text-dark"></span></button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
                    <?php
                    $menu_kat = mysqli_query($koneksi, "SELECT * FROM tb_kategori LIMIT 5");
                    while($m = mysqli_fetch_array($menu_kat)){
                        echo '<li class="nav-item"><a class="nav-link" href="index.php?kategori='.$m['id_kategori'].'">'.$m['kategori'].'</a></li>';
                    }
                    ?>
                    <li class="nav-item"><a class="nav-link" href="about.php">About</a></li>
                    </ul>
            </div>
        </div>
    </nav>

    <div class="container" style="padding-top: 40px; min-height: 80vh;">
        <div class="row">
            <div class="col-lg-8">
                <div class="detail-container">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="detail-category"><?php echo $d['kategori']; ?></span>
                        
                        <div>
                            <a href="download_zip.php?id=<?php echo $d['id_berita']; ?>" class="btn btn-primary btn-sm rounded-pill px-3 shadow-sm me-2">
                                <i class="fas fa-file-archive me-2"></i> Download Zip
                            </a>

                            <button onclick="window.print()" class="btn btn-danger btn-sm rounded-pill px-3 btn-print shadow-sm">
                                <i class="fas fa-file-pdf me-2"></i> Download PDF
                            </button>
                        </div>
                    </div>

                    <h1 class="detail-title"><?php echo $d['judul']; ?></h1>
                    
                    <div class="detail-meta">
                        <span class="me-3"><i class="far fa-user"></i> <?php echo $d['username']; ?></span>
                        <span><i class="far fa-calendar-alt"></i> <?php echo date('d M Y', strtotime($d['tanggal'])); ?></span>
                    </div>

                    <img src="assets/uploads/<?php echo $d['gambar']; ?>" class="detail-img" alt="<?php echo $d['judul']; ?>">
                    
                    <div class="detail-content">
                        <?php echo nl2br($d['isi']); ?>
                    </div>

                    <hr class="my-5 share-buttons">
                    <div class="mt-4 btn-back">
                        <a href="index.php" class="btn btn-outline-dark rounded-pill px-4"><i class="fas fa-arrow-left me-2"></i> Kembali ke Beranda</a>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 ps-lg-5 sidebar-col">
                <div class="mb-5">
                    <h5 class="sidebar-title">Berita Terkait</h5>
                    <?php
                    $id_kategori_ini = $d['id_kategori'];
                    $id_berita_ini   = $d['id_berita'];
                    $terkait = mysqli_query($koneksi, "SELECT * FROM tb_berita WHERE id_kategori='$id_kategori_ini' AND id_berita!='$id_berita_ini' LIMIT 4");
                    
                    if(mysqli_num_rows($terkait) > 0){
                        while($t = mysqli_fetch_array($terkait)){
                    ?>
                        <a href="detail.php?id=<?php echo $t['id_berita']; ?>" class="related-item">
                            <img src="assets/uploads/<?php echo $t['gambar']; ?>" class="related-thumb">
                            <div class="related-info">
                                <h6><?php echo $t['judul']; ?></h6>
                                <small><i class="far fa-clock me-1"></i> <?php echo date('d M Y', strtotime($t['tanggal'])); ?></small>
                            </div>
                        </a>
                    <?php 
                        } 
                    } else { echo "<small class='text-muted'>Tidak ada berita terkait.</small>"; }
                    ?>
                </div>

                <div class="mb-5">
                    <h5 class="sidebar-title">Kategori</h5>
                    <?php
                    $side_kat = mysqli_query($koneksi, "SELECT * FROM tb_kategori");
                    while($k = mysqli_fetch_array($side_kat)){
                        echo '<a href="index.php?kategori='.$k['id_kategori'].'" class="cat-item"><span><i class="fas fa-hashtag me-2 text-danger"></i> '.$k['kategori'].'</span><i class="fas fa-chevron-right small text-muted"></i></a>';
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>

    <footer>
        <div class="container">
            <div class="row">
                <div class="col-lg-6 mb-4">
                    <h5><i class="fas fa-newspaper me-2 text-danger"></i> Portal Berita</h5>
                    <p>
                        Portal Berita adalah platform media digital yang menyajikan informasi terkini, 
                        tajam, dan terpercaya. Kami berkomitmen menyuarakan kebenaran dan menjadi 
                        referensi utama pembaca di era teknologi.
                    </p>
                    <div class="mt-4">
                        <a href="#" class="social-icon"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="social-icon"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="social-icon"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="social-icon"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>

                <div class="col-lg-5 mb-4 ms-auto">
                    <h5>Hubungi Kami</h5>
                    <ul class="list-unstyled">
                        <li class="mb-3 d-flex">
                            <i class="fas fa-map-marker-alt mt-1 me-3 text-danger"></i>
                            <span>42 Riverton Lane, Merrowfield City, North Averia.</span>
                        </li>
                        <li class="mb-3 d-flex">
                            <i class="fas fa-envelope mt-1 me-3 text-danger"></i>
                            <span>redaksi@portalberita.com<br>info@portalberita.com</span>
                        </li>
                        <li class="mb-3 d-flex">
                            <i class="fas fa-phone-alt mt-1 me-3 text-danger"></i>
                            <span>(021) 789-1234<br>+62 812-3456-7890 (WA)</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="copyright text-center">
            <div class="container">
                <small>&copy; 2025 <strong>Nandito</strong>. All Rights Reserved.</small>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        <?php if($show_poin_notif) { ?>
            const Toast = Swal.mixin({
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true,
                didOpen: (toast) => {
                    toast.addEventListener('mouseenter', Swal.stopTimer)
                    toast.addEventListener('mouseleave', Swal.resumeTimer)
                }
            })

            Toast.fire({
                icon: 'success',
                title: '+10 Poin Ditambahkan! 🪙'
            })
        <?php } ?>
    </script>
</body>
</html>