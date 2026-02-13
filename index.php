<?php
session_start();
include "config/koneksi.php";

$where = "";
$search_keyword = "";
$search_msg = "";

if (isset($_GET['search'])) {
    $search_keyword = htmlspecialchars($_GET['search']);
    $where = "WHERE tb_berita.judul LIKE '%$search_keyword%' OR tb_berita.isi LIKE '%$search_keyword%'";
    $search_msg = "Hasil Pencarian untuk: \"$search_keyword\"";
}

if (isset($_GET['kategori'])) {
    $id_kat = $_GET['kategori'];
    $where = "WHERE tb_berita.id_kategori = '$id_kat'";
}

// --- LOGIKA USER ---
$foto_user_login = "default.jpg";
$nama_user_login = "";
$moto_user = "Member Setia";
$sisa_poin = 0;

if(isset($_SESSION['id_user'])){
    $id_u = $_SESSION['id_user'];
    $q_u = mysqli_query($koneksi, "SELECT * FROM tb_user WHERE id_user='$id_u'");
    if(mysqli_num_rows($q_u) > 0){
        $d_u = mysqli_fetch_array($q_u);
        $nama_user_login = $d_u['username'];
        if(!empty($d_u['moto'])) { $moto_user = $d_u['moto']; }
        if(!empty($d_u['foto']) && file_exists("assets/uploads/".$d_u['foto'])){ 
            $foto_user_login = $d_u['foto']; 
        }
    }

    // Hitung Poin (Hanya untuk Widget)
    $d_masuk = mysqli_fetch_array(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM tb_riwayat WHERE id_user='$id_u'"));
    $poin_masuk = $d_masuk['total'] * 10;
    $d_keluar = mysqli_fetch_array(mysqli_query($koneksi, "SELECT SUM(poin_keluar) as total FROM tb_tukar_poin WHERE id_user='$id_u'"));
    $sisa_poin = $poin_masuk - $d_keluar['total'];
}

// LOGIKA KLAIM REWARD
$alert_reward = "";
if(isset($_POST['klaim_reward']) && isset($_SESSION['id_user'])){
    $nama_hadiah = $_POST['nama_hadiah'];
    $harga_poin  = $_POST['harga_poin'];
    if ($sisa_poin >= $harga_poin) {
        mysqli_query($koneksi, "INSERT INTO tb_tukar_poin (id_user, nama_reward, poin_keluar) VALUES ('$id_u', '$nama_hadiah', '$harga_poin')");
        $sisa_poin -= $harga_poin; 
        $alert_reward = "success";
    } else {
        $alert_reward = "error";
    }
}

function tgl_indo($tanggal){
    $bulan = array (1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember');
    $pecahkan = explode('-', $tanggal);
    return $pecahkan[2] . ' ' . $bulan[ (int)$pecahkan[1] ] . ' ' . $pecahkan[0];
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal Berita</title>
    <link rel="icon" type="image/x-icon" href="assets/images/favicon.png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700;800&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <style>
        body { background-color: #fcfcfc; font-family: 'Poppins', sans-serif; color: #333; overflow-x: hidden; }
        
        /* --- ANIMASI --- */
        @keyframes fadeInDown { from { opacity: 0; transform: translateY(-20px); } to { opacity: 1; transform: translateY(0); } }
        @keyframes fadeInUp { from { opacity: 0; transform: translateY(40px); } to { opacity: 1; transform: translateY(0); } }
        @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }

        .anim-down { animation: fadeInDown 0.8s cubic-bezier(0.2, 0.8, 0.2, 1) forwards; }
        .anim-fade { animation: fadeIn 1.5s ease forwards; }
        .card-anim { opacity: 0; animation: fadeInUp 0.8s cubic-bezier(0.2, 0.8, 0.2, 1) forwards; }

        /* NAVBAR */
        .navbar { background-color: #ffffff; box-shadow: 0 2px 15px rgba(0,0,0,0.05); padding: 10px 0; z-index: 1000; }
        .navbar-brand { font-weight: 800; font-size: 20px; color: #dc3545 !important; letter-spacing: -0.5px; margin-right: 15px; }
        .nav-link { text-transform: uppercase; font-size: 12px; font-weight: 600; color: #555 !important; margin: 0 5px; transition: color 0.3s; position: relative; }
        .nav-link:hover, .nav-link.active { color: #dc3545 !important; }
        .nav-link::after { content: ''; position: absolute; width: 0; height: 2px; bottom: 0; left: 0; background-color: #dc3545; transition: width 0.3s; }
        .nav-link:hover::after { width: 100%; }

        .search-input { border-radius: 50px 0 0 50px !important; padding-left: 15px; font-size: 0.85rem; background-color: #f8f9fa; border: 1px solid #eee; height: 38px; transition: 0.3s; }
        .search-input:focus { background-color: #fff; border-color: #dc3545; box-shadow: 0 0 0 3px rgba(220, 53, 69, 0.1); }
        .search-btn { border-radius: 0 50px 50px 0 !important; border: 1px solid #eee; border-left: none; background-color: #f8f9fa; color: #dc3545; height: 38px; padding: 0 15px; }
        .search-btn:hover { background-color: #dc3545; color: white; }

        .badge-poin { background: linear-gradient(45deg, #ffc107, #ffdb4d); color: #333; font-weight: 700; padding: 8px 15px; border-radius: 50px; font-size: 0.85rem; cursor: pointer; transition: 0.3s; border: 1px solid #e0a800; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        .badge-poin:hover { transform: translateY(-2px); box-shadow: 0 5px 10px rgba(0,0,0,0.15); }

        /* BREAKING NEWS BAR */
        .breaking-news-bar { 
            background-color: #1e293b; 
            color: white; 
            height: 50px; 
            line-height: 50px; 
            font-size: 1rem; 
            overflow: hidden; 
            position: relative; 
            border-bottom: 1px solid #ddd; 
        }

        .breaking-label { 
            background-color: #dc3545; 
            color: white; 
            padding: 0 25px; 
            font-weight: 800; 
            text-transform: uppercase; 
            font-size: 0.95rem; 
            letter-spacing: 1px;
            position: absolute; 
            left: 0; 
            top: 0; 
            height: 100%; 
            z-index: 10; 
            display: flex; 
            align-items: center; 
            clip-path: polygon(0 0, 100% 0, 90% 100%, 0% 100%); 
            padding-right: 45px; 
        }

        .ticker-text { 
            display: inline-block; 
            padding-left: 210px; 
            animation: ticker 30s linear infinite; 
            font-size: 0.95rem; 
        }

        .ticker-item { margin-right: 60px; }
        .ticker-item a { 
            color: #e2e8f0; 
            text-decoration: none; 
            font-weight: 400; 
            letter-spacing: 0.5px; 
            transition: 0.3s; 
        }
        .ticker-item a:hover { color: #dc3545; }
        @keyframes ticker { 0% { transform: translateX(100%); } 100% { transform: translateX(-100%); } }

        /* CARD BERITA */
        .card-news { border: none; margin-bottom: 30px; border-radius: 15px; overflow: hidden; background: white; box-shadow: 0 5px 15px rgba(0,0,0,0.03); transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275); }
        .card-news:hover { transform: translateY(-8px); box-shadow: 0 20px 40px rgba(0,0,0,0.1); }
        .img-wrapper { overflow: hidden; height: 100%; position: relative; min-height: 240px; border-radius: 15px 0 0 15px; }
        .news-img { height: 240px; object-fit: cover; width: 100%; transition: transform 0.6s ease; }
        .card-news:hover .news-img { transform: scale(1.1); }
        .card-body { padding: 2rem; }
        .news-category { font-size: 0.7rem; font-weight: 700; color: #dc3545; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 10px; display: inline-block; background: rgba(220, 53, 69, 0.1); padding: 4px 10px; border-radius: 4px; }
        .news-title { color: #1a202c; font-weight: 700; text-decoration: none; font-size: 1.4rem; line-height: 1.3; display: block; margin-bottom: 12px; transition: color 0.2s; }
        .news-title:hover { color: #dc3545; }
        .news-desc { color: #718096; font-size: 0.95rem; line-height: 1.7; margin-bottom: 20px; }
        .news-footer { border-top: 1px solid #f1f5f9; padding-top: 15px; margin-top: auto; font-size: 0.85rem; color: #a0aec0; display: flex; align-items: center; font-weight: 500; }

        /* SIDEBAR PROFIL */
        .sidebar-profile { 
            background: white; 
            border-radius: 20px; 
            box-shadow: 0 20px 50px rgba(0,0,0,0.08); 
            overflow: hidden; 
            text-align: center; 
            margin-bottom: 30px; 
            padding-bottom: 30px; 
            position: relative;
            transition: transform 0.3s;
        }
        .sidebar-profile:hover { transform: translateY(-5px); }

        .profile-cover { 
            height: 140px; 
            background: linear-gradient(45deg, #1f1f1f 0%, #8a1c1c 100%); 
            position: relative; 
            border-radius: 0 0 50% 50% / 20px; 
        }
        
        .profile-cover::before {
            content: ''; position: absolute; top: 0; left: 0; width: 100%; height: 100%;
            background: repeating-linear-gradient(45deg, transparent, transparent 10px, rgba(255,255,255,0.03) 10px, rgba(255,255,255,0.03) 20px);
        }

        .profile-thumb { 
            width: 110px; height: 110px; 
            border-radius: 50%; 
            margin-top: -65px; 
            position: relative; 
            object-fit: cover; 
            border: 5px solid white; 
            box-shadow: 0 0 0 3px #c5a059, 0 10px 25px rgba(0,0,0,0.2); 
            background: white; 
            transition: 0.4s;
            z-index: 2;
        }
        .sidebar-profile:hover .profile-thumb { transform: scale(1.05) rotate(3deg); box-shadow: 0 0 0 4px #c5a059, 0 15px 30px rgba(0,0,0,0.3); }

        .profile-info { padding: 0 25px; margin-top: 15px; }
        
        .profile-name {
            font-family: 'Playfair Display', 'Poppins', serif;
            font-weight: 800;
            color: #2d3436;
            margin-bottom: 5px;
            font-size: 1.4rem;
            letter-spacing: 0.5px;
        }

        .badge-role {
            background: linear-gradient(to right, #bf953f, #fcf6ba, #b38728, #fbf5b7, #aa771c);
            color: #4a3b0f;
            font-size: 0.75rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            padding: 6px 18px;
            border-radius: 50px;
            display: inline-block;
            margin-bottom: 20px;
            box-shadow: 0 4px 10px rgba(191, 149, 63, 0.3);
        }

        .social-links-profile { display: flex; justify-content: center; gap: 10px; }
        .social-btn {
            width: 38px; height: 38px;
            display: flex; align-items: center; justify-content: center;
            border-radius: 50%;
            background: #f8f9fa;
            color: #555;
            text-decoration: none;
            transition: all 0.3s;
            border: 1px solid #eee;
        }
        .social-btn:hover { background: #dc3545; color: white; transform: translateY(-3px); box-shadow: 0 5px 15px rgba(220, 53, 69, 0.2); }

        .sidebar-box { background: white; border-radius: 15px; padding: 25px; box-shadow: 0 5px 20px rgba(0,0,0,0.03); margin-bottom: 30px; border: 1px solid #f8fafc; }
        .cat-item { display: flex; justify-content: space-between; align-items: center; background: white; padding: 12px 20px; border-radius: 10px; margin-bottom: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.02); text-decoration: none; color: #555; border: 1px solid #f1f5f9; transition: all 0.3s ease; font-weight: 600; font-size: 0.9rem; }
        .cat-item:hover { background: #dc3545; color: white; transform: translateX(5px); box-shadow: 0 5px 15px rgba(220, 53, 69, 0.2); border-color: #dc3545; }

        .reward-card-modal { border: 1px solid #eee; border-radius: 15px; padding: 20px; text-align: center; cursor: pointer; transition: 0.2s; background: #fff; height: 100%; display: flex; flex-direction: column; justify-content: center; align-items: center; }
        .reward-card-modal:hover { border-color: #dc3545; box-shadow: 0 10px 25px rgba(220, 53, 69, 0.1); transform: translateY(-5px); }
        .btn-custom-login { background: #dc3545; color: white; border-radius: 50px; padding: 8px 25px; font-weight: 600; font-size: 0.85rem; transition: 0.3s; text-decoration: none; box-shadow: 0 4px 6px rgba(220, 53, 69, 0.2); }
        .btn-custom-login:hover { background: #b91c1c; color: white; transform: translateY(-1px); }
        
        /* Preloader & BackToTop */
        #preloader { position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: #fff; z-index: 9999; display: flex; justify-content: center; align-items: center; transition: opacity 0.5s ease; }
        .pulse-logo { font-size: 50px; color: #dc3545; animation: pulse 1.2s infinite; }
        @keyframes pulse { 0% { transform: scale(1); opacity: 1; } 50% { transform: scale(1.1); opacity: 0.7; } 100% { transform: scale(1); opacity: 1; } }
        #btn-back-to-top { position: fixed; bottom: 30px; right: 30px; display: none; background: white; color: #dc3545; border: none; width: 45px; height: 45px; border-radius: 50%; box-shadow: 0 5px 20px rgba(0,0,0,0.1); z-index: 99; transition: 0.3s; }
        #btn-back-to-top:hover { transform: translateY(-5px); background: #dc3545; color: white; }

        /* FOOTER */
        footer { background-color: #1a252f; color: #b2b9be; padding-top: 60px; margin-top: 80px; border-top: 5px solid #dc3545; }
        footer h5 { color: #ffffff; font-weight: 700; margin-bottom: 20px; font-size: 1.1rem; text-transform: uppercase; letter-spacing: 1px; }
        footer p, footer li { font-size: 0.9rem; line-height: 1.6; }
        footer a { color: #b2b9be; text-decoration: none; transition: 0.3s; }
        footer a:hover { color: #dc3545; padding-left: 5px; }
        footer .social-icon { display: inline-block; width: 35px; height: 35px; line-height: 35px; background: rgba(255,255,255,0.1); text-align: center; border-radius: 50%; margin-right: 10px; color: white; transition: 0.3s; }
        footer .social-icon:hover { background: #dc3545; transform: translateY(-3px); }
        .copyright { background: #151e26; padding: 20px 0; margin-top: 50px; border-top: 1px solid rgba(255,255,255,0.05); }
    </style>
</head>
<body>

    <div id="preloader">
        <div class="pulse-logo"><i class="fas fa-newspaper"></i></div>
    </div>
    <button type="button" id="btn-back-to-top"><i class="fas fa-arrow-up"></i></button>

    <nav class="navbar navbar-expand-lg sticky-top anim-down">
        <div class="container">
            <a class="navbar-brand" href="index.php"><i class="fas fa-newspaper me-2"></i>PORTAL<span class="text-dark">BERITA</span></a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"><span class="fas fa-bars text-dark"></span></button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item"><a class="nav-link active" href="index.php">Home</a></li>
                    <?php
                    $menu_kat = mysqli_query($koneksi, "SELECT * FROM tb_kategori LIMIT 5");
                    while($m = mysqli_fetch_array($menu_kat)){ echo '<li class="nav-item"><a class="nav-link" href="index.php?kategori='.$m['id_kategori'].'">'.$m['kategori'].'</a></li>'; }
                    ?>
                    <li class="nav-item"><a class="nav-link" href="about.php">About</a></li>
                    
                    <li class="nav-item ms-lg-3 d-flex align-items-center gap-3 mt-3 mt-lg-0">
                        <form action="index.php" method="GET" class="d-flex me-3">
                            <div class="input-group search-group">
                                <input class="form-control search-input" type="search" name="search" placeholder="Cari..." value="<?php echo $search_keyword; ?>">
                                <button class="btn search-btn" type="submit"><i class="fas fa-search"></i></button>
                            </div>
                        </form>
                        <?php if(isset($_SESSION['status']) && $_SESSION['status'] == "login"){ ?>
                            <div class="badge-poin me-3" data-bs-toggle="modal" data-bs-target="#modalReward" title="Tukar Poin">
                                <i class="fas fa-gift me-1"></i> <?php echo $sisa_poin; ?> Poin
                            </div>
                            <div class="dropdown">
                                <button class="btn btn-outline-dark btn-sm rounded-pill dropdown-toggle ps-1 pe-3 d-flex align-items-center" type="button" data-bs-toggle="dropdown" style="border: 1px solid #ddd;">
                                    <img src="assets/uploads/<?php echo $foto_user_login; ?>" class="rounded-circle me-2" width="30" height="30" style="object-fit: cover;" onerror="this.src='assets/images/default.jpg'">
                                    <span class="fw-bold small"><?php echo $nama_user_login; ?></span>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end border-0 shadow-lg mt-2 p-3" style="width: 220px;">
                                    <li><a class="dropdown-item rounded py-2" href="member_profil.php"><i class="fas fa-user-cog me-2 text-secondary"></i> Profil Saya</a></li>
                                    <?php if($_SESSION['level'] == 'admin' || $_SESSION['level'] == 'editor') { ?>
                                        <li><a class="dropdown-item rounded py-2" href="admin/index.php"><i class="fas fa-tachometer-alt me-2 text-primary"></i> Dashboard Admin</a></li>
                                    <?php } ?>
                                    <li><hr class="dropdown-divider"></li>
                                    <li>
                                        <a class="dropdown-item rounded py-2 text-danger fw-bold" href="logout.php" onclick="confirmLogout(event)">
                                            <i class="fas fa-sign-out-alt me-2"></i> Keluar
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        <?php } else { ?>
                            <div class="d-flex gap-2">
                                <a href="login.php" class="btn btn-custom-login shadow-sm py-1 px-3" style="font-size: 0.8rem;">Masuk</a>
                                <a href="register.php" class="btn btn-outline-dark btn-sm rounded-pill px-3 fw-bold py-1" style="font-size: 0.8rem;">Daftar</a>
                            </div>
                        <?php } ?>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container-fluid p-0 anim-fade">
        <div class="breaking-news-bar">
            <div class="breaking-label"><i class="fas fa-bolt me-2"></i>BREAKING NEWS</div>
            <div class="ticker-text">
                <marquee scrollamount="6" onmouseover="this.stop();" onmouseout="this.start();">
                    <?php $t=mysqli_query($koneksi,"SELECT judul,id_berita FROM tb_berita ORDER BY id_berita DESC LIMIT 5"); while($r=mysqli_fetch_array($t)){ echo '<span class="ticker-item"><a href="detail.php?id='.$r['id_berita'].'">'.htmlspecialchars($r['judul']).'</a></span>'; } ?>
                </marquee>
            </div>
        </div>
    </div>

    <div class="container" style="padding-top: 40px; min-height: 80vh;">
        <div class="row">
            <div class="col-lg-8">
                <p class="text-muted small mb-4 d-flex align-items-center anim-fade"><span class="badge bg-light text-dark border me-2">TODAY</span> <?php echo tgl_indo(date('Y-m-d')); ?></p>
                <?php if($search_msg != ""): ?><div class="alert alert-light border shadow-sm mb-5 text-center anim-fade"><?php echo $search_msg; ?></div><?php endif; ?>
                
                <?php
                $q = mysqli_query($koneksi, "SELECT tb_berita.*, tb_user.username, tb_kategori.kategori FROM tb_berita LEFT JOIN tb_user ON tb_berita.id_user = tb_user.id_user LEFT JOIN tb_kategori ON tb_berita.id_kategori = tb_kategori.id_kategori $where ORDER BY id_berita DESC");
                
                if(mysqli_num_rows($q)>0){ 
                    $delay = 0; 
                    while($d=mysqli_fetch_array($q)){ 
                        $delay += 0.1;
                ?>
                <div class="card-news card-anim" style="animation-delay: <?php echo $delay; ?>s;">
                    <div class="row g-0 align-items-center">
                        <div class="col-md-5"><div class="img-wrapper"><a href="detail.php?id=<?php echo $d['id_berita']; ?>"><img src="assets/uploads/<?php echo $d['gambar']; ?>" class="news-img" onerror="this.src='https://via.placeholder.com/300x200'"></a></div></div>
                        <div class="col-md-7"><div class="card-body"><span class="news-category"><?php echo $d['kategori']; ?></span><a href="detail.php?id=<?php echo $d['id_berita']; ?>" class="news-title"><?php echo htmlspecialchars($d['judul']); ?></a><p class="news-desc"><?php echo substr(strip_tags($d['isi']),0,90); ?>...</p><div class="news-footer"><span><i class="far fa-user me-1"></i> <?php echo $d['username']; ?></span><span class="meta-divider">•</span><span><?php echo tgl_indo($d['tanggal']); ?></span></div></div></div>
                    </div>
                </div>
                <?php }} else { echo "<div class='text-center py-5 text-muted'><h5>Belum ada berita.</h5></div>"; } ?>
            </div>

            <div class="col-lg-4 ps-lg-5">
                <div class="sidebar-profile card-anim" style="animation-delay: 0.5s;">
                    <div class="profile-cover"></div>
                    <img src="assets/images/profil.jpg" class="profile-thumb" alt="Nandito" onerror="this.src='https://via.placeholder.com/100?text=User'">
                    <div class="profile-info">
                        <h4 class="profile-name">Nandito</h4>
                        <div class="badge-role"><i class="fas fa-crown me-1"></i> Editor in Chief</div>
                        
                        <div class="social-links-profile">
                            <a href="#" class="social-btn" title="Instagram"><i class="fab fa-instagram"></i></a>
                            <a href="#" class="social-btn" title="Twitter"><i class="fab fa-twitter"></i></a>
                            <a href="#" class="social-btn" title="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
                            <a href="about.php" class="social-btn bg-dark text-white border-dark" title="About"><i class="fas fa-user"></i></a>
                        </div>
                    </div>
                </div>
                <div class="sidebar-box card-anim" style="animation-delay: 0.7s;">
                    <h5 class="sidebar-title">Trending Topic</h5>
                    <?php $k=mysqli_query($koneksi,"SELECT * FROM tb_kategori"); while($r=mysqli_fetch_array($k)){ echo '<a href="index.php?kategori='.$r['id_kategori'].'" class="cat-item"><span><i class="fas fa-hashtag me-2 text-danger"></i> '.$r['kategori'].'</span></a>'; } ?>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalReward" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 rounded-4 shadow-lg">
                <div class="modal-header border-0">
                    <h5 class="modal-title fw-bold"><i class="fas fa-gift text-danger me-2"></i> Reward Center</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="text-center mb-4">
                        <h1 class="display-4 fw-bold text-danger mb-0"><?php echo $sisa_poin; ?></h1>
                        <p class="text-muted small">Poin Anda Saat Ini</p>
                    </div>
                    <form method="POST">
                        <div class="row g-3">
                            <div class="col-4"><div class="reward-card-modal" onclick="document.getElementById('btn-klaim-1').click()"><i class="fas fa-mobile-alt fa-2x text-primary mb-2"></i><div class="small fw-bold">Pulsa 10rb</div><div class="text-danger fw-bold small mt-1">100 Poin</div><button type="submit" name="klaim_reward" id="btn-klaim-1" class="d-none" onclick="return confirm('Tukar 100 Poin?')"><input type="hidden" name="nama_hadiah" value="Pulsa 10rb"><input type="hidden" name="harga_poin" value="100"></button></div></div>
                            <div class="col-4"><div class="reward-card-modal" onclick="document.getElementById('btn-klaim-2').click()"><i class="fas fa-ticket-alt fa-2x text-warning mb-2"></i><div class="small fw-bold">Voucher</div><div class="text-danger fw-bold small mt-1">200 Poin</div><button type="submit" name="klaim_reward" id="btn-klaim-2" class="d-none" onclick="return confirm('Tukar 200 Poin?')"><input type="hidden" name="nama_hadiah" value="Voucher"><input type="hidden" name="harga_poin" value="200"></button></div></div>
                            <div class="col-4"><div class="reward-card-modal" onclick="document.getElementById('btn-klaim-3').click()"><i class="fas fa-tshirt fa-2x text-success mb-2"></i><div class="small fw-bold">Kaos</div><div class="text-danger fw-bold small mt-1">500 Poin</div><button type="submit" name="klaim_reward" id="btn-klaim-3" class="d-none" onclick="return confirm('Tukar 500 Poin?')"><input type="hidden" name="nama_hadiah" value="Kaos"><input type="hidden" name="harga_poin" value="500"></button></div></div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <footer>
        <div class="container">
            <div class="row">
                <div class="col-lg-5 mb-4">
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

                <div class="col-lg-3 mb-4 ms-auto">
                    <h5>Eksplorasi</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="index.php"><i class="fas fa-angle-right me-2"></i>Beranda</a></li>
                        <li class="mb-2"><a href="about.php"><i class="fas fa-angle-right me-2"></i>Tentang Kami</a></li>
                        <li class="mb-2"><a href="#"><i class="fas fa-angle-right me-2"></i>Redaksi</a></li>
                        <li class="mb-2"><a href="#"><i class="fas fa-angle-right me-2"></i>Karir</a></li>
                        <li class="mb-2"><a href="#"><i class="fas fa-angle-right me-2"></i>Iklan & Kerjasama</a></li>
                    </ul>
                </div>

                <div class="col-lg-3 mb-4">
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
        function hidePreloader() { var preloader = document.getElementById('preloader'); if(preloader){ preloader.style.opacity = '0'; setTimeout(function() { preloader.style.display = 'none'; }, 500); } }
        window.addEventListener('load', function() { hidePreloader(); });
        setTimeout(function() { hidePreloader(); }, 1500);
        
        let mybutton = document.getElementById("btn-back-to-top");
        window.onscroll = function () { if (document.body.scrollTop > 20 || document.documentElement.scrollTop > 20) mybutton.style.display = "block"; else mybutton.style.display = "none"; };
        mybutton.addEventListener("click", function(){ document.body.scrollTop = 0; document.documentElement.scrollTop = 0; });

        <?php if ($alert_reward == "success") { ?> Swal.fire({ icon: 'success', title: 'Berhasil!', text: 'Hadiah berhasil diklaim!', confirmButtonColor: '#dc3545' }); <?php } elseif ($alert_reward == "error") { ?> Swal.fire({ icon: 'error', title: 'Gagal!', text: 'Poin Anda tidak cukup!', confirmButtonColor: '#dc3545' }); <?php } ?>

        // SCRIPT KONFIRMASI LOGOUT USER
        function confirmLogout(event) {
            event.preventDefault(); // Stop dulu
            var urlToRedirect = event.currentTarget.getAttribute('href'); 
            Swal.fire({
                title: 'Yakin mau keluar?',
                text: "Sesi Anda akan diakhiri.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc3545',
                cancelButtonColor: '#858796',
                confirmButtonText: 'Ya, Keluar!',
                cancelButtonText: 'Batal',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = urlToRedirect; // Lanjut logout
                }
            })
        }
    </script>
</body>
</html>