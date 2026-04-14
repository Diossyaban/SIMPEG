<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title>Login - E-Office</title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&family=IBM+Plex+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    
    <style>
        :root {
            --merah: #6F0202;
            --emas: #BD9151;
            --biru: #87CEEB;
        }
        
        body {
            font-family: 'IBM Plex Sans', sans-serif;
            min-height: 100vh;
            margin: 0;
            background: #f8fafc;
        }
        
        h1, h2, h3, h4, h5, h6 {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
        
        .login-container {
            display: flex;
            min-height: 100vh;
        }
        
        .login-image {
            flex: 1;
            background: linear-gradient(135deg, var(--merah) 0%, #3d0101 100%);
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 3rem;
            position: relative;
            overflow: hidden;
        }
        
        .login-image::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 100%;
            height: 100%;
            background: radial-gradient(circle, rgba(189, 145, 81, 0.15) 0%, transparent 70%);
        }
        
        .login-image::after {
            content: '';
            position: absolute;
            bottom: -30%;
            left: -30%;
            width: 80%;
            height: 80%;
            background: radial-gradient(circle, rgba(135, 206, 235, 0.1) 0%, transparent 70%);
        }
        
        .login-image-content {
            position: relative;
            z-index: 1;
            text-align: center;
            color: #fff;
        }
        
        .login-logo {
            width: 100px;
            height: 100px;
            background: #fff;
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 2rem;
            box-shadow: 0 10px 40px rgba(0,0,0,0.3);
        }
        
        .login-logo i {
            font-size: 3rem;
            color: var(--merah);
        }
        
        .login-image h1 {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 1rem;
        }
        
        .login-image p {
            font-size: 1.1rem;
            opacity: 0.9;
            max-width: 400px;
        }
        
        .login-form {
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 3rem;
            background: #fff;
            max-width: 500px;
        }

        .login-form-inner {
            width: 100%;
            max-width: 380px;
        }
        
        .login-form h2 {
            color: #111827;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }
        
        .login-form .subtitle {
            color: #6B7280;
            margin-bottom: 2rem;
        }
        
        .form-label {
            font-weight: 500;
            color: #374151;
        }
        
        .form-control {
            padding: 0.75rem 1rem;
            border: 1px solid #D1D5DB;
            border-radius: 0.5rem;
        }
        
        .form-control:focus {
            border-color: var(--biru);
            box-shadow: 0 0 0 3px rgba(135, 206, 235, 0.25);
        }
        
        .btn-login {
            background: var(--merah);
            border: none;
            padding: 0.875rem 1.5rem;
            font-weight: 600;
            border-radius: 0.5rem;
            transition: all 0.2s;
        }
        
        .btn-login:hover {
            background: #5a0101;
            transform: translateY(-1px);
        }
        
        .divider {
            display: flex;
            align-items: center;
            margin: 1.5rem 0;
            color: #9CA3AF;
        }
        
        .divider::before,
        .divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: #E5E7EB;
        }
        
        .divider span {
            padding: 0 1rem;
            font-size: 0.875rem;
        }
        
        .credentials-info {
            background: #F3F4F6;
            border-radius: 0.5rem;
            padding: 1rem;
            font-size: 0.875rem;
        }
        
        .credentials-info strong {
            color: var(--merah);
        }
        
        .alert-danger {
            background: #FEE2E2;
            border: 1px solid #FECACA;
            color: #991B1B;
            border-radius: 0.5rem;
        }
        
        @media (max-width: 768px) {
            .login-container {
                flex-direction: column;
            }
            .login-image {
                min-height: 220px;
                padding: 1.75rem;
            }
            .login-image h1 {
                font-size: 1.5rem;
            }
            .login-form {
                max-width: 100%;
                padding: 1.5rem 1.25rem 2rem;
                align-items: center;
            }
            .login-form-inner {
                max-width: 100%;
            }
            .credentials-info {
                font-size: 0.82rem;
            }
        }

        @media (max-width: 575.98px) {
            .login-image {
                min-height: 180px;
                padding: 1.25rem;
            }
            .login-logo {
                width: 72px;
                height: 72px;
                margin-bottom: 1rem;
            }
            .login-logo i {
                font-size: 2rem;
            }
            .login-image h1 {
                font-size: 1.25rem;
                margin-bottom: 0.5rem;
            }
            .login-image p {
                font-size: 0.95rem;
                margin-bottom: 0;
            }
            .login-form {
                padding: 1.25rem 1rem 1.5rem;
            }
            .login-form h2 {
                font-size: 1.4rem;
            }
        }
    </style>
</head>
<body>
    <div class="login-container">
        <!-- Left Side - Image/Branding -->
        <div class="login-image">
            <div class="login-image-content">
                <div class="login-logo">
                    <i class="bi bi-archive-fill"></i>
                </div>
                <h1>E-Office<br>Kemenko PM</h1>
                <p>Kelola dan arsipkan dokumen dengan mudah, aman, dan terorganisir.</p>
            </div>
        </div>
        
        <!-- Right Side - Login Form -->
        <div class="login-form">
            <div class="login-form-inner">
                <h2>Selamat Datang!</h2>
                <p class="subtitle">Silakan masuk untuk melanjutkan</p>
                
                <?php if($errors->any()): ?>
                <div class="alert alert-danger mb-4">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                    <?php echo e($errors->first()); ?>

                </div>
                <?php endif; ?>
                
                <form method="POST" action="<?php echo e(route('login')); ?>">
                    <?php echo csrf_field(); ?>
                    
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="email" name="email" 
                               value="<?php echo e(old('email')); ?>" placeholder="nama@email.com" required autofocus>
                    </div>
                    
                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" class="form-control" id="password" name="password" 
                               placeholder="Masukkan password" required>
                    </div>
                    
                    <div class="mb-4 form-check">
                        <input type="checkbox" class="form-check-input" id="remember" name="remember">
                        <label class="form-check-label" for="remember">Ingat saya</label>
                    </div>
                    
                    <button type="submit" class="btn btn-login btn-primary w-100">
                        <i class="bi bi-box-arrow-in-right me-2"></i>
                        Masuk
                    </button>
                </form>
                
                <div class="divider">
                    <span>Info Login</span>
                </div>
                
                <div class="credentials-info">
                    <p class="mb-2"><strong>Admin:</strong> admin@arsip.com / password</p>
                    <p class="mb-0"><strong>User:</strong> user@arsip.com / password</p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
<?php /**PATH C:\Users\Dios\Dios\Arsip\resources\views/auth/login.blade.php ENDPATH**/ ?>