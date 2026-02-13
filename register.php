<?php
include "config/koneksi.php";

$alert_type = "";
$alert_message = "";
$redirect_to = "";

if (isset($_POST['daftar'])) {
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = md5($_POST['password']);
    
    // Cek username
    $cek_user = mysqli_query($koneksi, "SELECT * FROM tb_user WHERE username = '$username'");
    
    if(mysqli_num_rows($cek_user) > 0){
        $alert_type = "warning";
        $alert_message = "Username sudah terpakai, silakan cari yang lain.";
    } else {
        // Query Insert (Sesuaikan dengan kolom database kamu)
        $query = "INSERT INTO tb_user (username, password, level, status, foto, moto, foto_cover) 
                  VALUES ('$username', '$password', 'user', 'aktif', 'default.jpg', 'Member Baru', 'default_cover.jpg')";
                  
        if (mysqli_query($koneksi, $query)) {
            $alert_type = "success";
            $alert_message = "Pendaftaran Berhasil! Silakan Login.";
            $redirect_to = "login.php";
        } else {
            $alert_type = "error";
            $alert_message = "Gagal Daftar: " . mysqli_error($koneksi);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - Portal Berita</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <style>
        body {
            background-color: #e9ecef;
            font-family: 'Poppins', sans-serif;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .main-card {
            background: #fff;
            border-radius: 15px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.08);
            overflow: hidden;
            width: 750px;
            max-width: 90%;
            min-height: 450px;
        }

        .visual-side {
            background: linear-gradient(135deg, #1e293b, #0f172a);
            color: white;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            padding: 30px;
            position: relative;
            overflow: hidden;
        }
        
        .circle-bg { position: absolute; background: rgba(255,255,255,0.05); border-radius: 50%; }
        .c1 { width: 120px; height: 120px; top: -20px; right: -20px; }
        .c2 { width: 180px; height: 180px; bottom: -40px; left: -40px; }

        .form-side { padding: 40px; display: flex; flex-direction: column; justify-content: center; }

        .form-control {
            background-color: #f8f9fa;
            border: 1px solid #eee;
            padding: 10px 15px 10px 40px;
            border-radius: 8px;
            font-size: 0.9rem;
            height: 42px;
        }
        .form-control:focus { background-color: #fff; border-color: #dc3545; box-shadow: none; }

        .input-group-icon { position: absolute; top: 50%; left: 15px; transform: translateY(-50%); color: #aaa; z-index: 10; font-size: 0.9rem; }
        .input-wrapper { position: relative; margin-bottom: 15px; }

        .btn-primary {
            background: linear-gradient(to right, #dc3545, #ff4b2b);
            border: none;
            height: 42px;
            border-radius: 8px;
            font-weight: 600;
            letter-spacing: 0.5px;
            font-size: 0.9rem;
            box-shadow: 0 4px 10px rgba(220, 53, 69, 0.2);
            transition: 0.3s;
        }
        .btn-primary:hover { transform: translateY(-2px); box-shadow: 0 6px 15px rgba(220, 53, 69, 0.3); }
    </style>
</head>
<body>

    <div class="main-card row g-0">
        <div class="col-md-7 form-side">
            <div class="text-center mb-3">
                <h4 class="fw-bold text-dark">Buat Akun Baru</h4>
                <p class="text-muted small">Bergabunglah dengan komunitas kami sekarang</p>
            </div>

            <form method="POST">
                <div class="input-wrapper">
                    <i class="fas fa-user input-group-icon"></i>
                    <input type="text" name="username" class="form-control" placeholder="Buat Username Unik" required>
                </div>
                
                <div class="input-wrapper">
                    <i class="fas fa-lock input-group-icon"></i>
                    <input type="password" name="password" class="form-control" placeholder="Buat Password Kuat" required>
                </div>

                <div class="mb-3 small text-muted text-center" style="font-size: 0.75rem;">
                    Dengan mendaftar, Anda menyetujui <a href="#" class="text-danger text-decoration-none">Syarat & Ketentuan</a> kami.
                </div>

                <button type="submit" name="daftar" class="btn btn-primary w-100 mb-3">DAFTAR SEKARANG</button>

                <div class="text-center">
                    <span class="text-muted small">Sudah punya akun? <a href="login.php" class="text-danger fw-bold text-decoration-none">Login disini</a></span>
                    <div class="mt-2">
                        <a href="index.php" class="text-muted small text-decoration-none" style="font-size: 0.8rem;"><i class="fas fa-arrow-left me-1"></i> Kembali ke Beranda</a>
                    </div>
                </div>
            </form>
        </div>

        <div class="col-md-5 visual-side d-none d-md-flex">
            <div class="circle-bg c1"></div>
            <div class="circle-bg c2"></div>
            <div style="z-index: 2;">
                <h3 class="fw-bold mb-2">Halo, Teman!</h3>
                <p class="mb-3 opacity-75 small px-2">Daftarkan dirimu dan mulai jelajahi berita terbaru dari seluruh dunia.</p>
                <div class="btn btn-outline-light btn-sm rounded-pill px-3">Join Us</div>
            </div>
        </div>
    </div>

    <script>
    <?php if ($alert_type != "") { ?>
        Swal.fire({
            icon: '<?php echo $alert_type; ?>',
            title: '<?php echo ($alert_type == "success") ? "Berhasil!" : "Gagal!"; ?>',
            text: '<?php echo $alert_message; ?>',
            confirmButtonColor: '#dc3545',
            timer: <?php echo ($alert_type == "success") ? 2000 : "null"; ?>,
            showConfirmButton: <?php echo ($alert_type == "success") ? "false" : "true"; ?>
        }).then(() => {
            <?php if ($redirect_to != "") { ?>
                window.location = '<?php echo $redirect_to; ?>';
            <?php } ?>
        });
    <?php } ?>
    </script>

</body>
</html>