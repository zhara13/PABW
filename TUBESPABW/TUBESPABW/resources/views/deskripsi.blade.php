<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TrashPoint - Tentang Kami</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <style>
        /* ---------------------------------- */
        /* VARIABEL DAN UMUM */
        /* ---------------------------------- */
        :root {
            --green-primary: #218838;
            --green-light-bg: #e6ffe6; 
            --text-dark: #212529;
            --text-secondary-color: #6c757d;
        }
        /* Tambahan: Memastikan warna hijau custom diterapkan */
        .text-success-custom {
            color: var(--green-primary) !important;
        }

        /* ---------------------------------- */
        /* 1. NAVBAR STANDAR (DIPUSATKAN) */
        /* ---------------------------------- */
        body { padding-top: 60px; } 
        .navbar-custom {
            box-shadow: 0 1px 10px rgba(0, 0, 0, 0.05);
            background-color: white !important; 
        }
        /* Logo: Memastikan logo brand berwarna hijau dan tebal */
        .navbar-brand {
            font-weight: bold !important;
        }

        .navbar-custom .navbar-nav {
            margin-left: auto;
            margin-right: auto;
        }
        .navbar-custom .nav-link { 
            color: var(--text-dark) !important;
            padding: 0 15px; 
            font-weight: 500; 
        }
        .navbar-custom .nav-link.active { 
            font-weight: bold; 
            color: var(--green-primary) !important; 
            border-bottom: 2px solid var(--green-primary); 
        }
        .navbar-custom .nav-link:hover {
            color: var(--green-primary) !important; 
        }
        .btn-success { 
            background-color: var(--green-primary) !important; 
            border-color: var(--green-primary) !important;
            transition: all 0.1s;
        }
        .btn-outline-success { 
            color: #5cb85c; 
            border-color: #5cb85c; 
        }
        .btn-success:active, .btn-lg:active { 
            transform: scale(0.98);
        }
        
        /* ---------------------------------- */
        /* 2. PAGE CONTENT STYLING */
        /* ---------------------------------- */

        /* Header dengan Gradient Penuh Sampai Ujung */
        .header-section {
            background-color: var(--green-light-bg); 
            background: linear-gradient(to bottom, var(--green-light-bg), white 100%); 
            padding-top: 50px;
            padding-bottom: 50px;
        }
        .section-heading {
            font-weight: 800; 
            color: var(--green-primary);
        }

        /* Konsep Inti Kotak */
        .concept-box {
            padding: 15px 20px;
            border-radius: 8px;
            background-color: white;
            min-height: 150px; 
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
        }
        .concept-box h5 {
            font-weight: bold;
            color: var(--text-dark); 
            font-size: 1.15rem;
        }
        .concept-icon {
            font-size: 1.25rem;
            margin-right: 8px;
            color: var(--green-primary);
        }

        /* Mengapa Memilih List (SAMA PERSIS DENGAN image_11cf08.png) */
        .why-us-list ul {
            list-style-type: disc; 
            padding-left: 20px;
        }
        .why-us-list li {
            margin-bottom: 5px;
            font-size: 1rem;
        }
        .why-us-list strong {
             font-weight: 600; 
        }


        .why-us-separator {
            border: 0;
            height: 1px;
            background-image: linear-gradient(to right, rgba(33, 136, 56, 0), rgba(33, 136, 56, 0.75), rgba(33, 136, 56, 0));
            margin: 1.5rem 0;
        }

        /* Visi Misi Kotak dengan Border Kiri & Animasi Klik */
        .vision-mission-box {
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            background-color: white;
            border-left: 5px solid var(--green-primary);
            min-height: 250px;
            transition: all 0.2s ease-in-out;
            cursor: pointer; 
        }
        .vision-mission-box:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.15);
        }
        .vision-mission-box:active {
            transform: scale(0.99);
        }
        .vision-mission-box h5 {
            color: var(--green-primary);
            font-weight: bold;
        }
        .vm-list-icon {
            color: var(--green-primary);
            margin-right: 8px;
        }
        
        /* Tim Pengembang */
        .team-title { margin-top: 0; margin-bottom: 5px; font-weight: bold; }
        .team-role { color: var(--text-secondary-color); font-size: 0.9rem; }
    </style>
</head>
<body>
    
    <nav class="navbar navbar-custom navbar-expand-lg navbar-light fixed-top">
        <div class="container">
            <a class="navbar-brand text-success-custom fw-bold" href="{{ route('landing') }}"><i class="fas fa-trash-alt me-2"></i> TrashPoint</a>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav mx-auto"> 
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('landing') }}">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('fitur') }}">Fitur</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="{{ route('deskripsi') }}">Tentang Kami</a>
                    </li>
                </ul>
            </div>

            <div class="d-flex">
                <a href="{{ route('login') }}" class="btn btn-outline-success me-2">Login</a>
                <a href="{{ route('register') }}" class="btn btn-success">Daftar</a>
            </div>
        </div>
    </nav>
    <section class="header-section">
        <div class="container pb-5">
        
            <h1 class="text-center section-heading mb-3">Mengenal Lebih Dekat TrashPoint</h1>
            <p class="text-center lead mb-5" style="color: #4b4b4b;">Visi kami adalah menciptakan ekosistem pengelolaan sampah yang cerdas, efisien, dan berkelanjutan.</p>
            
            <div class="row justify-content-center">
                <div class="col-md-10">
                    <p class="text-center">TrashPoint didirikan dengan misi untuk mengatasi tantangan pengelolaan sampah perkotaan yang semakin kompleks, terutama di wilayah padat penduduk seperti Bekasi. Kami percaya bahwa teknologi Internet of Things (IoT) adalah kunci untuk mengubah masalah sampah menjadi peluang efisiensi dan partisipasi masyarakat.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="container pt-5 pb-5">

        <h2 class="section-heading mb-4">Konsep Inti Kami</h2>
        
        <div class="row g-4 mb-5">
            <div class="col-md-6">
                <div class="concept-box">
                    <h5><i class="fas fa-microchip concept-icon"></i> Teknologi IoT</h5>
                    <p class="mb-0" style="font-size: 0.95rem;">Setiap unit tempat sampah dilengkapi dengan sensor yang memantau tingkat volume, berat, dan bahkan suhu secara real-time. Data ini menjadi pondasi bagi semua keputusan operasional.</p>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="concept-box">
                    <h5><i class="fas fa-chart-bar concept-icon"></i> Analisis Data Cerdas</h5>
                    <p class="mb-0" style="font-size: 0.95rem;">Data yang terkumpul diolah menggunakan algoritma untuk memprediksi kapan tempat sampah akan penuh dan secara otomatis menyusun rute pengangkutan yang paling optimal.</p>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="concept-box">
                    <h5><i class="fas fa-leaf concept-icon"></i> Dampak Lingkungan</h5>
                    <p class="mb-0" style="font-size: 0.95rem;">Dengan mengoptimalkan rute, kami secara signifikan mengurangi jarak tempuh armada sampah, yang berimplikasi langsung pada penurunan konsumsi bahan bakar dan emisi CO2.</p>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="concept-box">
                    <h5><i class="fas fa-users concept-icon"></i> Partisipasi Masyarakat</h5>
                    <p class="mb-0" style="font-size: 0.95rem;">Sistem gamifikasi (Poin Berhadiah) mendorong warga untuk membuang sampah pada tempatnya dan memilahnya, menciptakan kebiasaan positif dan bertanggung jawab.</p>
                </div>
            </div>
        </div>
        
        <h2 class="section-heading mb-3 mt-5">Mengapa Memilih TrashPoint?</h2>
        <hr class="why-us-separator">

        <div class="row mb-5 why-us-list">
            <div class="col-md-12">
                <ul>
                    <li><strong>**Efisiensi Biaya:**</strong> Mengurangi biaya operasional dan bahan bakar karena pengangkutan sampah hanya dilakukan saat dibutuhkan.</li>
                    <li><strong>**Pengurangan Emisi:**</strong> Kontribusi nyata terhadap pengurangan jejak karbon kota.</li>
                    <li><strong>**Transparansi Data:**</strong> Dashboard real-time memberikan visibilitas penuh terhadap status infrastruktur sampah.</li>
                    <li><strong>**Keterlibatan Warga:**</strong> Meningkatkan kesadaran dan partisipasi warga dalam menjaga kebersihan lingkungan.</li>
                </ul>
            </div>
        </div>
        
        <div class="row g-4 mb-5">
            <div class="col-md-6">
                <div class="vision-mission-box">
                    <h5 class="mb-3"><i class="fas fa-eye vm-list-icon"></i> Visi Kami</h5>
                    <p style="font-size: 0.95rem;">Menjadi pemimpin teknologi pengelolaan sampah berbasis IoT di Indonesia, menciptakan kota cerdas yang bebas dari masalah sampah dan mendukung keberlanjutan lingkungan global, dimulai dari Bekasi.</p>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="vision-mission-box">
                    <h5 class="mb-3"><i class="fas fa-bullseye vm-list-icon"></i> Misi Kami</h5>
                    <ul class="list-unstyled" style="font-size: 0.95rem;">
                        <li class="mb-1"><i class="fas fa-check-circle vm-list-icon"></i> Mengembangkan dan mengimplementasikan Smart Bin yang akurat dan efisien.</li>
                        <li class="mb-1"><i class="fas fa-check-circle vm-list-icon"></i> Mengoptimalkan rute pengangkutan sampah untuk mengurangi biaya dan emisi karbon.</li>
                        <li class="mb-1"><i class="fas fa-check-circle vm-list-icon"></i> Mendorong partisipasi publik melalui sistem *reward* yang menarik.</li>
                        <li class="mb-1"><i class="fas fa-check-circle vm-list-icon"></i> Menyediakan data yang transparan dan *real-time* bagi pemerintah kota.</li>
                    </ul>
                </div>
            </div>
        </div>

        <h2 class="text-center section-heading fw-bold my-5">Tim Pengembang Kami</h2>
        
        <div class="row text-center justify-content-center">
            <div class="col-md-4 mb-4">
                <h4 class="team-title mt-2">Ariq Ahmad Nayaka</h4>
                <p class="team-role">Chief Executive Officer</p>
            </div>
            <div class="col-md-4 mb-4">
                <h4 class="team-title mt-2">Kamilah Dzakiyyah Azzahra</h4>
                <p class="team-role">Chief Technology Officer</p>
            </div>
            <div class="col-md-4 mb-4">
                <h4 class="team-title mt-2">Andi Dela Rezky</h4>
                <p class="team-role">Lead Developer & IoT Specialist</p>
            </div>
        </div>
        
        </section>

    <footer class="bg-dark text-white text-center py-3 mt-5">
        <p>&copy; 2025 TrashPoint. All rights reserved.</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>