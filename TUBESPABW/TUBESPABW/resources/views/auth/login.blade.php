<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TrashPoint - Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <style>
        /* (Gaya CSS tetap sama seperti sebelumnya) */
        :root {
            --green-primary: #218838;
            --green-light-bg: #e6ffe6; 
            --text-dark: #212529;
        }
        body {
            background-color: var(--green-light-bg);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }
        .login-container {
            width: 100%;
            max-width: 400px;
            padding: 20px;
        }
        .card-custom {
            border: none;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }
        .text-success-custom {
            color: var(--green-primary) !important;
        }
        .btn-success {
            background-color: var(--green-primary) !important;
            border-color: var(--green-primary) !important;
        }
        .form-control:focus {
            border-color: var(--green-primary);
            box-shadow: 0 0 0 0.25rem rgba(33, 136, 56, 0.25);
        }
        .navbar-brand {
             font-weight: bold !important;
             margin-bottom: 20px;
             display: block;
             text-align: center;
             font-size: 1.5rem;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <a class="navbar-brand text-success-custom" href="{{ route('landing') }}"><i class="fas fa-trash-alt me-2"></i> TrashPoint</a>
        
        <div class="card card-custom">
            <div class="card-body p-4 p-md-5">
                <h4 class="card-title text-center mb-4 fw-bold">Selamat Datang Kembali!</h4>
                <p class="text-center text-muted mb-4" style="font-size: 0.9rem;">Masuk ke Dashboard Pengelolaan Sampah Pintar Anda.</p>
                
                @if (session('status'))
                    <div class="alert alert-warning text-center" role="alert" style="font-size: 0.9rem;">
                        {{ session('status') }}
                    </div>
                @endif
                
                <form action="{{ route('login.post') }}" method="POST">
                    @csrf 
                    
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="email" name="email" placeholder="Masukkan alamat email Anda" required>
                    </div>
                    
                    <div class="mb-4">
                        <label for="password" class="form-label">Kata Sandi</label>
                        <input type="password" class="form-control" id="password" name="password" placeholder="Masukkan kata sandi" required>
                        <div class="text-end mt-2">
                             <a href="#" class="text-success-custom" style="font-size: 0.85rem; text-decoration: none;">Lupa Kata Sandi?</a>
                        </div>
                    </div>
                    
                    <div class="d-grid mb-3">
                        <button type="submit" class="btn btn-success btn-lg">Login</button>
                    </div>
                </form>
                
                <div class="text-center mt-3">
                    <p style="font-size: 0.9rem;">Belum punya akun? <a href="{{ route('register') }}" class="text-success-custom fw-bold" style="text-decoration: none;">Daftar Sekarang</a></p>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>