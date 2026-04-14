<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo $__env->yieldContent('title', 'E-Office'); ?></title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&family=IBM+Plex+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    
    <!-- Chart.js (lazy load via stack) -->
    <?php echo $__env->yieldPushContent('chartjs'); ?>
    
    <style>
        :root {
            --merah: #6F0202;
            --emas: #BD9151;
            --biru: #87CEEB;
            --bg-light: #F9FAFB;
            --text-dark: #111827;
            --text-muted: #4B5563;
            --border-color: #E5E7EB;
        }
        
        * { box-sizing: border-box; }
        
        body {
            font-family: 'IBM Plex Sans', sans-serif;
            background-color: var(--bg-light);
            color: var(--text-dark);
            overflow-x: hidden;
        }

        img,
        svg,
        canvas,
        iframe {
            max-width: 100%;
        }
        
        h1, h2, h3, h4, h5, h6 {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
        
        /* Sidebar */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: 256px;
            height: 100vh;
            background: #fff;
            border-right: 1px solid var(--border-color);
            z-index: 1040;
            overflow-y: auto;
            transition: transform 0.3s ease-in-out;
        }
        
        .sidebar-brand {
            padding: 1.5rem;
            border-bottom: 1px solid var(--border-color);
            background: #fff;
            position: sticky;
            top: 0;
            z-index: 10;
        }
        
        .sidebar-brand h5 {
            color: var(--merah);
            margin: 0;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .sidebar-nav {
            padding: 1rem 0;
        }
        
        .sidebar-section {
            padding: 0.75rem 1.5rem 0.5rem;
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            color: var(--text-muted);
            margin-top: 0.5rem;
            font-weight: 600;
        }
        
        .sidebar-link {
            display: flex;
            align-items: center;
            padding: 0.75rem 1.5rem;
            color: var(--text-muted);
            text-decoration: none;
            transition: all 0.2s;
            position: relative;
        }
        
        .sidebar-link:hover {
            background: var(--bg-light);
            color: var(--merah);
        }
        
        .sidebar-link.active {
            background: rgba(111, 2, 2, 0.05);
            color: var(--merah);
            border-right: 3px solid var(--merah);
            font-weight: 500;
        }
        
        .sidebar-link i {
            margin-right: 0.75rem;
            font-size: 1.1rem;
            width: 20px;
            text-align: center;
        }
        
        .sidebar-link .badge {
            font-size: 0.7rem;
            padding: 0.35em 0.6em;
        }
        
        /* Main Content */
        .main-content {
            margin-left: 256px;
            min-height: 100vh;
            width: calc(100% - 256px);
            padding: 2rem;
            transition: margin-left 0.3s ease-in-out;
        }
        
        /* Cards */
        .card {
            border: 1px solid var(--border-color);
            border-radius: 0.5rem;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
            transition: transform 0.2s, box-shadow 0.2s;
        }
        
        .card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        
        .stat-card {
            border-left: 4px solid var(--merah);
        }
        
        .stat-card.masuk { border-left-color: #10B981; }
        .stat-card.keluar { border-left-color: var(--merah); }
        .stat-card.meeting { border-left-color: var(--biru); }
        
        .stat-number {
            font-size: 2rem;
            font-weight: 700;
            color: var(--text-dark);
            line-height: 1.2;
        }
        
        .stat-label {
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            color: var(--text-muted);
        }
        
        /* Buttons */
        .btn-primary {
            background-color: var(--merah);
            border-color: var(--merah);
        }
        .btn-primary:hover, .btn-primary:focus {
            background-color: #5a0101;
            border-color: #5a0101;
        }
        
        .btn-secondary {
            background-color: var(--emas);
            border-color: var(--emas);
            color: #fff;
        }
        .btn-secondary:hover, .btn-secondary:focus {
            background-color: #a57f45;
            border-color: #a57f45;
        }
        
        /* Badges */
        .badge-masuk {
            background-color: #D1FAE5;
            color: #065F46;
            border: 1px solid #A7F3D0;
        }
        .badge-keluar {
            background-color: rgba(111, 2, 2, 0.1);
            color: var(--merah);
            border: 1px solid rgba(111, 2, 2, 0.2);
        }
        
        /* Table */
        .table thead th {
            background-color: var(--bg-light);
            color: var(--text-muted);
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            border-bottom: 2px solid var(--border-color);
            font-weight: 600;
        }
        .table tbody tr:hover {
            background-color: var(--bg-light);
        }
        .table td, .table th {
            vertical-align: middle;
        }

        .table-responsive {
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }

        .table-responsive .table {
            min-width: 720px;
        }

        .pagination {
            flex-wrap: wrap;
            gap: 0.5rem;
        }

        .pagination .page-item .page-link {
            border-radius: 0.45rem;
        }
        
        /* Forms */
        .form-control:focus,
        .form-select:focus {
            border-color: var(--biru);
            box-shadow: 0 0 0 0.2rem rgba(135, 206, 235, 0.25);
        }
        
        /* User Info */
        .user-info {
            padding: 1rem 1.5rem;
            border-top: 1px solid var(--border-color);
            background: #fff;
            position: sticky;
            bottom: 0;
        }
        
        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: var(--emas);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-weight: 600;
            flex-shrink: 0;
        }
        
        .user-name {
            font-weight: 600;
            font-size: 0.95rem;
        }
        .user-role {
            font-size: 0.8rem;
            color: var(--text-muted);
        }
        
        /* Page Header */
        .page-header {
            margin-bottom: 2rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid var(--border-color);
        }
        .page-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--text-dark);
            margin: 0;
        }

        .page-header .btn,
        .page-header .btn-group,
        .page-header form {
            flex-shrink: 0;
        }

        .card-header {
            gap: 0.75rem;
        }

        .btn-group {
            flex-wrap: wrap;
            gap: 0.35rem;
        }

        .btn-group > .btn,
        .btn-group > form,
        .btn-group > .btn-group {
            border-radius: 0.375rem !important;
        }

        .btn-group > form {
            display: inline-flex;
        }

        .btn-group > .btn:not(:last-child):not(.dropdown-toggle),
        .btn-group > form:not(:last-child) > .btn,
        .btn-group > .btn.dropdown-toggle-split:first-child,
        .btn-group > .btn-group:not(:last-child) > .btn {
            border-top-right-radius: 0.375rem;
            border-bottom-right-radius: 0.375rem;
        }

        .btn-group > .btn:not(:first-child),
        .btn-group > form:not(:first-child) > .btn,
        .btn-group > .btn-group:not(:first-child) > .btn {
            border-top-left-radius: 0.375rem;
            border-bottom-left-radius: 0.375rem;
        }

        .form-control,
        .form-select,
        .input-group,
        .btn,
        .alert {
            max-width: 100%;
        }

        .min-w-0 {
            min-width: 0;
        }
        
        /* Alert */
        .alert {
            border-radius: 0.5rem;
            border-width: 1px;
        }
        .alert-success {
            background-color: #D1FAE5;
            border-color: #A7F3D0;
            color: #065F46;
        }
        .alert-danger {
            background-color: #FEE2E2;
            border-color: #FECACA;
            color: #991B1B;
        }
        
        /* Notification Badge */
        .notif-link {
            position: relative;
            color: var(--text-muted);
            text-decoration: none;
            padding: 0.25rem;
        }
        .notif-link:hover { color: var(--merah); }
        
        .notif-badge {
            position: absolute;
            top: 2px;
            right: 2px;
            background: var(--merah);
            color: #fff;
            font-size: 0.65rem;
            min-width: 16px;
            height: 16px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 0 4px;
            font-weight: 600;
        }
        
        /* Utility */
        .text-truncate-1 {
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }
        
        /* Mobile Toggle Button */
        .mobile-toggle {
            position: fixed;
            top: 1rem;
            left: 1rem;
            z-index: 1030;
            display: none;
        }
        
        /* Overlay for mobile sidebar */
        .sidebar-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0,0,0,0.4);
            z-index: 1035;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s;
        }
        .sidebar-overlay.show {
            opacity: 1;
            visibility: visible;
        }
        
        /* Responsive */
        @media (max-width: 767.98px) {
            .sidebar {
                transform: translateX(-100%);
            }
            .sidebar.show {
                transform: translateX(0);
            }
            .main-content {
                margin-left: 0;
                width: 100%;
                padding: 1rem;
                padding-top: 4rem;
            }
            .mobile-toggle {
                display: block;
            }
            .page-header {
                display: flex;
                flex-direction: column;
                align-items: stretch !important;
                gap: 1rem;
            }
            .page-title {
                font-size: 1.25rem;
            }
            .page-header > * {
                width: 100%;
            }
            .page-header .btn,
            .page-header .btn-group,
            .page-header form,
            .page-header .input-group {
                width: 100%;
            }
            .page-header .btn,
            .page-header .btn-group .btn,
            .page-header form .btn {
                justify-content: center;
            }
            .card,
            .alert {
                border-radius: 0.75rem;
            }
            .card-header,
            .card-body,
            .card-footer {
                padding: 1rem;
            }
            .card-header.d-flex,
            .card-header .d-flex,
            .user-info .d-flex {
                flex-wrap: wrap;
            }
            .stat-number {
                font-size: 1.6rem;
            }
            .table-responsive {
                border-radius: 0.75rem;
            }
            .table-responsive .table {
                min-width: 640px;
            }
            .btn-group {
                width: 100%;
            }
            .btn-group > .btn,
            .btn-group > form {
                flex: 1 1 calc(50% - 0.35rem);
            }
            .btn-group > form > .btn {
                width: 100%;
            }
            .user-info {
                padding: 1rem;
            }
            .sidebar-section {
                padding-left: 1rem;
                padding-right: 1rem;
            }
            .sidebar-link {
                padding-left: 1rem;
                padding-right: 1rem;
            }
            .offcanvas-header {
                border-bottom: 1px solid var(--border-color);
            }
        }

        @media (max-width: 575.98px) {
            .main-content {
                padding-left: 0.85rem;
                padding-right: 0.85rem;
            }
            .page-header {
                margin-bottom: 1.25rem;
                padding-bottom: 0.85rem;
            }
            .card-header,
            .card-body,
            .card-footer {
                padding: 0.9rem;
            }
            .table-responsive .table {
                min-width: 580px;
            }
            .btn-group > .btn,
            .btn-group > form {
                flex-basis: 100%;
            }
            .notif-link {
                margin-left: auto;
            }
        }
        
        /* Print */
        @media print {
            .sidebar, .mobile-toggle, .no-print { display: none !important; }
            .main-content { margin-left: 0; padding: 0; }
        }
    </style>
    
    <?php echo $__env->yieldPushContent('styles'); ?>
</head>
<body>
    <!-- Mobile Toggle Button -->
    <button class="btn btn-outline-secondary mobile-toggle shadow-sm" 
            type="button" 
            id="sidebarToggle"
            aria-label="Toggle sidebar navigation"
            aria-expanded="false"
            aria-controls="sidebar">
        <i class="bi bi-list"></i>
    </button>
    
    <!-- Sidebar Overlay (Mobile) -->
    <div class="sidebar-overlay" id="sidebarOverlay" tabindex="-1"></div>
    
    <!-- Sidebar -->
    <aside class="sidebar d-flex flex-column" id="sidebar" aria-label="Main navigation">
        <div class="sidebar-brand">
            <h5>
                <i class="bi bi-archive-fill" aria-hidden="true"></i>
                <span>E-Office</span>
            </h5>
        </div>
        
        <nav class="sidebar-nav flex-grow-1" role="navigation">
            <a href="<?php echo e(route('dashboard')); ?>" 
               class="sidebar-link <?php echo e(request()->routeIs('dashboard') ? 'active' : ''); ?>"
               aria-current="<?php echo e(request()->routeIs('dashboard') ? 'page' : 'false'); ?>">
                <i class="bi bi-grid-1x2-fill" aria-hidden="true"></i>
                <span>Dashboard</span>
            </a>
            
            <div class="sidebar-section" id="arsip-section">Arsip</div>
            <a href="<?php echo e(route('arsip.index')); ?>" 
               class="sidebar-link <?php echo e(request()->routeIs('arsip.index') ? 'active' : ''); ?>"
               aria-describedby="arsip-section">
                <i class="bi bi-folder-fill" aria-hidden="true"></i>
                <span>Arsip Dokumen</span>
            </a>
            <a href="<?php echo e(route('arsip.create')); ?>" 
               class="sidebar-link <?php echo e(request()->routeIs('arsip.create') ? 'active' : ''); ?>">
                <i class="bi bi-cloud-upload-fill" aria-hidden="true"></i>
                <span>Upload Arsip</span>
            </a>
            
            <div class="sidebar-section" id="meeting-section">Meeting</div>
            <a href="<?php echo e(route('pemesanan-meeting.index')); ?>" 
               class="sidebar-link <?php echo e(request()->routeIs('pemesanan-meeting.index') ? 'active' : ''); ?>"
               aria-describedby="meeting-section">
                <i class="bi bi-calendar-week" aria-hidden="true"></i>
                <span>Jadwal Meeting</span>
            </a>
            <a href="<?php echo e(route('pemesanan-meeting.create')); ?>" 
               class="sidebar-link <?php echo e(request()->routeIs('pemesanan-meeting.create') ? 'active' : ''); ?>">
                <i class="bi bi-calendar-plus" aria-hidden="true"></i>
                <span>Pesan Ruangan</span>
            </a>
            <a href="<?php echo e(route('pemesanan-meeting.riwayat')); ?>" 
               class="sidebar-link <?php echo e(request()->routeIs('pemesanan-meeting.riwayat') ? 'active' : ''); ?>">
                <i class="bi bi-clock-history" aria-hidden="true"></i>
                <span>Riwayat Pemesanan</span>
            </a>
            
            <?php if(auth()->user()?->canApprove()): ?>
            <div class="sidebar-section" id="approval-section">Approval</div>
            <a href="<?php echo e(route('pemesanan-meeting.approval')); ?>" 
               class="sidebar-link <?php echo e(request()->routeIs('pemesanan-meeting.approval') ? 'active' : ''); ?>"
               aria-describedby="approval-section">
                <i class="bi bi-check2-square" aria-hidden="true"></i>
                <span>Persetujuan Meeting</span>
                <?php
                    $pendingCount = \App\Models\PemesananMeeting::where('status', 'pending')->count();
                ?>
                <?php if($pendingCount > 0): ?>
                <span class="badge bg-danger ms-auto" aria-label="<?php echo e($pendingCount); ?> persetujuan menunggu">
                    <?php echo e($pendingCount); ?>

                </span>
                <?php endif; ?>
            </a>
            <?php endif; ?>
            
            <?php if(auth()->user()?->canManageRuangan()): ?>
            <div class="sidebar-section" id="kelola-section">Kelola</div>
            <a href="<?php echo e(route('ruang-meeting.index')); ?>" 
               class="sidebar-link <?php echo e(request()->routeIs('ruang-meeting.*') ? 'active' : ''); ?>"
               aria-describedby="kelola-section">
                <i class="bi bi-door-open-fill" aria-hidden="true"></i>
                <span>Ruang Meeting</span>
            </a>
            <?php endif; ?>
            
            <?php if(auth()->user()?->isAdmin()): ?>
            <a href="<?php echo e(route('users.index')); ?>" 
               class="sidebar-link <?php echo e(request()->routeIs('users.*') ? 'active' : ''); ?>">
                <i class="bi bi-people-fill" aria-hidden="true"></i>
                <span>Kelola User</span>
            </a>
            <?php endif; ?>
        </nav>
        
        <div class="user-info" role="region" aria-label="User information">
            <div class="d-flex align-items-center">
                <div class="user-avatar me-3" aria-hidden="true">
                    <?php echo e(strtoupper(substr(auth()->user()?->name ?? 'U', 0, 1))); ?>

                </div>
                <div class="flex-grow-1 min-w-0">
                    <div class="user-name text-truncate-1"><?php echo e(auth()->user()?->name ?? 'User'); ?></div>
                    <small class="user-role"><?php echo e(ucfirst(auth()->user()?->role ?? 'user')); ?></small>
                </div>
                <a href="<?php echo e(route('notifikasi.index')); ?>" 
                   class="notif-link me-2" 
                   title="Notifikasi" 
                   aria-label="Lihat notifikasi">
                    <i class="bi bi-bell" aria-hidden="true"></i>
                    <?php
                        $unreadNotif = auth()->user()?->unreadNotifications() ?? 0;
                    ?>
                    <?php if($unreadNotif > 0): ?>
                    <span class="notif-badge" aria-label="<?php echo e($unreadNotif); ?> notifikasi belum dibaca">
                        <?php echo e($unreadNotif > 9 ? '9+' : $unreadNotif); ?>

                    </span>
                    <?php endif; ?>
                </a>
                <form action="<?php echo e(route('logout')); ?>" method="POST" class="d-inline">
                    <?php echo csrf_field(); ?>
                    <button type="submit" 
                            class="btn btn-sm btn-link text-danger p-0" 
                            title="Logout" 
                            aria-label="Keluar dari akun">
                        <i class="bi bi-box-arrow-right" aria-hidden="true"></i>
                    </button>
                </form>
            </div>
        </div>
    </aside>
    
    <!-- Main Content -->
    <main class="main-content" id="mainContent" role="main">
        <!-- Flash Messages -->
        <?php if(session('success')): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert" aria-live="polite">
            <i class="bi bi-check-circle-fill me-2" aria-hidden="true"></i>
            <span><?php echo e(session('success')); ?></span>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup notifikasi"></button>
        </div>
        <?php endif; ?>
        
        <?php if(session('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert" aria-live="assertive">
            <i class="bi bi-exclamation-triangle-fill me-2" aria-hidden="true"></i>
            <span><?php echo e(session('error')); ?></span>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup notifikasi"></button>
        </div>
        <?php endif; ?>
        
        <?php if($errors->any()): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert" aria-live="assertive">
            <i class="bi bi-exclamation-octagon-fill me-2" aria-hidden="true"></i>
            <ul class="mb-0 ps-3">
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><?php echo e($error); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup notifikasi"></button>
        </div>
        <?php endif; ?>
        
        <?php echo $__env->yieldContent('content'); ?>
    </main>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Custom JS -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Mobile sidebar toggle
            const sidebar = document.getElementById('sidebar');
            const sidebarToggle = document.getElementById('sidebarToggle');
            const sidebarOverlay = document.getElementById('sidebarOverlay');
            const mainContent = document.getElementById('mainContent');
            
            function toggleSidebar() {
                const isShown = sidebar.classList.toggle('show');
                sidebarOverlay.classList.toggle('show', isShown);
                sidebarToggle.setAttribute('aria-expanded', isShown);
                
                // Prevent body scroll when sidebar is open on mobile
                if (window.innerWidth < 768) {
                    document.body.style.overflow = isShown ? 'hidden' : '';
                }
            }
            
            if (sidebarToggle) {
                sidebarToggle.addEventListener('click', toggleSidebar);
            }
            
            if (sidebarOverlay) {
                sidebarOverlay.addEventListener('click', function() {
                    sidebar.classList.remove('show');
                    sidebarOverlay.classList.remove('show');
                    sidebarToggle.setAttribute('aria-expanded', 'false');
                    document.body.style.overflow = '';
                });
            }
            
            // Close sidebar on escape key
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape' && sidebar?.classList.contains('show')) {
                    sidebar.classList.remove('show');
                    sidebarOverlay?.classList.remove('show');
                    sidebarToggle?.setAttribute('aria-expanded', 'false');
                    document.body.style.overflow = '';
                }
            });
            
            // Auto-hide alerts after 5 seconds
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(function(alert) {
                const timeout = setTimeout(function() {
                    const bsAlert = bootstrap.Alert.getOrCreateInstance(alert);
                    if (bsAlert) bsAlert.close();
                }, 5000);
                
                // Clear timeout if alert is manually closed
                alert.addEventListener('closed.bs.alert', function() {
                    clearTimeout(timeout);
                });
            });
            
            // Handle active sidebar link on click (for SPA-like behavior)
            const sidebarLinks = document.querySelectorAll('.sidebar-link');
            sidebarLinks.forEach(function(link) {
                link.addEventListener('click', function() {
                    // Only manage active state for same-origin links
                    if (this.hostname === window.location.hostname) {
                        sidebarLinks.forEach(l => l.classList.remove('active'));
                        this.classList.add('active');
                        
                        // Update aria-current
                        sidebarLinks.forEach(l => l.removeAttribute('aria-current'));
                        this.setAttribute('aria-current', 'page');
                    }
                });
            });
            
            // Handle window resize - close sidebar if screen becomes large
            let resizeTimeout;
            window.addEventListener('resize', function() {
                clearTimeout(resizeTimeout);
                resizeTimeout = setTimeout(function() {
                    if (window.innerWidth >= 768) {
                        sidebar?.classList.remove('show');
                        sidebarOverlay?.classList.remove('show');
                        sidebarToggle?.setAttribute('aria-expanded', 'false');
                        document.body.style.overflow = '';
                    }
                }, 150);
            });
        });
    </script>
    
    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html><?php /**PATH C:\Users\Dios\Dios\Arsip\resources\views/layouts/app.blade.php ENDPATH**/ ?>