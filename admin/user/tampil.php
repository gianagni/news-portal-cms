<?php
include "../../config/koneksi.php";
session_start();

if (!isset($_SESSION['status'])) {
    header("location:../login.php");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen User</title>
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
        
        .card-table { border: none; border-radius: 12px; box-shadow: 0 5px 20px rgba(0,0,0,0.05); overflow: hidden; }
        .table thead th { background-color: #f8fafc; border-bottom: 2px solid #e2e8f0; color: #475569; font-weight: 600; text-transform: uppercase; font-size: 0.85rem; padding: 15px; }
        .table tbody td { padding: 15px; vertical-align: middle; color: #334155; border-bottom: 1px solid #f1f5f9; }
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
            <li><a href="../berita/tampil.php"><i class="fas fa-newspaper"></i> Data Berita</a></li>
            <li><a href="../kategori/tampil.php"><i class="fas fa-tags"></i> Data Kategori</a></li>
            <li><a href="tampil.php" class="active"><i class="fas fa-users"></i> Manajemen User</a></li>
            <li class="mt-5 border-top border-secondary pt-3">
                <a href="../../index.php" target="_blank"><i class="fas fa-globe"></i> Lihat Website</a>
            </li>
            <li><a href="../logout.php" class="text-danger"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
        </ul>
    </nav>

    <div id="content">
        <nav class="top-navbar">
            <h5 class="mb-0 fw-bold text-dark">Manajemen User</h5>
            <span class="badge bg-danger rounded-pill px-3 py-2">Admin Area</span>
        </nav>

        <div class="container-fluid p-4">
            <div class="card card-table bg-white">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-primary">Daftar Pengguna</h6>
                    <a href="tambah.php" class="btn btn-primary btn-sm rounded-pill px-3"><i class="fas fa-plus me-1"></i> Tambah User</a>
                </div>
                <div class="card-body p-0">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Username</th>
                                <th>Level</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no=1; 
                            $sql = mysqli_query($koneksi, "SELECT * FROM tb_user");
                            while($d = mysqli_fetch_array($sql)){ 
                                $status_badge = ($d['status'] == 'aktif') ? 'bg-success bg-opacity-10 text-success' : 'bg-danger bg-opacity-10 text-danger';
                                $level_icon   = ($d['level'] == 'admin') ? 'fas fa-crown text-warning' : 'fas fa-user-edit text-info';
                            ?>
                            <tr>
                                <td><?php echo $no++; ?></td>
                                <td class="fw-bold"><?php echo $d['username']; ?></td>
                                <td><i class="<?php echo $level_icon; ?> me-2"></i> <?php echo ucfirst($d['level']); ?></td>
                                <td><span class="badge <?php echo $status_badge; ?> border px-3 py-2"><?php echo ucfirst($d['status']); ?></span></td>
                                <td>
                                    <a href="edit.php?id=<?php echo $d['id_user']; ?>" class="btn btn-warning btn-sm text-white rounded-circle"><i class="fas fa-pen"></i></a>
                                    <a href="hapus.php?id=<?php echo $d['id_user']; ?>" class="btn btn-danger btn-sm rounded-circle" onclick="return confirm('Yakin hapus?')"><i class="fas fa-trash"></i></a>
                                </td>
                            </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>