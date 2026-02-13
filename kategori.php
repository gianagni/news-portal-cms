<?php
include "config/koneksi.php";

if(isset($_GET['id'])){
    $id_kat = $_GET['id'];
} else {
    header("location:index.php");
}

$query_kat = mysqli_query($koneksi, "SELECT kategori FROM tb_kategori WHERE id_kategori='$id_kat'");
$k_info = mysqli_fetch_array($query_kat);

if(!$k_info){
    header("location:index.php");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kategori: <?php echo $k_info['kategori']; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { background-color: #ffffff; }
        .navbar { background-color: #dc3545; }
        .navbar-brand { font-weight: bold; font-size: 24px; }
        .nav-link { text-transform: uppercase; font-size: 14px; color: white !important; }
        .main-content { min-height: 80vh; padding-top: 30px; }
        
        .card-news { border: 1px solid #ddd; margin-bottom: 20px; border-radius: 5px; overflow: hidden; }
        .news-img { height: 220px; object-fit: cover; width: 100%; }
        .news-title { color: #dc3545; font-weight: bold; text-decoration: none; font-size: 1.2rem; }
        .news-meta { font-size: 0.85rem; color: #6c757d; margin-bottom: 10px; }
        .btn-read { border: 1px solid #dc3545; color: #dc3545; background: white; font-size: 0.9rem; padding: 5px 15px; }
        .btn-read:hover { background: #dc3545; color: white; }

        .sidebar-header { background-color: #dc3545; color: white; padding: 10px 15px; font-weight: bold; border-radius: 5px 5px 0 0; }
        footer { background-color: #212529; color: white; padding: 20px 0; margin-top: 50px; }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="index.php"><i class="fas fa-signal"></i> PORTAL BERITA</a>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
                    <li class="nav-item"><a class="nav-link active" href="#">Kategori: <?php echo $k_info['kategori']; ?></a></li>
                </ul>
                <div class="ms-2">
                    <a href="admin/login.php" class="btn btn-outline-light btn-sm">Login Admin</a>
                </div>
            </div>
        </div>
    </nav>

    <div class="container main-content">
        <div class="row">
            
            <div class="col-md-8">
                <h4 class="mb-4 text-danger border-bottom pb-2">Berita Kategori: <?php echo $k_info['kategori']; ?></h4>

                <?php
                $query = mysqli_query($koneksi, "
                    SELECT tb_berita.*, tb_user.username, tb_kategori.kategori 
                    FROM tb_berita 
                    LEFT JOIN tb_user ON tb_berita.id_user = tb_user.id_user
                    LEFT JOIN tb_kategori ON tb_berita.id_kategori = tb_kategori.id_kategori
                    WHERE tb_berita.id_kategori = '$id_kat'
                    ORDER BY id_berita DESC
                ");
                
                if(mysqli_num_rows($query) > 0){
                    while($d = mysqli_fetch_array($query)){
                ?>
                <div class="card card-news shadow-sm">
                    <div class="row g-0">
                        <div class="col-md-5">
                            <img src="assets/uploads/<?php echo $d['gambar']; ?>" class="news-img">
                        </div>
                        <div class="col-md-7">
                            <div class="card-body">
                                <h5 class="card-title">
                                    <a href="detail.php?id=<?php echo $d['id_berita']; ?>" class="news-title"><?php echo $d['judul']; ?></a>
                                </h5>
                                <div class="news-meta">
                                    <i class="fas fa-user"></i> <?php echo $d['username']; ?> | 
                                    <i class="fas fa-calendar-alt"></i> <?php echo date('d M Y', strtotime($d['tanggal'])); ?>
                                </div>
                                <p class="card-text text-muted"><?php echo substr($d['isi'], 0, 150); ?>...</p>
                                <a href="detail.php?id=<?php echo $d['id_berita']; ?>" class="btn btn-read">Baca Selengkapnya</a>
                            </div>
                        </div>
                    </div>
                </div>
                <?php 
                    } 
                } else {
                    echo "<div class='alert alert-warning'>Belum ada berita di kategori ini.</div>";
                }
                ?>
            </div>

            <div class="col-md-4">
                <div class="mb-3">
                    <div class="sidebar-header">Kategori Lainnya</div>
                    <div class="list-group">
                        <a href="index.php" class="list-group-item list-group-item-action">Semua Berita</a>
                        <?php
                        $side_kat = mysqli_query($koneksi, "SELECT * FROM tb_kategori");
                        while($k = mysqli_fetch_array($side_kat)){
                            $active = ($id_kat == $k['id_kategori']) ? 'active' : '';
                            $style = ($active) ? 'background-color: #dc3545; border-color: #dc3545;' : '';
                            
                            echo '<a href="kategori.php?id='.$k['id_kategori'].'" class="list-group-item list-group-item-action" style="'.$style.'">'.$k['kategori'].'</a>';
                        }
                        ?>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <footer class="text-center">
        <div class="container">
            <small>&copy; 2025 Portal Berita Ujian Akhir</small>
        </div>
    </footer>

</body>
</html>