<?php
// Start session jika belum dimulai
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Koneksi database
require_once 'config/database.php';

// Mendapatkan halaman yang diminta
$page = isset($_GET['page']) ? $_GET['page'] : 'home';

// Daftar halaman yang diizinkan
$allowed_pages = ['home', 'about', 'contact', 'level', 'studies'];

// Validasi halaman
if (!in_array($page, $allowed_pages)) {
    $page = 'home';
}

// Cek akses untuk halaman yang memerlukan login
$requires_login = ['level', 'studies'];
if (in_array($page, $requires_login) && !isLoggedIn()) {
    $page = 'home';
    $_SESSION['error_message'] = "Silakan login terlebih dahulu untuk mengakses halaman tersebut!";
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <title>Personal Website - <?= ucfirst($page) ?></title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://bootswatch.com/5/slate/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        body {
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%);
            min-height: 100vh;
            padding-top: 20px;
        }
        
        .navbar {
            border-radius: 10px;
            margin-bottom: 20px;
        }
        
        .card {
            border-radius: 12px;
            margin-bottom: 20px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        
        .card-header {
            background: linear-gradient(135deg, #0f3460, #16213e);
            color: white;
            border-radius: 12px 12px 0 0 !important;
        }
        
        .btn-primary {
            background: #0f3460;
            border: none;
        }
        
        .btn-primary:hover {
            background: #1a4a8a;
        }
        
        .table thead {
            background: #0f3460;
            color: white;
        }
        
        .table-responsive {
            max-height: 500px;
            overflow-y: auto;
        }
        
        .session-alert {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 9999;
            min-width: 300px;
            animation: slideIn 0.3s ease;
        }
        
        @keyframes slideIn {
            from {
                transform: translateX(100%);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }
        
        footer {
            margin-top: 30px;
        }
        
        .social-card {
            transition: transform 0.3s;
            cursor: pointer;
        }
        
        .social-card:hover {
            transform: translateY(-5px);
        }
        
        .list-group-item {
            background: transparent;
            border: none;
            padding: 10px 15px;
        }
        
        .list-group-item:hover {
            background: rgba(255,255,255,0.1);
            border-radius: 8px;
        }
    </style>
</head>
<body>

<!-- Session Messages -->
<?php if(isset($_SESSION['success_message'])): ?>
<div class="session-alert">
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="fas fa-check-circle"></i> <?= $_SESSION['success_message'] ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
</div>
<?php unset($_SESSION['success_message']); ?>
<?php endif; ?>

<?php if(isset($_SESSION['error_message'])): ?>
<div class="session-alert">
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="fas fa-exclamation-circle"></i> <?= $_SESSION['error_message'] ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
</div>
<?php unset($_SESSION['error_message']); ?>
<?php endif; ?>

<div class="container">
    <!-- Header -->
    <?php include 'components/header.php'; ?>
    
    <!-- Menu -->
    <?php include 'components/menu.php'; ?>
    
    <!-- Main Content -->
    <div class="row">
        <div class="col-md-3">
            <?php include 'components/sidebar.php'; ?>
        </div>
        <div class="col-md-9">
            <?php
            $page_file = "pages/{$page}.php";
            if (file_exists($page_file)) {
                include $page_file;
            } else {
                include 'pages/home.php';
            }
            ?>
        </div>
    </div>
    
    <!-- Footer -->
    <?php include 'components/footer.php'; ?>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
    setTimeout(() => {
        $('.session-alert').fadeOut(500, function() { $(this).remove(); });
    }, 4000);
    
    const currentPage = '<?= $page ?>';
    $('.nav-link').each(function() {
        if ($(this).attr('href') && $(this).attr('href').includes(`page=${currentPage}`)) {
            $(this).addClass('active');
        }
    });
</script>
</body>
</html>