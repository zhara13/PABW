<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TrashPoint - Solusi Sampah Pintar</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <style>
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
        /* Logo: Memastikan logo brand berwarna hijau dan tebal */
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
        /* 2. HERO SECTION STYLING */
        /* ---------------------------------- */
        .bg-gradient-trash {
            background-color: white; 
            background-image: radial-gradient(at 10% 10%, #e6ffe6 0%, transparent 50%),
                              radial-gradient(at 90% 90%, #f0fff0 0%, transparent 50%);
            background-size: 100% 100%;
            padding: 120px 0 80px 0;
            margin-bottom: 50px;
        }
        .hero-title { font-size: 3.5rem; font-weight: 800; color: var(--text-dark); letter-spacing: -1px; }
        .hero-tagline { font-size: 1.25rem; color: var(--text-secondary-color); }
        
        /* Style Konsisten */
        .btn-success { background-color: var(--green-primary) !important; border-color: var(--green-primary) !important; }
        .btn-outline-success { color: var(--green-primary); border-color: var(--green-primary); } /* Untuk Login */
        .btn-outline-secondary { color: var(--text-secondary-color); border-color: var(--text-secondary-color); }
        .text-success { color: var(--green-primary) !important; }
        
        /* 3. FEATURE CARD STYLING */
        .feature-box { 
            border-left: 5px solid var(--green-primary); 
            padding: 25px;
            border-radius: 8px;
            background-color: white;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease; 
            cursor: pointer;
            height: 100%;
        }
        .feature-box:hover { 
            transform: translateY(-5px); 
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1); 
        }
        .feature-box:active {
            transform: scale(0.99); 
        }

        /* 4. NEWS CARD STYLING */
        .news-section { background-color: var(--green-light-bg); padding: 60px 0; }
        .news-card { 
            border: none;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
            cursor: pointer;
            height: 100%;
        }
        .news-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 15px rgba(0, 0, 0, 0.1);
        }
        .news-date {
            font-size: 0.85rem;
            color: var(--text-secondary-color);
            margin-bottom: 10px;
            display: block; 
        }
    </style>
</head>
<body>
    
    <nav class="navbar navbar-standard navbar-expand-lg navbar-light bg-light fixed-top">
        <div class="container">
            <a class="navbar-brand text-success fw-bold" href="{{ route('landing') }}"><i class="fas fa-trash-alt me-2"></i> TrashPoint</a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav mx-auto">
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="{{ route('landing') }}">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('fitur') }}">Fitur</a>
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
    <header class="bg-gradient-trash text-center">
        <div class="container py-5">
            <h1 class="hero-title mb-4">TrashPoint: Solusi Tempat Sampah Pintar</h1>
            
            <p class="hero-tagline mb-5">Gabung dengan kami untuk <strong>mengurangi emisi karbon</strong> dan menciptakan pengelolaan sampah kota yang <strong>efisien</strong> dan <strong>cerdas</strong>.</p>
            
            <a href="{{ route('register') }}" class="btn btn-success btn-lg me-3">Mulai Sekarang</a>
            
            <a href="{{ route('fitur') }}" class="btn btn-outline-secondary btn-lg">Lihat Fitur</a>
        </div>
    </header>

    <section id="fitur" class="container py-5">
        <h2 class="text-center mb-5 fw-bold">Membuat pengelolaan sampah menjadi sangat mudah</h2>
        
        <div class="row text-center" id="feature-container"> 
            
            <div class="col-md-4 mb-4"> 
                <a href="{{ route('fitur') }}" class="text-decoration-none text-dark d-block">
                    <div class="feature-box">
                        <h3 class="text-success mb-3"><i class="fas fa-chart-line me-2"></i> Pemantauan Real-time</h3>
                        <p>Pantau kapasitas tempat sampah secara <strong>real-time untuk mendukung pengambilan keputusan yang cepat dan pengelolaan sampah yang optimal.</p>
                    </div>
                </a>
            </div>
            
            <div class="col-md-4 mb-4">
                <a href="{{ route('fitur') }}" class="text-decoration-none text-dark d-block">
                    <div class="feature-box">
                        <h3 class="text-success mb-3"><i class="fas fa-gift me-2"></i> Sistem Poin Berhadiah</h3>
                        <p>Setiap aktivitas pembuangan sampah akan menghasilkan poin yang dapat ditukarkan dengan berbagai hadiah menarik.</p>
                    </div>
                </a>
            </div>
            
            <div class="col-md-4 mb-4">
                <a href="{{ route('fitur') }}" class="text-decoration-none text-dark d-block">
                    <div class="feature-box">
                        <h3 class="text-success mb-3"><i class="fas fa-route me-2"></i> Optimasi Rute Pengangkutan Sampah</h3>
                        <p>Optimasi rute pengangkutan dilakukan berbasis data kapasitas tempat sampah untuk meminimalkan jarak tempuh, konsumsi bahan bakar, dan emisi karbon.</p>
                    </div>
                </a>
            </div>
        </div>
        
        <div class="text-center mt-4">
            <a href="{{ route('fitur') }}" class="btn btn-outline-success">Lihat Semua Detail Fitur</a>
        </div>
    </section>

    <section id="berita" class="news-section">
        <div class="container">
            <h2 class="text-center mb-5 fw-bold text-success">Berita & Inovasi Lingkungan Bekasi</h2>
            <div class="row g-4" id="news-container">
                
                <div class="col-md-4">
                    <a href="#" class="text-decoration-none text-dark d-block">
                        <div class="card news-card p-3">
                            <div class="card-body">
                                <h5 class="card-title fw-bold text-success">Kota Bekasi Meresmikan 50 Unit Smart Bin Baru</h5>
                                <span class="news-date"><i class="far fa-calendar-alt me-1"></i> 10 Desember 2025</span>
                                <p class="card-text">Penambahan unit tempat sampah pintar ini diharapkan mampu mencakup area publik yang lebih luas di wilayah Bekasi Timur dan Selatan.</p>
                            </div>
                        </div>
                    </a>
                </div>

                <div class="col-md-4">
                    <a href="#" class="text-decoration-none text-dark d-block">
                        <div class="card news-card p-3">
                            <div class="card-body">
                                <h5 class="card-title fw-bold text-success">Program Reward Sampah Ditingkatkan Dua Kali Lipat</h5>
                                <span class="news-date"><i class="far fa-calendar-alt me-1"></i> 05 Desember 2025</span>
                                <p class="card-text">Poin reward yang didapatkan pengguna TrashPoint untuk sampah terpilah dilipatgandakan selama satu bulan penuh menyambut hari lingkungan.</p>
                            </div>
                        </div>
                    </a>
                </div>

                <div class="col-md-4">
                    <a href="#" class="text-decoration-none text-dark d-block">
                        <div class="card news-card p-3">
                            <div class="card-body">
                                <h5 class="card-title fw-bold text-success">TrashPoint Mendukung Sekolah Adiwiyata di Bekasi Utara</h5>
                                <span class="news-date"><i class="far fa-calendar-alt me-1"></i> 28 November 2025</span>
                                <p class="card-text">Kami memasang Smart Bin di 5 sekolah Adiwiyata untuk edukasi dini tentang pengelolaan sampah berbasis teknologi kepada siswa.</p>
                            </div>
                        </div>
                    </a>
                </div>

                <div class="col-md-4">
                    <a href="#" class="text-decoration-none text-dark d-block">
                        <div class="card news-card p-3">
                            <div class="card-body">
                                <h5 class="card-title fw-bold text-success">Laporan Triwulan: Efisiensi Rute Mencapai 30%</h5>
                                <span class="news-date"><i class="far fa-calendar-alt me-1"></i> 20 November 2025</span>
                                <p class="card-text">Hasil analisis data menunjukkan pengurangan signifikan pada biaya operasional dan jarak tempuh armada selama kuartal terakhir.</p>
                            </div>
                        </div>
                    </a>
                </div>
                
                <div class="col-md-4">
                    <a href="#" class="text-decoration-none text-dark d-block">
                        <div class="card news-card p-3">
                            <div class="card-body">
                                <h5 class="card-title fw-bold text-success">Kemitraan Baru dengan Bank Sampah Regional</h5>
                                <span class="news-date"><i class="far fa-calendar-alt me-1"></i> 15 November 2025</span>
                                <p class="card-text">TrashPoint menjalin kerjasama strategis dengan Bank Sampah "Hijau Sejahtera" untuk meningkatkan daya serap sampah terpilah.</p>
                            </div>
                        </div>
                    </a>
                </div>
                
                <div class="col-md-4">
                    <a href="#" class="text-decoration-none text-dark d-block">
                        <div class="card news-card p-3">
                            <div class="card-body">
                                <h5 class="card-title fw-bold text-success">Webinar: Masa Depan Pengelolaan Sampah IoT</h5>
                                <span class="news-date"><i class="far fa-calendar-alt me-1"></i> 01 November 2025</span>
                                <p class="card-text">Bergabunglah dalam diskusi kami bersama ahli IT dan Lingkungan tentang peran teknologi dalam pembangunan kota berkelanjutan.</p>
                            </div>
                        </div>
                    </a>
                </div>

            </div>
            
            <div class="text-center mt-5">
                <a href="#" class="btn btn-outline-success btn-lg">Lihat Semua Arsip Berita</a>
            </div>
        </div>
    </section>

    <footer class="bg-dark text-white text-center py-3 mt-5">
        <p>&copy; 2025 TrashPoint. All rights reserved.</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // FUNGSI UNTUK MEMBUAT SEMUA CARD MEMILIKI TINGGI YANG SAMA (EQUAL HEIGHT)
        function setEqualHeight(selector) {
            let elements = document.querySelectorAll(selector);
            let tallest = 0;

            // 1. Reset tinggi
            elements.forEach(el => el.style.minHeight = '0');

            // 2. Cari tinggi terpanjang
            elements.forEach(el => {
                if (el.offsetHeight > tallest) {
                    tallest = el.offsetHeight;
                }
            });

            // 3. Terapkan tinggi terpanjang
            elements.forEach(el => {
                // Tambahkan sedikit padding untuk estetika
                el.style.minHeight = (tallest + 10) + 'px';
            });
        }

        document.addEventListener('DOMContentLoaded', function() {
            // Terapkan Equal Height pada Feature Boxes
            setEqualHeight('#feature-container .feature-box');

            // Terapkan Equal Height pada News Cards
            setEqualHeight('.news-section .news-card');

            // Opsional: Re-calculate saat window di-resize
            window.addEventListener('resize', () => {
                setEqualHeight('#feature-container .feature-box');
                setEqualHeight('.news-section .news-card');
            });
        });
    </script>
</body>
</html>