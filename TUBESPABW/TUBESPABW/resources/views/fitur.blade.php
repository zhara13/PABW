<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TrashPoint - Detail Fitur</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <style>
        /* ---------------------------------- */
        /* VARIABEL DAN UMUM (Konsisten) */
        /* ---------------------------------- */
        :root {
            --green-primary: #218838;
            --green-light-bg: #f8fff8;
            --text-dark: #212529;
            --text-secondary-color: #6c757d;
        }

        /* ---------------------------------- */
        /* 1. NAVBAR STANDAR STYLING (FIXED TOP) */
        /* ---------------------------------- */
        body { padding-top: 60px; } 
        .navbar-standard { 
            box-shadow: 0 1px 10px rgba(0, 0, 0, 0.05);
            background-color: white !important; 
        }
        /* Navbar Links di Tengah */
        .navbar-nav {
            margin-left: auto;
            margin-right: auto;
        }
        .navbar-brand {
             font-weight: bold !important;
        }
        .navbar-standard .nav-link { 
            color: var(--text-dark) !important;
            transition: all 0.2s; 
        }
        .navbar-standard .nav-link.active { 
            font-weight: bold; 
            color: var(--green-primary) !important; 
            border-bottom: 2px solid var(--green-primary);
        }
        .navbar-standard .nav-link:hover {
            color: var(--green-primary) !important; 
        }

        /* ---------------------------------- */
        /* 2. PAGE CONTENT STYLING */
        /* ---------------------------------- */
        .bg-gradient-trash {
            background-color: white; 
            background-image: radial-gradient(at 10% 10%, #e6ffe6 0%, transparent 50%),
                              radial-gradient(at 90% 90%, #f0fff0 0%, transparent 50%);
            background-size: 100% 100%;
        }
        .text-success-custom {
            color: var(--green-primary) !important;
        }
        .feature-detail-box {
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            background-color: white;
            border-left: 5px solid var(--green-primary); 
            min-height: 250px;
            transition: transform 0.3s ease;
        }
        .feature-detail-box:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.15);
        }
        .btn-success { background-color: var(--green-primary) !important; border-color: var(--green-primary) !important; }
    </style>
</head>
<body>
    
    <nav class="navbar navbar-standard navbar-expand-lg navbar-light bg-light fixed-top">
        <div class="container">
            <a class="navbar-brand text-success-custom fw-bold" href="{{ route('landing') }}"><i class="fas fa-trash-alt me-2"></i> TrashPoint</a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav mx-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('landing') }}">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="{{ route('fitur') }}">Fitur</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('deskripsi') }}">Tentang Kami</a>
                    </li>
                </ul>

                <div class="d-flex">
                    <a href="{{ route('login') }}" class="btn btn-outline-success me-2">Login</a>
                    <a href="{{ route('register') }}" class="btn btn-success">Daftar</a>
                </div>
            </div>
        </div>
    </nav>
    <header class="bg-gradient-trash text-center py-5">
        <div class="container">
            <h1 class="text-success-custom fw-bold">Fitur-Fitur Unggulan TrashPoint</h1>
            <p class="lead">Detail mengenai setiap solusi cerdas yang kami tawarkan.</p>
        </div>
    </header>

    <section class="container py-5">
        <div class="row g-4">
            
            <div class="col-md-12">
                <div class="feature-detail-box">
                    <h2 class="text-success-custom mb-3"><i class="fas fa-chart-line feature-icon"></i> Pemantauan Real-time</h2>
                    <p>Sistem ini menggunakan sensor canggih di setiap unit tempat sampah. Data kapasitas, suhu, dan lokasi dikirimkan secara *real-time* ke Dashboard Administrator.</p>
                    <p>Hal ini memungkinkan operator mengetahui status setiap unit tanpa pengecekan fisik, menghemat waktu dan sumber daya, serta mendukung pengambilan keputusan yang cepat dan pengelolaan sampah yang optimal.</p>
                </div>
            </div>
            
            <div class="col-md-12">
                <div class="feature-detail-box">
                    <h2 class="text-success-custom mb-3"><i class="fas fa-gift feature-icon"></i> Sistem Poin Berhadiah</h2>
                    <p>Mendorong partisipasi masyarakat melalui mekanisme *Gamifikasi*. Pengguna memindai QR code saat membuang sampah, mendapatkan poin yang tercatat di akun mereka.</p>
                    <p>Setiap aktivitas pembuangan sampah akan menghasilkan poin yang dapat ditukarkan dengan berbagai hadiah menarik, yang mendukung gaya hidup hijau dan ramah lingkungan.</p>
                </div>
            </div>
            
            <div class="col-md-12">
                <div class="feature-detail-box">
                    <h2 class="text-success-custom mb-3"><i class="fas fa-route feature-icon"></i> Optimasi Rute Pengangkutan Sampah</h2>
                    <p>Menggunakan algoritma pintar untuk menganalisis data kapasitas sampah *real-time*. Rute pengumpulan dibuat dinamis, hanya mengunjungi tempat sampah yang mendekati batas penuh.</p>
                    <p>Ini menghasilkan pengurangan jarak tempuh armada, menghemat biaya operasional, dan menekan emisi CO2, sehingga mencapai efisiensi maksimal dalam pengangkutan sampah.</p>
                </div>
            </div>
            
        </div>
        
        </section>

    <footer class="bg-dark text-white text-center py-3 mt-5">
        <p>&copy; 2025 TrashPoint. All rights reserved.</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>