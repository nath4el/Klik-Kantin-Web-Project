<?php
ob_start();
session_start();
require_once 'db.php';

$error = '';

if (isset($_POST['login'])) {
    $identifier = trim($_POST['identifier']);
    $password = trim($_POST['password']);

    if (empty($identifier) || empty($password)) {
        $error = "Semua field wajib diisi!";
    } else {
        $stmt = $conn->prepare("SELECT id, username, password, role, nama_lengkap FROM users WHERE username = ? OR email = ? OR phone = ? LIMIT 1");
        $stmt->bind_param("sss", $identifier, $identifier, $identifier);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();
            if (password_verify($password, $user['password'])) {
    $_SESSION['user_id']    = $user['id'];        // <--- INI WAJIB ADA!
    $_SESSION['username']   = $user['username'];
    $_SESSION['role']       = $user['role'];
    $_SESSION['nama_lengkap'] = $user['nama_lengkap'] ?? $user['username'];

    // Tambahkan data penting ke session biar tidak error di profile
    $_SESSION['email'] = $user['email'] ?? '';
    $_SESSION['phone'] = $user['phone'] ?? '';

    ob_end_clean();
    if ($user['role'] === 'admin') {
        header("Location: admin/dashboard.php");
    } else {
        header("Location: index.php");
    }
    exit();
}
        } else {
            $error = "Akun tidak ditemukan!";
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Klik Kantin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        :root {
            --orange: #ff8c00;
            --orange-dark: #e67e22;
            --gray: #666;
            --light-gray: #f5f5f5;
            --border: #ddd;
        }
        * { margin:0; padding:0; box-sizing:border-box; font-family:'Segoe UI',Arial,sans-serif; }
        body {
            background: #f4f4f4;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            padding: 20px;
        }
        .container {
            max-width: 500px;
            width: 100%;
            background: white;
            padding: 40px 35px;
            border-radius: 20px;
            box-shadow: 0 15px 40px rgba(0,0,0,0.15);
            text-align: center;
        }
        .header {
            margin-bottom: 35px;
        }
        .logo-container {
            width: 130px;
            height: 130px;
            margin: 0 auto 15px;
            border-radius: 50%;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(255,140,0,0.3);
            background: var(--orange);
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .logo-container img {
            width: 90%;
            height: 90%;
            object-fit: contain;
        }
        .subtitle {
            color: var(--gray);
            font-size: 16px;
            margin-top: 10px;
        }
        .form-group {
            margin-bottom: 25px;
            position: relative;
        }
        label {
            display: block;
            text-align: left;
            margin-bottom: 8px;
            color: #333;
            font-weight: 600;
            font-size: 15px;
        }
        .input-wrapper {
            position: relative;
        }
        input {
            width: 100%;
            padding: 16px 50px 16px 20px;
            border: 2px solid var(--border);
            border-radius: 12px;
            font-size: 16px;
            background: var(--light-gray);
            transition: all 0.3s;
        }
        input:focus {
            outline: none;
            border-color: var(--orange);
            background: white;
            box-shadow: 0 0 0 4px rgba(255,140,0,0.15);
        }
        .icon {
            position: absolute;
            right: 18px;
            top: 50%;
            transform: translateY(-50%);
            color: #999;
            font-size: 18px;
        }
        .toggle-password {
            position: absolute;
            right: 50px;
            top: 50%;
            transform: translateY(-50%);
            color: #999;
            cursor: pointer;
            font-size: 18px;
            z-index: 10;
        }
        .toggle-password:hover { color: var(--orange); }
        button {
            width: 100%;
            padding: 16px;
            background: var(--orange);
            color: white;
            border: none;
            border-radius: 50px;
            font-size: 18px;
            font-weight: 700;
            cursor: pointer;
            transition: 0.3s;
            box-shadow: 0 8px 20px rgba(255,140,0,0.3);
        }
        button:hover {
            background: var(--orange-dark);
            transform: translateY(-3px);
        }
        .alert-error {
            background: #ffebee;
            color: #c62828;
            padding: 15px;
            border-radius: 12px;
            margin: 20px 0;
            font-weight: 500;
        }
        .footer {
            margin-top: 30px;
            color: var(--gray);
            font-size: 15px;
        }
        .footer a {
            color: var(--orange);
            font-weight: 600;
            text-decoration: none;
        }
        .footer a:hover { text-decoration: underline; }

        /* Responsif Mobile */
        @media (max-width: 480px) {
            .container {
                padding: 30px 25px;
            }
            .logo-container {
                width: 100px;
                height: 100px;
            }
            .logo-container img {
                width: 80%;
                height: 80%;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="logo-container">
                <img src="assets/logo-white.png" alt="Klik Kantin Logo">
            </div>
            <div class="subtitle">Aplikasi Rating Makanan di Kantin Kampus</div>
        </div>

        <?php if ($error): ?>
            <div class="alert-error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label for="identifier">Email / No. HP / Username</label>
                <div class="input-wrapper">
                    <input type="text" id="identifier" name="identifier" placeholder="Masukkan username/email/no.hp" required autofocus>
                    <i class="fas fa-user icon"></i>
                </div>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <div class="input-wrapper">
                    <input type="password" id="password" name="password" placeholder="Masukkan password" required>
                    <i class="fas fa-lock icon"></i>
                    <i class="fas fa-eye toggle-password" id="togglePassword"></i>
                </div>
            </div>

            <button type="submit" name="login">Masuk Sekarang</button>
        </form>

        <div class="footer">
            Belum punya akun? <a href="register.php?reset=1">Daftar Sekarang</a>
        </div>
    </div>

    <script>
        const togglePassword = document.getElementById('togglePassword');
        const passwordField = document.getElementById('password');

        togglePassword.addEventListener('click', function () {
            const type = passwordField.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordField.setAttribute('type', type);
            this.classList.toggle('fa-eye');
            this.classList.toggle('fa-eye-slash');
        });
    </script>
</body>
</html>