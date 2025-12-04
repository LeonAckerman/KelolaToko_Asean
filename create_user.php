<?php
// Koneksi database
$host     = "sql100.yzz.me";
$user     = "yzzme_40546422";
$password = "LQfEDcdxBGyS"; 
$db       = "yzzme_40546422_toko_asean";

$koneksi = mysqli_connect($host, $user, $password, $db);

if (!$koneksi) { die("Koneksi gagal: " . mysqli_connect_error()); }


// Jika disubmit
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $name     = $_POST['name'];
    $email    = $_POST['email'];
    $password = $_POST['password'];
    $role     = $_POST['role'];

    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Cek email sudah ada atau belum
    $check_stmt = $koneksi->prepare("SELECT id FROM users WHERE email = ?");
    $check_stmt->bind_param("s", $email);
    $check_stmt->execute();
    $check_result = $check_stmt->get_result();

    if ($check_result->num_rows > 0) {
        $error = "Email sudah digunakan!";
    } else {
        $stmt = $koneksi->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $name, $email, $hashed_password, $role);

        if ($stmt->execute()) { $success = true; }
        else { $error = "Gagal menambah user: " . $stmt->error; }

        $stmt->close();
    }

    $check_stmt->close();
}

$koneksi->close();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create User - Toko Asean</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1rem;
        }

        .container {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            overflow: hidden;
            max-width: 500px;
            width: 100%;
            animation: slideUp 0.5s ease;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 2rem;
            text-align: center;
        }

        .header i {
            font-size: 3rem;
            margin-bottom: 1rem;
        }

        .header h1 {
            font-size: 1.8rem;
            margin-bottom: 0.5rem;
        }

        .body {
            padding: 2rem;
        }

        .alert {
            padding: 0.75rem 1rem;
            border-radius: 8px;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .alert-success {
            background: #d4edda;
            color: #155724;
            border-left: 4px solid #28a745;
        }

        .alert-danger {
            background: #f8d7da;
            color: #721c24;
            border-left: 4px solid #dc3545;
        }

        .success-message {
            text-align: center;
        }

        .success-message i {
            font-size: 4rem;
            color: #28a745;
            margin-bottom: 1rem;
        }

        .success-message h2 {
            color: #155724;
            margin-bottom: 1rem;
        }

        .success-info {
            background: #f8f9fa;
            padding: 1rem;
            border-radius: 8px;
            margin: 1rem 0;
            text-align: left;
        }

        .success-info p {
            margin: 0.5rem 0;
            color: #495057;
        }

        .success-info strong {
            color: #2c3e50;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-label {
            display: block;
            margin-bottom: 0.5rem;
            color: #495057;
            font-weight: 500;
        }

        .form-control {
            width: 100%;
            padding: 0.75rem 1rem;
            border: 2px solid #e9ecef;
            border-radius: 10px;
            font-size: 1rem;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
        }

        select.form-control {
            cursor: pointer;
        }

        .btn {
            width: 100%;
            padding: 0.875rem;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            text-decoration: none;
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.4);
        }

        .btn-secondary {
            background: #6c757d;
            margin-top: 0.5rem;
        }

        .btn-secondary:hover {
            box-shadow: 0 10px 25px rgba(108, 117, 125, 0.4);
        }

        .warning-box {
            background: #fff3cd;
            border-left: 4px solid #ffc107;
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 1.5rem;
        }

        .warning-box p {
            color: #856404;
            margin: 0.5rem 0;
        }

        .warning-box strong {
            color: #856404;
        }

        small {
            display: block;
            margin-top: 0.25rem;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <i class="fas fa-user-plus"></i>
            <h1>Create User</h1>
            <p>Sistem Dashboard Toko Asean</p>
        </div>
        
        <div class="body">
            <?php if (isset($success) && $success): ?>
                <div class="success-message">
                    <i class="fas fa-check-circle"></i>
                    <h2>User Berhasil Dibuat!</h2>
                    <div class="success-info">
                        <p><strong>Nama:</strong> <?php echo htmlspecialchars($name); ?></p>
                        <p><strong>Email:</strong> <?php echo htmlspecialchars($email); ?></p>
                        <p><strong>Password:</strong> <?php echo htmlspecialchars($password); ?></p>
                        <p><strong>Role:</strong> <?php echo htmlspecialchars($role); ?></p>
                    </div>
                    <p style="color: #856404; background: #fff3cd; padding: 1rem; border-radius: 8px; margin: 1rem 0;">
                        <i class="fas fa-exclamation-triangle"></i> <strong>PENTING:</strong> Catat password ini! Setelah login, hapus file create_user.php untuk keamanan.
                    </p>
                    <a href="index.php" class="btn">
                        <i class="fas fa-sign-in-alt"></i>
                        Login Sekarang
                    </a>
                    <button onclick="location.reload()" class="btn btn-secondary">
                        <i class="fas fa-user-plus"></i>
                        Buat User Lagi
                    </button>
                </div>
            <?php else: ?>
                <?php if (isset($error)): ?>
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-circle"></i>
                    <?php echo $error; ?>
                </div>
                <?php endif; ?>

                <div class="warning-box">
                    <p><i class="fas fa-exclamation-triangle"></i> <strong>PERHATIAN:</strong></p>
                    <p>File ini hanya untuk development. <strong>HAPUS</strong> file ini setelah selesai membuat user untuk keamanan!</p>
                </div>
                
                <form method="POST" action="">
                    <div class="form-group">
                        <label class="form-label">Nama Lengkap *</label>
                        <input type="text" name="name" class="form-control" required 
                               placeholder="Contoh: Admin Toko" value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : ''; ?>">
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Email *</label>
                        <input type="email" name="email" class="form-control" required 
                               placeholder="contoh@toko.com" value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Password *</label>
                        <input type="text" name="password" class="form-control" required 
                               placeholder="Minimal 6 karakter" minlength="6">
                        <small style="color: #6c757d; font-size: 0.85rem;">
                            💡 Gunakan password yang mudah diingat untuk testing (contoh: admin123)
                        </small>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Role *</label>
                        <select name="role" class="form-control" required>
                            <option value="admin">Admin</option>
                            <option value="kasir">Kasir</option>
                        </select>
                    </div>
                    
                    <button type="submit" class="btn">
                        <i class="fas fa-save"></i>
                        Buat User
                    </button>
                </form>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>