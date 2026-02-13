<?php
session_start();
include "config/koneksi.php";

$alert_type = "";
$alert_message = "";
$redirect_to = "";

if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = md5($_POST['password']);

    // Cek akun di database
    $query = mysqli_query($koneksi, "SELECT * FROM tb_user WHERE username='$username' AND password='$password'");
    $cek = mysqli_num_rows($query);

    if ($cek > 0) {
        $data = mysqli_fetch_assoc($query);
        
        // Cek Status Akun (Aktif/Tidak) - Biar aman
        if($data['status'] != 'aktif'){
             $alert_type = "error";
             $alert_message = "Akun Anda telah dinonaktifkan!";
        } else {
            // SET SESSION (Berlaku untuk semua level)
            $_SESSION['id_user']  = $data['id_user'];
            $_SESSION['username'] = $data['username'];
            $_SESSION['level']    = $data['level'];
            $_SESSION['status']   = 'login'; // Kunci masuk admin

            // --- LOGIKA PEMBAGIAN PINTU ---
            if ($data['level'] == "admin" || $data['level'] == "editor") {
                // Jalur VIP: Masuk ke Admin Panel
                $alert_type = "success";
                $alert_message = "Login Berhasil! Selamat Datang Administrator.";
                $redirect_to = "admin/index.php";
            } else {
                // Jalur Umum: Masuk ke Homepage User
                $alert_type = "success";
                $alert_message = "Selamat Datang Kembali, " . $data['username'] . "! 👋";
                $redirect_to = "index.php";
            }
        }
    } else {
        $alert_type = "error";
        $alert_message = "Username atau Password Salah!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Portal Berita</title>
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

        .left-side {
            background: linear-gradient(135deg, #dc3545, #8a1823);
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
        
        .circle-bg { position: absolute; background: rgba(255,255,255,0.1); border-radius: 50%; }
        .c1 { width: 150px; height: 150px; top: -30px; left: -30px; }
        .c2 { width: 200px; height: 200px; bottom: -50px; right: -50px; }

        .right-side { padding: 40px; display: flex; flex-direction: column; justify-content: center; }

        .form-control {
            background-color: #f8f9fa;
            border: 1px solid #eee;
            padding: 10px 15px 10px 40px;
            border-radius: 8px;
            font-size: 0.9rem;
            height: 42px;
        }
        .form-control:focus { background-color: #fff; border-color: #dc3545; box-shadow: none; }

        .input-wrapper { position: relative; margin-bottom: 15px; }
        .input-group-icon { position: absolute; top: 50%; left: 15px; transform: translateY(-50%); color: #aaa; z-index: 10; font-size: 0.9rem; }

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
        
        .social-btn {
            height: 38px; border-radius: 8px; font-weight: 500;
            display: flex; align-items: center; justify-content: center;
            transition: 0.3s; text-decoration: none; color: #555;
            border: 1px solid #eee; background: white; font-size: 0.85rem;
        }
        .social-btn:hover { background-color: #f8f9fa; transform: translateY(-2px); }
    </style>
</head>
<body>

    <div class="main-card row g-0">
        <div class="col-md-5 left-side d-none d-md-flex">
            <div class="circle-bg c1"></div>
            <div class="circle-bg c2"></div>
            <div style="z-index: 2;">
                <h3 class="fw-bold mb-2">Selamat Datang!</h3>
                <p class="mb-3 opacity-75 small px-2">Satu akun untuk semua akses. Login untuk melanjutkan.</p>
                <div class="btn btn-outline-light btn-sm rounded-pill px-3">Portal Berita v2.0</div>
            </div>
        </div>

        <div class="col-md-7 right-side">
            <div class="text-center mb-3">
                <h4 class="fw-bold text-dark">Login Akun</h4>
                <p class="text-muted small">Silakan masuk dengan akun Anda</p>
            </div>

            <form method="POST">
                <div class="input-wrapper">
                    <i class="fas fa-user input-group-icon"></i>
                    <input type="text" name="username" class="form-control" placeholder="Username" required>
                </div>
                
                <div class="input-wrapper">
                    <i class="fas fa-lock input-group-icon"></i>
                    <input type="password" name="password" class="form-control" placeholder="Password" required>
                </div>

                <div class="d-flex justify-content-between align-items-center mb-3 small">
                    <div class="form-check">
                        <input type="checkbox" class="form-check-input" id="remember">
                        <label class="form-check-label text-muted" for="remember">Ingat Saya</label>
                    </div>
                    <a href="#" onclick="Swal.fire('Lupa Password?', 'Hubungi Admin.', 'info')" class="text-danger fw-bold text-decoration-none">Lupa Password?</a>
                </div>

                <button type="submit" name="login" class="btn btn-primary w-100 mb-3">MASUK SEKARANG</button>

                <div class="text-center mb-3">
                    <span class="text-muted small" style="font-size: 0.75rem;">Atau masuk dengan</span>
                </div>

                <div class="row g-2 mb-3">
                    <div class="col-6">
                        <a href="#" class="social-btn"><img src="https://img.icons8.com/color/48/000000/google-logo.png" width="18" class="me-2"> Google</a>
                    </div>
                    <div class="col-6">
                        <a href="#" class="social-btn"><img src="https://img.icons8.com/color/48/000000/facebook-new.png" width="18" class="me-2"> Facebook</a>
                    </div>
                </div>

                <div class="text-center">
                    <span class="text-muted small">Belum punya akun? <a href="register.php" class="text-danger fw-bold text-decoration-none">Daftar disini</a></span>
                    <div class="mt-2">
                        <a href="index.php" class="text-muted small text-decoration-none" style="font-size: 0.8rem;"><i class="fas fa-arrow-left me-1"></i> Kembali ke Beranda</a>
                    </div>
                </div>
            </form>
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