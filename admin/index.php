<?php
session_start();
include "../config/koneksi.php";

if ($_SESSION['status'] != "login") {
    header("location:../login.php");
}

$id_user_login = $_SESSION['id_user'];
$sql_user_login = mysqli_query($koneksi, "SELECT * FROM tb_user WHERE id_user = '$id_user_login'");
$data_user_login = mysqli_fetch_array($sql_user_login);

$foto_profil = $data_user_login['foto'];
if(empty($foto_profil)){ $foto_profil = "default.jpg"; }

$status_msg = !empty($data_user_login['moto']) ? $data_user_login['moto'] : "Semangat bekerja hari ini! ✨";

$berita   = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM tb_berita"));
$kategori = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM tb_kategori"));
$user     = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM tb_user"));

$label_kat = "";
$data_kat  = "";
$sql_chart = mysqli_query($koneksi, "SELECT k.kategori, COUNT(b.id_berita) as jumlah FROM tb_kategori k LEFT JOIN tb_berita b ON k.id_kategori = b.id_kategori GROUP BY k.kategori");
while ($rc = mysqli_fetch_array($sql_chart)) {
    $label_kat .= "'".$rc['kategori']."',";
    $data_kat  .= $rc['jumlah'].",";
}

date_default_timezone_set('Asia/Jakarta');
$jam = date('H');
if ($jam >= 5 && $jam < 11) { $sapaan = "Selamat Pagi"; $emoji = "☀️"; }
elseif ($jam >= 11 && $jam < 15) { $sapaan = "Selamat Siang"; $emoji = "🌤️"; }
elseif ($jam >= 15 && $jam < 18) { $sapaan = "Selamat Sore"; $emoji = "🌇"; }
else { $sapaan = "Selamat Malam"; $emoji = "🌙"; }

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
    <title>Dashboard Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <style>
        body { background-color: #f3f4f6; font-family: 'Poppins', sans-serif; overflow-x: hidden; }
        .wrapper { display: flex; width: 100%; align-items: stretch; }
        #sidebar { min-width: 260px; max-width: 260px; min-height: 100vh; background: #1e293b; color: #fff; transition: all 0.3s; box-shadow: 4px 0 15px rgba(0,0,0,0.05); z-index: 100; }
        #sidebar .sidebar-header { padding: 25px 20px; background: #0f172a; border-bottom: 1px solid #334155; }
        #sidebar ul.components { padding: 15px 0; }
        #sidebar ul li a { padding: 15px 25px; font-size: 0.95rem; display: flex; align-items: center; color: #94a3b8; text-decoration: none; transition: 0.3s; border-left: 4px solid transparent; }
        #sidebar ul li a:hover, #sidebar ul li a.active { color: #fff; background: #334155; border-left: 4px solid #dc3545; }
        #sidebar ul li a i { margin-right: 15px; width: 20px; text-align: center; font-size: 1.1rem; }
        #content { width: 100%; min-height: 100vh; display: flex; flex-direction: column; }
        .top-navbar { background: #fff; padding: 15px 30px; box-shadow: 0 2px 10px rgba(0,0,0,0.03); display: flex; justify-content: space-between; align-items: center; }
        
        .user-container { position: relative; display: inline-block; }
        .status-bubble {
            visibility: hidden;
            width: 200px;
            background-color: #333;
            color: #fff;
            text-align: center;
            border-radius: 6px;
            padding: 8px 10px;
            position: absolute;
            z-index: 1;
            top: 110%; 
            right: 0;
            opacity: 0;
            transition: opacity 0.3s;
            font-size: 0.8rem;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
        .status-bubble::after {
            content: "";
            position: absolute;
            bottom: 100%;
            right: 20px;
            margin-left: -5px;
            border-width: 5px;
            border-style: solid;
            border-color: transparent transparent #333 transparent;
        }
        .user-container:hover .status-bubble { visibility: visible; opacity: 1; }

        .user-dropdown { cursor: pointer; display: flex; align-items: center; gap: 10px; padding: 5px 15px; border-radius: 50px; transition: 0.3s; }
        .user-dropdown:hover, .user-dropdown[aria-expanded="true"] { background-color: #f8f9fa; }
        
        .card-stat { border: none; border-radius: 15px; color: white; position: relative; overflow: hidden; box-shadow: 0 10px 20px rgba(0,0,0,0.1); transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1); height: 100%; }
        .card-stat:hover { transform: translateY(-5px); box-shadow: 0 15px 30px rgba(0,0,0,0.15); }
        .card-stat .card-body { position: relative; z-index: 2; padding: 25px; }
        .stat-icon { position: absolute; right: 20px; bottom: 20px; font-size: 5rem; opacity: 0.15; z-index: 1; transform: rotate(-15deg); }
        .bg-gradient-red { background: linear-gradient(135deg, #FF416C 0%, #FF4B2B 100%); }
        .bg-gradient-blue { background: linear-gradient(135deg, #36D1DC 0%, #5B86E5 100%); }
        .bg-gradient-green { background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%); }
        .welcome-box { background: white; border-radius: 15px; padding: 30px; box-shadow: 0 5px 15px rgba(0,0,0,0.03); margin-bottom: 30px; border-left: 5px solid #dc3545; display: flex; justify-content: space-between; align-items: center; }
        .clock-widget { text-align: right; }
        .time-display { font-size: 2.2rem; font-weight: 800; color: #333; line-height: 1; letter-spacing: -1px; font-variant-numeric: tabular-nums; }
        .date-display { color: #dc3545; font-weight: 600; font-size: 0.95rem; letter-spacing: 1px; text-transform: uppercase; margin-top: 5px; }
        .chart-container { background: white; border-radius: 15px; padding: 25px; box-shadow: 0 5px 20px rgba(0,0,0,0.05); height: 100%; }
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
            <li><a href="index.php" class="active"><i class="fas fa-th-large"></i> Dashboard</a></li>
            <li><a href="berita/tampil.php"><i class="fas fa-newspaper"></i> Data Berita</a></li>
            <li><a href="kategori/tampil.php"><i class="fas fa-tags"></i> Data Kategori</a></li>
            <li><a href="user/tampil.php"><i class="fas fa-users"></i> Manajemen User</a></li>
            <li class="mt-5 border-top border-secondary pt-3"><a href="../index.php" target="_blank"><i class="fas fa-globe"></i> Lihat Website</a></li>
            <li>
                <a href="logout.php" class="text-danger" onclick="confirmLogout(event)">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </li>
        </ul>
    </nav>

    <div id="content">
        <nav class="top-navbar">
            <h5 class="mb-0 fw-bold text-dark">Dashboard</h5>
            
            <div class="dropdown user-container">
                <div class="user-dropdown" data-bs-toggle="dropdown">
                    <div class="text-end me-2 d-none d-md-block">
                        <span class="d-block fw-bold text-dark lh-1"><?php echo $_SESSION['username']; ?></span>
                        <small class="text-muted text-uppercase" style="font-size: 0.7rem;"><?php echo $_SESSION['level']; ?></small>
                    </div>
                    <img src="../assets/uploads/<?php echo $foto_profil; ?>" 
                         alt="User" class="rounded-circle shadow-sm border border-2 border-white" width="40" height="40" style="object-fit: cover;"
                         onerror="this.src='../assets/images/default.jpg';">
                </div>
                
                <div class="status-bubble">
                    <i class="far fa-comment-dots me-1 text-warning"></i> 
                    "<?php echo $status_msg; ?>"
                </div>

                <ul class="dropdown-menu dropdown-menu-end border-0 shadow mt-2">
                    <li><h6 class="dropdown-header text-muted">Akun Saya</h6></li>
                    <li><a class="dropdown-item py-2" href="profil.php"><i class="fas fa-user-cog me-2 text-primary"></i> Pengaturan Profil</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <a class="dropdown-item py-2 text-danger fw-bold" href="logout.php" onclick="confirmLogout(event)">
                            <i class="fas fa-sign-out-alt me-2"></i> Logout
                        </a>
                    </li>
                </ul>
            </div>
        </nav>

        <div class="container-fluid p-4">
            <div class="welcome-box">
                <div>
                    <h3 class="fw-bold text-dark mb-1"><?php echo $sapaan; ?>, <?php echo $_SESSION['username']; ?>! <?php echo $emoji; ?></h3>
                    
                    <p class="text-muted mb-0">
                        Status: <span class="fst-italic text-dark">"<?php echo $status_msg; ?>"</span>
                    </p>
                </div>
                <div class="clock-widget d-none d-md-block">
                    <div class="time-display" id="clock">00:00:00</div>
                    <div class="date-display"><?php echo tgl_indo(date('Y-m-d')); ?></div>
                </div>
            </div>

            <div class="row mb-4">
                <div class="col-md-4 mb-3">
                    <div class="card card-stat bg-gradient-red">
                        <div class="card-body">
                            <h6 class="text-uppercase mb-2 opacity-75">Total Berita</h6>
                            <h2 class="fw-bold display-5 mb-0"><?php echo $berita; ?></h2>
                            <i class="fas fa-newspaper stat-icon"></i>
                            <a href="berita/tampil.php" class="text-white text-decoration-none mt-4 d-inline-block small border-bottom border-white pb-1">Lihat Detail <i class="fas fa-arrow-right ms-1"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <div class="card card-stat bg-gradient-blue">
                        <div class="card-body">
                            <h6 class="text-uppercase mb-2 opacity-75">Total Kategori</h6>
                            <h2 class="fw-bold display-5 mb-0"><?php echo $kategori; ?></h2>
                            <i class="fas fa-tags stat-icon"></i>
                            <a href="kategori/tampil.php" class="text-white text-decoration-none mt-4 d-inline-block small border-bottom border-white pb-1">Lihat Detail <i class="fas fa-arrow-right ms-1"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <div class="card card-stat bg-gradient-green">
                        <div class="card-body">
                            <h6 class="text-uppercase mb-2 opacity-75">Total User</h6>
                            <h2 class="fw-bold display-5 mb-0"><?php echo $user; ?></h2>
                            <i class="fas fa-users stat-icon"></i>
                            <a href="user/tampil.php" class="text-white text-decoration-none mt-4 d-inline-block small border-bottom border-white pb-1">Lihat Detail <i class="fas fa-arrow-right ms-1"></i></a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-lg-8 mb-4">
                    <div class="chart-container">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h5 class="fw-bold text-dark mb-0"><i class="fas fa-chart-pie text-danger me-2"></i> Statistik Berita per Kategori</h5>
                            <button class="btn btn-sm btn-outline-secondary rounded-pill"><i class="fas fa-sync-alt"></i> Update</button>
                        </div>
                        <canvas id="myChart"></canvas>
                    </div>
                </div>
                <div class="col-lg-4 mb-4">
                    <div class="card border-0 shadow-sm rounded-4 h-100">
                        <div class="card-header bg-white py-3">
                            <h6 class="fw-bold text-dark mb-0"><i class="fas fa-history text-warning me-2"></i> Akses Cepat</h6>
                        </div>
                        <div class="list-group list-group-flush">
                            <a href="berita/tambah.php" class="list-group-item list-group-item-action py-3 border-0 d-flex align-items-center">
                                <div class="bg-light p-2 rounded-circle me-3 text-primary"><i class="fas fa-pen"></i></div>
                                <div><h6 class="mb-0 fw-bold">Tulis Berita</h6><small class="text-muted">Buat artikel baru</small></div>
                            </a>
                            <a href="kategori/tambah.php" class="list-group-item list-group-item-action py-3 border-0 d-flex align-items-center">
                                <div class="bg-light p-2 rounded-circle me-3 text-success"><i class="fas fa-plus"></i></div>
                                <div><h6 class="mb-0 fw-bold">Kategori Baru</h6><small class="text-muted">Tambah topik berita</small></div>
                            </a>
                            <a href="profil.php" class="list-group-item list-group-item-action py-3 border-0 d-flex align-items-center">
                                <div class="bg-light p-2 rounded-circle me-3 text-danger"><i class="fas fa-key"></i></div>
                                <div><h6 class="mb-0 fw-bold">Ganti Password</h6><small class="text-muted">Amankan akun anda</small></div>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    function updateClock() {
        var now = new Date();
        var hours = String(now.getHours()).padStart(2, '0');
        var minutes = String(now.getMinutes()).padStart(2, '0');
        var seconds = String(now.getSeconds()).padStart(2, '0');
        document.getElementById('clock').textContent = hours + ":" + minutes + ":" + seconds;
    }
    setInterval(updateClock, 1000);
    updateClock();

    var ctx = document.getElementById('myChart').getContext('2d');
    var myChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: [<?php echo $label_kat; ?>],
            datasets: [{
                label: 'Jumlah Berita',
                data: [<?php echo $data_kat; ?>],
                backgroundColor: [ 'rgba(255, 99, 132, 0.6)', 'rgba(54, 162, 235, 0.6)', 'rgba(255, 206, 86, 0.6)', 'rgba(75, 192, 192, 0.6)', 'rgba(153, 102, 255, 0.6)' ],
                borderColor: [ 'rgba(255, 99, 132, 1)', 'rgba(54, 162, 235, 1)', 'rgba(255, 206, 86, 1)', 'rgba(75, 192, 192, 1)', 'rgba(153, 102, 255, 1)' ],
                borderWidth: 1,
                borderRadius: 5
            }]
        },
        options: {
            scales: { y: { beginAtZero: true } },
            responsive: true,
            plugins: { legend: { display: false } }
        }
    });

    // SCRIPT KONFIRMASI LOGOUT ADMIN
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