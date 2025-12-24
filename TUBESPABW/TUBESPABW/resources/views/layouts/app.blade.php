<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TrashPoint - @yield('title')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('build/assets/app-*.css') }}"> 
    <style>
        /* Warna Hijau Soft (SINKRONISASI DENGAN LANDING PAGE) */
        :root {
            --trashpoint-soft-green: #38c172; 
            --trashpoint-light-green-bg: #f0fff0; 
            --trashpoint-dark-green: #218838; 
            --trashpoint-text-color: #333;
        }

        /* ---------------------------------- */
        /* Sidebar Styling & Collapse */
        /* ---------------------------------- */
        .sidebar {
            width: 250px;
            height: 100vh;
            position: fixed; 
            top: 0;
            left: 0;
            background-color: var(--trashpoint-soft-green); 
            color: white;
            padding-top: 20px;
            transition: all 0.3s;
            z-index: 1030;
            overflow-y: auto; 
        }
        .sidebar.collapsed {
            width: 70px;
        }
        .sidebar.collapsed .logo-trashpoint span,
        .sidebar.collapsed .sidebar-text {
            display: none;
        }
        
        .logo-trashpoint {
            font-size: 1.5rem;
            text-align: center;
            margin-bottom: 30px;
            font-weight: bold;
        }

        /* Navigasi Item Styling & Animation */
        .sidebar a {
            color: white;
            text-decoration: none;
            display: flex;
            align-items: center;
            padding: 15px 15px;
            font-weight: 500;
            transition: background-color 0.2s, transform 0.1s;
        }
        .sidebar a i {
            width: 30px;
            text-align: center;
        }
        .sidebar a:hover {
            background-color: var(--trashpoint-dark-green);
        }
        .sidebar a:active {
            transform: scale(0.98); 
        }
        
        /* Logout Container */
        #logoutContainer {
            margin-top: auto;
            padding: 20px 15px;
        }
        .sidebar.collapsed #expandedLogout { display: none; }
        .sidebar:not(.collapsed) #collapsedLogout { display: none; }
        .sidebar.collapsed #collapsedLogout { 
            display: block;
            text-align: center;
        }

        /* ---------------------------------- */
        /* Logout Button Styling Custom */
        /* ---------------------------------- */
        #logoutContainer .btn-trashpoint-logout {
            /* Warna Dasar Hijau Sesuai Tema */
            background-color: var(--trashpoint-dark-green) !important; 
            border-color: var(--trashpoint-dark-green) !important;
            color: white; 
        }
        #logoutContainer .btn-trashpoint-logout:hover {
            /* Merah saat hover */
            background-color: #dc3545 !important; /* Bootstrap Red */
            border-color: #dc3545 !important;
        }
        #logoutContainer .btn-trashpoint-logout:active {
             /* Merah terang saat ditekan */
            background-color: #c82333 !important; 
            border-color: #c82333 !important;
            transform: scale(0.98); 
        }
        .sidebar.collapsed #collapsedLogout .btn-trashpoint-logout {
            background-color: var(--trashpoint-dark-green) !important;
            border-color: var(--trashpoint-dark-green) !important;
            width: 40px; 
            height: 40px;
            border-radius: 50%;
        }
        .sidebar.collapsed #collapsedLogout .btn-trashpoint-logout:hover {
            background-color: #dc3545 !important; 
            border-color: #dc3545 !important;
        }
        
        /* ---------------------------------- */
        /* Main Content Styling */
        /* ---------------------------------- */
        .main-content {
            margin-left: 250px; 
            padding: 20px;
            transition: all 0.3s;
            min-height: 100vh; 
            background-color: #f8f9fa;
        }
        .main-content.content-expanded {
            margin-left: 70px; 
        }
        
        /* Sidebar Toggle Button */
        .sidebar-toggle {
            position: absolute;
            top: 15px;
            right: -15px;
            background-color: var(--trashpoint-soft-green);
            border: none;
            border-radius: 50%;
            width: 30px;
            height: 30px;
            color: white;
            box-shadow: 0 0 5px rgba(0, 0, 0, 0.3);
            z-index: 1031;
        }
        
        /* Styling untuk Header Modal agar konsisten */
        .modal-header.bg-success-custom {
            background-color: var(--trashpoint-dark-green) !important;
            color: white;
        }
        .modal .btn-close {
            filter: brightness(0) invert(1);
        }
    </style>
</head>
<body>
    
    <div id="sidebar" class="sidebar d-flex flex-column">
        
        <button id="sidebarToggle" class="sidebar-toggle">
            <i class="fas fa-chevron-left"></i>
        </button>

        <div class="logo-trashpoint">
            <i class="fas fa-trash-alt"></i> 
            <span class="sidebar-text">TrashPoint</span>
        </div>
        
        <div>
            <a href="{{ route('dashboard') }}">
                <i class="fas fa-chart-line"></i> 
                <span class="sidebar-text">Dashboard</span>
            </a>
             <a href="{{ route('laporan') }}">
                <i class="fas fa-file-alt"></i> 
                <span class="sidebar-text">Laporan</span>
            </a>
             <a href="{{ route('pengaturan') }}">
                <i class="fas fa-cogs"></i> 
                <span class="sidebar-text">Pengaturan</span>
            </a>
        </div>

        <div id="logoutContainer" class="mt-auto"> 
            <div id="expandedLogout">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-trashpoint-logout w-100"> 
                        <i class="fas fa-sign-out-alt"></i> <span class="sidebar-text">Logout</span>
                    </button>
                </form>
            </div>
            
            <div id="collapsedLogout" class="text-center">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                     <button type="submit" class="btn btn-trashpoint-logout btn-sm"> 
                        <i class="fas fa-sign-out-alt"></i>
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div id="mainContent" class="main-content">
        @yield('content') 
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const sidebar = document.getElementById('sidebar');
            const mainContent = document.getElementById('mainContent');
            const toggleButton = document.getElementById('sidebarToggle');
            const toggleIcon = toggleButton.querySelector('i');

            function updateSidebarState() {
                const isCollapsed = sidebar.classList.contains('collapsed');
                
                if (isCollapsed) {
                    toggleIcon.classList.replace('fa-chevron-left', 'fa-chevron-right');
                } else {
                    toggleIcon.classList.replace('fa-chevron-right', 'fa-chevron-left');
                }
            }

            toggleButton.addEventListener('click', function () {
                sidebar.classList.toggle('collapsed');
                mainContent.classList.toggle('content-expanded');
                updateSidebarState();
            });
            
            updateSidebarState();
        });
    </script>
</body>
</html>