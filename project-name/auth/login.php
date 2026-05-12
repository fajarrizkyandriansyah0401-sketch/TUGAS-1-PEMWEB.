<?php
// Start session jika belum dimulai
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once '../config/database.php';

// Cek apakah sudah login
if (isLoggedIn()) {
    redirect('../index.php');
}

$error = '';
$success = '';

// Koneksi database
$database = new Database();
$db = $database->getConnection();

// Cek dan buat tabel jika diperlukan
try {
    // Cek apakah tabel users ada
    $check = $db->query("SHOW TABLES LIKE 'users'");
    if ($check->rowCount() == 0) {
        // Buat tabel users
        $create_users = "
        CREATE TABLE IF NOT EXISTS `users` (
            `id` INT(11) NOT NULL AUTO_INCREMENT,
            `username` VARCHAR(50) NOT NULL,
            `password` VARCHAR(255) NOT NULL,
            `nama_lengkap` VARCHAR(100) NOT NULL,
            `role` ENUM('admin','user') NOT NULL DEFAULT 'user',
            `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (`id`),
            UNIQUE KEY `username` (`username`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
        
        $db->exec($create_users);
        
        // Insert default user (password: password)
        $hashed_password = password_hash('password', PASSWORD_DEFAULT);
        $insert_admin = "INSERT INTO `users` (`username`, `password`, `nama_lengkap`, `role`) VALUES
                        ('admin', '$hashed_password', 'Administrator', 'admin'),
                        ('user', '$hashed_password', 'John Doe', 'user')";
        
        $db->exec($insert_admin);
        
        $success = "Database berhasil diinisialisasi! Silakan login.";
    }
} catch (PDOException $e) {
    $error = "Error database: " . $e->getMessage();
}

// Proses login
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    
    if (empty($username) || empty($password)) {
        $error = 'Username dan password harus diisi!';
    } else {
        try {
            // Cek di database
            $stmt = $db->prepare("SELECT * FROM users WHERE username = :username LIMIT 1");
            $stmt->execute([':username' => $username]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($user && password_verify($password, $user['password'])) {
                // Set session
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['nama_lengkap'] = $user['nama_lengkap'];
                $_SESSION['role'] = $user['role'];
                $_SESSION['success_message'] = "Selamat datang, " . $user['nama_lengkap'] . "!";
                
                // Redirect ke home
                header("Location: ../index.php");
                exit();
            } else {
                $error = 'Username atau password salah!';
            }
        } catch (PDOException $e) {
            $error = 'Terjadi kesalahan sistem. Silakan coba lagi.';
            error_log("Login error: " . $e->getMessage());
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Personal Website</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://bootswatch.com/5/cyborg/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .login-container {
            width: 100%;
            max-width: 450px;
            padding: 15px;
        }
        
        .login-card {
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            animation: fadeInUp 0.6s ease;
            background: rgba(255, 255, 255, 0.98);
        }
        
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .card-header {
            background: linear-gradient(135deg, #2c3e50, #3498db);
            padding: 30px;
            text-align: center;
            border: none;
        }
        
        .card-header i {
            font-size: 3rem;
            margin-bottom: 10px;
        }
        
        .card-header h4 {
            margin: 0;
            font-weight: bold;
            color: white;
        }
        
        .card-header p {
            margin: 5px 0 0;
            color: rgba(255,255,255,0.8);
            font-size: 0.9rem;
        }
        
        .card-body {
            padding: 30px;
        }
        
        .form-label {
            font-weight: 600;
            margin-bottom: 8px;
            color: #2c3e50;
        }
        
        .input-group-text {
            background: #2c3e50;
            color: white;
            border: none;
            border-radius: 10px 0 0 10px;
        }
        
        .form-control {
            border-radius: 0 10px 10px 0;
            border: 2px solid #e9ecef;
            padding: 12px 15px;
            transition: all 0.3s ease;
        }
        
        .form-control:focus {
            border-color: #3498db;
            box-shadow: 0 0 0 0.2rem rgba(52, 152, 219, 0.25);
            transform: translateY(-2px);
        }
        
        .btn-login {
            background: linear-gradient(135deg, #2c3e50, #3498db);
            border: none;
            padding: 12px;
            font-weight: bold;
            font-size: 1rem;
            border-radius: 10px;
            transition: all 0.3s ease;
        }
        
        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(52, 152, 219, 0.4);
        }
        
        .demo-info {
            background: rgba(52, 152, 219, 0.1);
            border-radius: 10px;
            padding: 12px;
            margin-top: 20px;
        }
        
        .demo-info small {
            display: block;
        }
        
        .alert {
            border-radius: 10px;
            border: none;
            margin-bottom: 20px;
        }
        
        .password-toggle {
            cursor: pointer;
            border-radius: 0 10px 10px 0;
            border: 2px solid #e9ecef;
            border-left: none;
            background: white;
        }
        
        .password-toggle:hover {
            background: #f8f9fa;
        }
        
        @media (max-width: 576px) {
            .login-container {
                padding: 10px;
            }
            .card-body {
                padding: 20px;
            }
            .card-header {
                padding: 20px;
            }
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="card login-card">
            <div class="card-header">
                <i class="fas fa-laptop-code"></i>
                <h4><i class="fas fa-sign-in-alt"></i> Login</h4>
                <p>Silakan login untuk mengakses dashboard</p>
            </div>
            <div class="card-body">
                <?php if($success): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="fas fa-check-circle me-2"></i> <?= htmlspecialchars($success) ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>
                
                <?php if($error): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-circle me-2"></i> <?= htmlspecialchars($error) ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>
                
                <form method="POST" id="loginForm">
                    <div class="mb-3">
                        <label class="form-label">
                            <i class="fas fa-user"></i> Username
                        </label>
                        <div class="input-group">
                            <span class="input-group-text">
                                <i class="fas fa-user"></i>
                            </span>
                            <input type="text" 
                                   name="username" 
                                   id="username"
                                   class="form-control" 
                                   placeholder="Masukkan username" 
                                   value="<?= isset($_POST['username']) ? htmlspecialchars($_POST['username']) : '' ?>"
                                   required 
                                   autofocus>
                        </div>
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label">
                            <i class="fas fa-lock"></i> Password
                        </label>
                        <div class="input-group">
                            <span class="input-group-text">
                                <i class="fas fa-lock"></i>
                            </span>
                            <input type="password" 
                                   name="password" 
                                   id="password" 
                                   class="form-control" 
                                   placeholder="Masukkan password" 
                                   required>
                            <button class="btn password-toggle" type="button" onclick="togglePassword()">
                                <i class="fas fa-eye" id="toggleIcon"></i>
                            </button>
                        </div>
                    </div>
                    
                    <button type="submit" class="btn btn-primary w-100 btn-login">
                        <i class="fas fa-sign-in-alt me-2"></i> Login
                    </button>
                </form>
                
                <div class="demo-info text-center">
                    <small class="text-muted mb-2 d-block">
                        <i class="fas fa-info-circle"></i> Akun Demo
                    </small>
                    <div class="row">
                        <div class="col-6">
                            <small class="text-success">
                                <i class="fas fa-user-shield"></i> <strong>Admin</strong><br>
                                <span class="text-muted">admin / password</span>
                            </small>
                        </div>
                        <div class="col-6">
                            <small class="text-info">
                                <i class="fas fa-user"></i> <strong>User</strong><br>
                                <span class="text-muted">user / password</span>
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script>
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const toggleIcon = document.getElementById('toggleIcon');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                toggleIcon.classList.remove('fa-eye');
                toggleIcon.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                toggleIcon.classList.remove('fa-eye-slash');
                toggleIcon.classList.add('fa-eye');
            }
        }
        
        // Form validation sebelum submit
        document.getElementById('loginForm').addEventListener('submit', function(e) {
            const username = document.getElementById('username').value.trim();
            const password = document.getElementById('password').value;
            
            if (!username) {
                e.preventDefault();
                showError('Username harus diisi!');
                document.getElementById('username').focus();
                return false;
            }
            
            if (!password) {
                e.preventDefault();
                showError('Password harus diisi!');
                document.getElementById('password').focus();
                return false;
            }
        });
        
        function showError(message) {
            // Cek apakah sudah ada alert
            let alertDiv = document.querySelector('.alert-danger');
            if (alertDiv) {
                alertDiv.querySelector('i').nextSibling.textContent = ' ' + message;
                alertDiv.style.display = 'block';
            } else {
                const alertHTML = `
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-circle me-2"></i> ${message}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                `;
                const form = document.getElementById('loginForm');
                form.insertAdjacentHTML('beforebegin', alertHTML);
            }
            
            // Auto hide after 3 seconds
            setTimeout(() => {
                const alerts = document.querySelectorAll('.alert');
                alerts.forEach(alert => {
                    const bsAlert = new bootstrap.Alert(alert);
                    bsAlert.close();
                });
            }, 3000);
        }
        
        // Auto hide alerts
        setTimeout(() => {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(alert => {
                const bsAlert = new bootstrap.Alert(alert);
                setTimeout(() => bsAlert.close(), 5000);
            });
        }, 1000);
        
        // Enter key submit
        document.getElementById('password').addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                document.getElementById('loginForm').submit();
            }
        });
    </script>
</body>
</html>