@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <style>
        /* CSS Tambahan untuk Konsistensi Dashboard */
        :root {
            --trashpoint-soft-green: #38c172;
            --trashpoint-dark-green: #218838;
            --trashpoint-light-green-bg: #f0fff0;
        }

        /* Card Styling (Sinkronisasi dengan Landing Page) */
        .dashboard-card {
            border-left: 5px solid var(--trashpoint-soft-green); 
            background-color: var(--trashpoint-light-green-bg);
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
            cursor: pointer;
            color: #333; 
        }
        .dashboard-card:hover {
            transform: translateY(-5px); 
            box-shadow: 0 8px 15px rgba(0, 0, 0, 0.1);
        }
        
        .card-title {
            color: var(--trashpoint-dark-green);
            font-weight: 600;
        }
        .card-text.display-4 {
            font-weight: 700;
        }

        /* Styling Header Card Umum (tanpa emoji) */
        .card-header-custom {
            background-color: white; 
            border-bottom: 3px solid var(--trashpoint-soft-green); 
            font-weight: bold;
        }
        .card-header-custom i {
             color: var(--trashpoint-dark-green);
        }

        /* Styling Berita */
        .news-item {
            border-bottom: 1px solid #eee;
            padding: 15px 0;
        }
        .news-item:last-child {
            border-bottom: none;
        }
        .news-date {
            font-size: 0.85rem;
            color: #888;
        }
    </style>
    
    <h1 class="mb-4" style="color: var(--trashpoint-dark-green);">Dashboard Operasional</h1>
    
    <p class="lead mb-5">Halo, <strong>{{ Auth::user()->name ?? 'Operator' }}</strong>. Mari bersama-sama jaga lingkungan kita. Dengan buang sampah pada tempatnya, Anda berkontribusi pada kebersihan Kota Bekasi.</p>

    <div class="row">
        
        <div class="col-md-3 mb-4">
            <div class="card dashboard-card" 
                 data-bs-toggle="modal" data-bs-target="#modalTotalBins">
                <div class="card-body">
                    <h5 class="card-title">Total Unit Terdaftar</h5>
                    <p class="card-text display-4">120</p>
                </div>
            </div>
        </div>
        
        <div class="col-md-3 mb-4">
            <div class="card dashboard-card"
                 data-bs-toggle="modal" data-bs-target="#modalCriticalStatus">
                <div class="card-body">
                    <h5 class="card-title text-danger">Unit Kritis (Penuh)</h5>
                    <p class="card-text display-4 text-danger">15</p>
                </div>
            </div>
        </div>
        
        <div class="col-md-3 mb-4">
            <div class="card dashboard-card"
                 data-bs-toggle="modal" data-bs-target="#modalDailyCollection">
                <div class="card-body">
                    <h5 class="card-title">Tingkat Efisiensi Rute</h5>
                    <p class="card-text display-4" style="color: var(--trashpoint-soft-green);">+15%</p>
                </div>
            </div>
        </div>
        
        <div class="col-md-3 mb-4">
            <div class="card dashboard-card"
                 data-bs-toggle="modal" data-bs-target="#modalSensorError">
                <div class="card-body">
                    <h5 class="card-title text-warning">Sensor Error</h5>
                    <p class="card-text display-4 text-warning">2</p>
                </div>
            </div>
        </div>
    </div>
    
    <div class="row mt-4">
        
        <div class="col-md-8">
            <div class="card mb-4 shadow-sm">
                <div class="card-header card-header-custom"><i class="fas fa-map-marker-alt me-2"></i> Peta Lokasi & Status Real-time</div>
                <div class="card-body">
                    <div style="height: 400px; background-color: #f8f9fa; border: 1px dashed #ccc; display: flex; align-items: center; justify-content: center;">
                        Integrasi Peta Interaktif
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card mb-4 shadow-sm">
                <div class="card-header card-header-custom"><i class="fas fa-newspaper me-2"></i> Berita & Informasi Lingkungan Kota Bekasi</div>
                <div class="card-body">
                    
                    <div class="news-item">
                        <h6>Pemerintah Kota Bekasi Resmikan 50 Smart Bin Baru</h6>
                        <p class="news-date">15 Desember 2025</p>
                    </div>
                    
                    <div class="news-item">
                        <h6>Kampanye Pilah Sampah: Poin Reward Meningkat Dua Kali Lipat</h6>
                        <p class="news-date">10 Desember 2025</p>
                    </div>
                    
                    <div class="news-item">
                        <h6>Analisis Data: Area Jatiasih Paling Banyak Kontribusi Sampah Organik</h6>
                        <p class="news-date">5 Desember 2025</p>
                    </div>
                    
                    <a href="#" class="btn btn-sm btn-outline-secondary w-100 mt-2">Lihat Semua Berita</a>
                </div>
            </div>
        </div>
    </div>

    <div class="card mb-4 shadow-sm">
        <div class="card-header card-header-custom"><i class="fas fa-exclamation-triangle me-2"></i> Tempat Sampah Membutuhkan Perhatian</div>
        <div class="card-body">
             <table class="table table-striped">
                <thead>
                    <tr>
                        <th>ID Sampah</th>
                        <th>Lokasi</th>
                        <th>Tingkat Isi</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>TS-001</td>
                        <td>Jl. Sudirman No. 12</td>
                        <td class="text-danger">95%</td>
                        <td>Penuh</td>
                    </tr>
                    <tr>
                        <td>TS-015</td>
                        <td>Taman Kota Barat</td>
                        <td class="text-warning">80%</td>
                        <td>Hampir Penuh</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>


    <div class="modal fade" id="modalTotalBins" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-success-custom">
                    <h5 class="modal-title">Detail: Total Unit Terdaftar</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Total 120 unit adalah jumlah tempat sampah pintar yang aktif dan terhubung dengan jaringan saat ini. Rincian berdasarkan wilayah:</p>
                    <ul>
                        <li>Area Utara: 45 unit</li>
                        <li>Area Selatan: 35 unit</li>
                        <li>Area Timur: 40 unit</li>
                    </ul>
                </div>
                <div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button></div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalCriticalStatus" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title">Detail: Unit Kritis (Penuh)</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Terdapat 15 unit tempat sampah yang mencapai batas kritis (di atas 90% penuh) dan memerlukan pengangkutan segera.</p>
                    <p>Sistem rute otomatis telah menandai lokasi-lokasi ini sebagai prioritas tinggi untuk pengiriman armada berikutnya.</p>
                </div>
                <div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button></div>
            </div>
        </div>
    </div>
    
    <div class="modal fade" id="modalDailyCollection" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-success-custom">
                    <h5 class="modal-title">Detail: Tingkat Efisiensi Rute</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Peningkatan efisiensi sebesar 15% dibandingkan dengan metode pengumpulan berbasis jadwal tetap bulan lalu.</p>
                    <p>Peningkatan ini diperoleh dari penghematan jarak tempuh rata-rata per armada dan optimalisasi waktu pengumpulan.</p>
                </div>
                <div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button></div>
            </div>
        </div>
    </div>
    
    <div class="modal fade" id="modalSensorError" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-warning text-white">
                    <h5 class="modal-title">Detail: Sensor Error</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Terdapat 2 unit yang melaporkan *error* pada sensor pengukur kapasitas. Unit-unit ini memerlukan pemeliharaan.</p>
                    <p>Lokasi yang perlu diperiksa: BIN-401 (Taman Kota) dan BIN-212 (Pasar Utama).</p>
                </div>
                <div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button></div>
            </div>
        </div>
    </div>
    
@endsection