<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> Choirur Ridwan Portfolio</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="style.css">
</head>
<body id="beranda">

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#beranda">Portofolio</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="#beranda">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link" href="#tentang">Tentang</a></li>
                    <li class="nav-item"><a class="nav-link" href="#kemampuan">Kemampuan</a></li>
                    <li class="nav-item"><a class="nav-link" href="#pengalaman">Pengalaman</a></li>
                    <li class="nav-item"><a class="nav-link" href="#proyek">Proyek</a></li>
                    <li class="nav-item"><a class="nav-link" href="#kontak">Kontak</a></li>
                </ul>
            </div>
        </div>
    </nav>

    
    


    <!-- Tentang -->
    <section id="tentang" class="py-5">
        <div class="container py-5">
            <div class="row align-items-center">
                <div class="col-md-6 mb-4 mb-md-0">
                    <h2 class="fw-bold mb-3">Choirur Ridwan</h2>
                    <div class="header-line mb-4"></div>
                    <p class="text-muted text-justify">
                        Saya adalah mahasiswa yang sedang mendalami dunia pengembangan perangkat lunak, khususnya dalam pembuatan website. Saya sangat tertarik dengan teknologi <i>front-end</i> maupun <i>back-end</i> dan selalu bersemangat untuk mempelajari bahasa pemrograman baru.
                    </p>
                    <p class="text-muted">
                        Fokus utama saya saat ini adalah membangun website yang tidak hanya berfungsi dengan baik, tetapi juga memiliki desain yang menarik dan mudah digunakan oleh pengguna.
                    </p>
                </div>
                <div class="col-md-6 text-center">
                    <img src="./asets/won.jpeg" alt="Tentang Saya" class="img-fluid rounded-4 shadow-sm">
                </div>
            </div>
        </div>
    </section>

    <!-- Kemampuan  -->
    <section id="kemampuan" class="py-5 bg-light">
        <div class="container py-5 text-center">
            <h2 class="fw-bold mb-3">Kemampuan </h2>
            <div class="header-line mx-auto mb-5"></div>
            <div class="row g-4 justify-content-center">
                <div class="col-6 col-md-3">
                    <div class="card border-0 shadow-sm skill-card p-3">
                        <i class="bi bi-filetype-html display-4 text-orange"></i>
                        <h5 class="mt-3">HTML</h5>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="card border-0 shadow-sm skill-card p-3">
                        <i class="bi bi-filetype-css display-4 text-primary"></i>
                        <h5 class="mt-3">CSS</h5>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="card border-0 shadow-sm skill-card p-3">
                        <i class="bi bi-bootstrap-fill display-4 text-purple"></i>
                        <h5 class="mt-3">Bootstrap</h5>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="card border-0 shadow-sm skill-card p-3">
                        <i class="bi bi-filetype-php display-4 text-indigo"></i>
                        <h5 class="mt-3">PHP</h5>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!--  Pendidikan & Pengalaman  -->
    <section id="pengalaman" class="py-5">
        <div class="container py-5">
            <div class="row">
                <!--  Pendidikan -->
                <div class="col-md-6 mb-5 mb-md-0">
                    <h3 class="fw-bold mb-4 d-flex align-items-center"><i class="bi bi-mortarboard-fill text-primary me-2"></i> Pendidikan</h3>
                    
                    <div class="timeline-item pb-4">
                        <div class="d-flex w-100 justify-content-between">
                            <h5 class="mb-1 fw-bold">Universitas Sains Al-Qur'an</h5>
                            <small class="text-primary fw-bold">2024 - Sekarang</small>
                        </div>
                        <h6 class="text-muted mb-2">S1 Teknik Informatika</h6>
                    </div>

                    <div class="timeline-item pb-4">
                        <div class="d-flex w-100 justify-content-between">
                            <h5 class="mb-1 fw-bold">SMK Takhassus Al-Qur'an</h5>
                            <small class="text-primary fw-bold">2021 - 2024</small>
                        </div>
                        <h6 class="text-muted mb-2">Rekasaya Perangkat Lunak</h6>
                    </div>
                </div>

                <!-- Pengalaman -->
                <div class="col-md-6">
                    <h3 class="fw-bold mb-4 d-flex align-items-center"><i class="bi bi-briefcase-fill text-primary me-2"></i> Pengalaman</h3>
                    
                    <div class="timeline-item pb-4">
                        <div class="d-flex w-100 justify-content-between">
                            <h5 class="mb-1 fw-bold">Peserta Pelatihan Komputer</h5>
                            <small class="text-primary fw-bold">2023</small>
                        </div>
                        <h6 class="text-muted mb-2">LPK Dinasty</h6>
                        <p class="text-muted mb-0">Mengikuti pelatihan intensif pengembangan web selama 3 hari mencakup dasar-dasar HTML, CSS, JavaScript atau C# untuk pembuatan aplilkasi desktop manajemen perpustakaan.</p>
                    </div>

                    <div class="timeline-item pb-4">
                        <div class="d-flex w-100 justify-content-between">
                            <h5 class="mb-1 fw-bold">Kelas Belajar Dasar AI</h5>
                            <small class="text-primary fw-bold">2025</small>
                        </div>
                        <h6 class="text-muted mb-2">PT Dicoding Akademi Indonesia</h6>
                        <p class="text-muted mb-0">Mempelajari terkait dasar-dasar Artificial Intelligence dan subbidang AI mencakup Machine Learning serta Deep Learning.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <?php
$proyek_saya = [
    [
        "judul" => "Sistem Penjualan Online",
        "deskripsi" => "Prototipe Aplikasi penjualan online menggunakan figma.",
        "gambar" => "https://images.unsplash.com/photo-1556742049-0cfed4f6a45d?auto=format&fit=crop&w=400&q=80",
        "link" => "https://www.figma.com/proto/JQtPLt8XAiEqq4K9eXv0fE/Melati-Snack?node-id=30-391&p=f&t=jyyZPjJnbar0Xnxh-0&scaling=scale-down&content-scaling=fixed&page-id=0%3A1&starting-point-node-id=30%3A391" // Ganti dengan link proyek asli Anda
    ],
    [
        "judul" => "Desain UI/UX E-Commerce",
        "deskripsi" => "Eksplorasi desain antarmuka pengguna untuk aplikasi toko online.",
        "gambar" => "https://images.unsplash.com/photo-1607082348824-0a96f2a4b9da?auto=format&fit=crop&w=400&q=80",
        "link" => "https://dribbble.com/username-anda"
    ],
    [
        "judul" => "Website Portofolio",
        "deskripsi" => "Website portofolio responsif menggunakan html css.",
        "gambar" => "https://images.unsplash.com/photo-1460925895917-afdab827c52f?auto=format&fit=crop&w=400&q=80",
        "link" => "http://localhost/portofolio/index.php" 
    ]
];
?>

    <!-- Proyek -->
    <section id="proyek" class="py-5 bg-light">
        <div class="container py-5">
            <h2 class="fw-bold text-center mb-3">Proyek Terbaru</h2>
            <div class="header-line mx-auto mb-5"></div>
            
            <div class="row g-4">
                <?php foreach($proyek_saya as $proyek) : ?>
                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm project-card">
                        <img src="<?= $proyek['gambar']; ?>" class="card-img-top" alt="<?= $proyek['judul']; ?>">
                        <div class="card-body">
                            <h5 class="card-title fw-bold"><?= $proyek['judul']; ?></h5>
                            <p class="card-text text-muted"><?= $proyek['deskripsi']; ?></p>
                        </div>
                        <div class="card-footer bg-white border-0 pb-3">
                            <a href="<?= $proyek['link']; ?>" target="_blank" rel="noopener noreferrer" class="btn btn-outline-primary btn-sm w-100 rounded-pill">
                                Detail Proyek <i class="bi bi-box-arrow-up-right ms-1"></i>
                            </a>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Kontak -->
    <section id="kontak" class="py-5 bg-dark text-white">
        <div class="container py-5">
            <h2 class="fw-bold text-center mb-3">Mari Terhubung dengan Saya</h2>
            <div class="header-line mx-auto mb-5 bg-primary"></div>
            
            <div class="row justify-content-center">
                <div class="col-md-8">
                    <form action="" method="POST" class="bg-white p-4 rounded-4 shadow text-dark">
                        <div class="mb-3">
                            <label for="nama" class="form-label">Nama Lengkap</label>
                            <input type="text" class="form-control" id="nama" placeholder="Masukkan nama Anda">
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" placeholder="nama@email.com">
                        </div>
                        <div class="mb-3">
                            <label for="pesan" class="form-label">Pesan</label>
                            <textarea class="form-control" id="pesan" rows="4" placeholder="Tulis pesan Anda di sini..."></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary w-100 rounded-pill">Kirim Pesan</button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-dark text-center text-white py-4 border-top border-secondary">
        <div class="container">
            <div class="mb-3">
                <a href="https://github.com/riidwnnn" class="text-white me-3 fs-4"><i class="bi bi-github"></i></a>
                <a href="https://www.linkedin.com/in/choirur-ridwan-11737b410/" class="text-white me-3 fs-4"><i class="bi bi-linkedin"></i></a>
                <a href="https://www.instagram.com/_____riidwnnn?igsh=dXRrNjh3NWZyNHZ6" class="text-white fs-4"><i class="bi bi-instagram"></i></a>
            </div>
            <p class="mb-0">&copy; <?= date('Y'); ?> Choirur Ridwan Dibuat dengan menggunakan HTML & CSS.</p>
        </div>
    </footer>

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>