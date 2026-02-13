<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tentang Kami - Portal Berita</title>
    <link rel="icon" type="image/x-icon" href="assets/images/favicon.png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    
    <style>
        body { background-color: #f8fafc; font-family: 'Poppins', sans-serif; color: #333; overflow-x: hidden; }

        /* --- NAVBAR GLASSMORPHISM --- */
        .navbar { 
            background-color: rgba(255, 255, 255, 0.9); /* Sedikit lebih solid */
            backdrop-filter: blur(15px);
            box-shadow: 0 4px 30px rgba(0,0,0,0.05); 
            padding: 15px 0; 
            border-bottom: 1px solid rgba(255,255,255,0.5);
        }
        .navbar-brand { font-weight: 800; font-size: 24px; color: #dc3545 !important; letter-spacing: -0.5px; }
        .nav-link { text-transform: uppercase; font-size: 12px; font-weight: 700; color: #64748b !important; letter-spacing: 1px; transition: 0.3s; margin: 0 10px; }
        .nav-link:hover, .nav-link.active { color: #dc3545 !important; }

        /* --- HERO SECTION YANG SUDAH DIPERMAK (BAGIAN INI YANG PENTING) --- */
        .about-header {
            height: 500px; /* Dibuat lebih tinggi biar lega */
            /* Overlay gradasi baru yang lebih premium (Biru gelap ke arah slate) */
            background: linear-gradient(to bottom, rgba(15, 23, 42, 0.8), rgba(30, 41, 59, 0.95)), url('assets/images/header.jpg');
            background-size: cover;
            background-position: center center;
            background-attachment: fixed; /* Efek Parallax */
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            /* Bentuk potongan bawah baru: Gelombang Perisai */
            clip-path: polygon(0 0, 100% 0, 100% 85%, 50% 100%, 0 85%);
        }

        /* FONT JUDUL YANG LEBIH ENAK DILIHAT */
        .about-title {
            font-weight: 900;
            font-size: 4.5rem; /* Ukuran besar */
            letter-spacing: 4px; /* Jarak antar huruf lebar (cinematic look) */
            margin-bottom: 15px;
            text-transform: uppercase;
            /* Gradasi Teks Metalik Putih ke Silver Biru */
            background: linear-gradient(to right, #ffffff 20%, #c4d6e9 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            /* Drop Shadow halus biar teks "pop-up" dari background */
            filter: drop-shadow(0 5px 15px rgba(0,0,0,0.4));
            position: relative;
        }
        
        .about-subtitle { 
            font-size: 1.25rem; 
            color: rgba(255, 255, 255, 0.9); /* Putih agak transparan */
            font-weight: 300; 
            letter-spacing: 1.5px;
            max-width: 600px;
            margin: 0 auto;
            text-shadow: 0 2px 5px rgba(0,0,0,0.5);
        }

        /* --- KARTU PROFIL (Sama seperti kode pertama) --- */
        .profile-card-wrapper { margin-top: -130px; position: relative; z-index: 10; padding-bottom: 50px; }
        .about-card {
            background: rgba(255, 255, 255, 1);
            border-radius: 24px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.2);
            overflow: hidden;
            padding: 70px 50px;
            text-align: center;
            border: 2px solid #fff; /* Border putih biar kontras dengan background */
        }
        
        /* FOTO PROFIL */
        .profile-img-container {
            width: 170px; height: 170px; margin: 0 auto 30px; position: relative;
        }
        .profile-img {
            width: 100%; height: 100%;
            border-radius: 50%;
            object-fit: cover;
            border: 6px solid white;
            box-shadow: 0 10px 30px rgba(220, 53, 69, 0.25);
        }

        /* TEXT STYLING */
        .role-badge {
            background: linear-gradient(45deg, #dc3545, #ff4757); /* Gradasi merah */
            color: white;
            padding: 10px 30px; border-radius: 50px;
            font-weight: 700; font-size: 0.85rem;
            letter-spacing: 2px; text-transform: uppercase;
            display: inline-block; margin-bottom: 35px;
            box-shadow: 0 5px 15px rgba(220, 53, 69, 0.3);
        }
        .bio-text { font-size: 1.05rem; line-height: 1.8; color: #475569; margin-bottom: 50px; max-width: 700px; margin-left: auto; margin-right: auto; }

        /* DATA LIST */
        .data-list { 
            text-align: left; max-width: 520px; margin: 0 auto 50px; 
            background: #fff; padding: 35px; border-radius: 16px; 
            box-shadow: 0 5px 25px rgba(0,0,0,0.05);
            border-left: 4px solid #dc3545; /* Aksen merah di kiri */
        }
        .data-item { display: flex; margin-bottom: 15px; font-size: 1rem; align-items: center; border-bottom: 1px dashed #e2e8f0; padding-bottom: 10px; }
        .data-item:last-child { border-bottom: none; }
        .data-label { width: 150px; font-weight: 700; color: #1e293b; font-size: 0.95rem; text-transform: uppercase; }
        .data-value { flex: 1; color: #64748b; font-weight: 500; }

        /* SOCIAL BUTTONS */
        .social-links { display: flex; justify-content: center; gap: 15px; }
        .social-btn {
            width: 55px; height: 55px;
            border-radius: 50%;
            background: #fff;
            border: 2px solid #f1f5f9;
            display: flex; align-items: center; justify-content: center;
            color: #64748b; font-size: 1.3rem; transition: 0.3s;
        }
        .social-btn:hover { background: #dc3545; color: white; border-color: #dc3545; transform: translateY(-5px); box-shadow: 0 10px 20px rgba(220, 53, 69, 0.3); }

        .btn-back-home {
            background-color: #1e293b; color: white; font-weight: 700; padding: 15px 45px; border-radius: 50px; transition: 0.3s; border: none; letter-spacing: 1px;
        }
        .btn-back-home:hover { background-color: #dc3545; transform: translateY(-3px); box-shadow: 0 10px 25px rgba(220, 53, 69, 0.3); }

        /* --- FOOTER ELEGAN (GELAP) --- */
        footer { 
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%); /* Gradasi gelap premium */
            color: #94a3b8;
            padding: 150px 0 50px;
            margin-top: -100px; /* Tarik ke atas */
            position: relative;
            z-index: -1; 
        }
        
        footer::before {
            content: ''; position: absolute; top: 0; left: 0; right: 0; height: 2px;
            background: linear-gradient(90deg, transparent, rgba(220, 53, 69, 0.5), transparent); /* Garis merah tipis di atas footer */
        }

        .footer-title { color: #fff; font-weight: 800; letter-spacing: 2px; margin-bottom: 15px; font-size: 1.5rem; }
        .footer-title span { color: #dc3545; } /* Titik merah */

        .copyright-text { font-size: 0.85rem; letter-spacing: 1px; text-transform: uppercase; opacity: 0.7; }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg sticky-top animate__animated animate__fadeInDown">
        <div class="container">
            <a class="navbar-brand" href="index.php">
    <i class="fas fa-newspaper me-2"></i>PORTAL<span class="text-dark">BERITA</span></a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="fas fa-bars text-dark"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
                    <li class="nav-item"><a class="nav-link active" href="#">About</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <section class="about-header animate__animated animate__fadeIn">
        <div class="animate__animated animate__zoomIn animate__delay-1s">
            <h1 class="about-title">TENTANG SAYA</h1>
            <p class="about-subtitle">Kenali lebih dekat kreator di balik Portal Berita ini</p>
        </div>
    </section>

    <div class="container profile-card-wrapper">
        <div class="row justify-content-center">
            <div class="col-lg-9">
                <div class="about-card animate__animated animate__fadeInUp animate__delay-1s">
                    
                    <div class="profile-img-container">
                        <img src="assets/images/profil.jpg" class="profile-img" alt="Nandito" onerror="this.src='https://ui-avatars.com/api/?name=Nandito+Gianza&background=dc3545&color=fff&size=200'">
                    </div>
                    
                    <h2 class="fw-bold mb-2 animate__animated animate__fadeInUp animate__delay-2s" style="font-size: 2rem;">Nandito Gianza Agni</h2>
                    <span class="role-badge animate__animated animate__zoomIn animate__delay-2s">Web Developer</span>

                    <p class="bio-text animate__animated animate__fadeInUp animate__delay-2s">
                        Halo! Saya adalah mahasiswa Manajemen Informatika di Politeknik LP3I Jakarta. 
                        Website ini dibuat sebagai wujud dedikasi saya dalam mempelajari pengembangan web modern, 
                        menggabungkan estetika desain dengan fungsionalitas kode yang handal.
                    </p>

                    <div class="data-list animate__animated animate__fadeInUp animate__delay-3s">
                        <div class="data-item">
                            <span class="data-label"><i class="fas fa-id-card me-3 text-danger"></i>NIM</span>
                            <span class="data-value">240444020015</span>
                        </div>
                        <div class="data-item">
                            <span class="data-label"><i class="fas fa-graduation-cap me-3 text-danger"></i>Prodi</span>
                            <span class="data-value">Manajemen Informatika</span>
                        </div>
                        <div class="data-item">
                            <span class="data-label"><i class="fas fa-university me-3 text-danger"></i>Kampus</span>
                            <span class="data-value">Politeknik LP3I Jakarta</span>
                        </div>
                         <div class="data-item">
                            <span class="data-label"><i class="fas fa-map-marker-alt me-3 text-danger"></i>Lokasi</span>
                            <span class="data-value">Jakarta, Indonesia</span>
                        </div>
                    </div>

                    <div class="social-links animate__animated animate__fadeInUp animate__delay-3s">
                        <a href="#" class="social-btn"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="social-btn"><i class="fab fa-linkedin-in"></i></a>
                        <a href="#" class="social-btn"><i class="fab fa-github"></i></a>
                    </div>

                    <div class="mt-5 animate__animated animate__fadeInUp animate__delay-3s">
                        <a href="index.php" class="btn btn-back-home rounded-pill shadow-sm">KEMBALI KE BERANDA</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <footer class="text-center">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-8">
                    <h4 class="footer-title">PORTAL BERITA<span>.</span></h4>
                    <p class="mb-4 small" style="max-width: 500px; margin: 0 auto; line-height: 1.8; opacity: 0.8;">
                        Menyajikan berita terkini dengan akurat, tajam, dan terpercaya. Dibuat dengan dedikasi tinggi untuk pengalaman pembaca yang lebih baik.
                    </p>
                    <small class="copyright-text">&copy; 2025 Nandito Gianza. All Rights Reserved.</small>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>