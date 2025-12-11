<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
require_once 'db.php';

$user_id = $_SESSION['user_id'] ?? null;
if (!$user_id) {
    $stmt = $conn->prepare("SELECT id FROM users WHERE username = ?");
    $stmt->bind_param("s", $_SESSION['username']);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($row = $res->fetch_assoc()) {
        $user_id = $row['id'];
        $_SESSION['user_id'] = $user_id;
    }
    $stmt->close();
}

// Ambil data user
$stmt = $conn->prepare("SELECT username, email, phone, profile_pic FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$stmt->close();

$username = $user['username'] ?? $_SESSION['username'];
$email    = $user['email'] ?? 'Tidak tersedia';
$phone    = $user['phone'] ?? 'Tidak tersedia';

$profile_pic = !empty($user['profile_pic']) 
    ? 'uploads/profile/' . $user['profile_pic'] 
    : 'assets/default-profile.png';

$error = $success = '';

// === UBAH FOTO PROFIL ===
if (isset($_POST['upload_photo']) && !empty($_FILES['profile_pic']['name'])) {
    $target_dir = "uploads/profile/";
    if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);

    $ext = strtolower(pathinfo($_FILES['profile_pic']['name'], PATHINFO_EXTENSION));
    $allowed = ['jpg','jpeg','png','gif'];

    if (!in_array($ext, $allowed)) {
        $error = "Hanya JPG, PNG, GIF yang diizinkan!";
    } elseif ($_FILES['profile_pic']['size'] > 2000000) {
        $error = "Ukuran maksimal 2MB!";
    } else {
        $filename = "profile_{$user_id}_" . time() . ".$ext";
        $target = $target_dir . $filename;

        if (move_uploaded_file($_FILES['profile_pic']['tmp_name'], $target)) {

            if (!empty($user['profile_pic']) && file_exists($target_dir . $user['profile_pic'])) {
                @unlink($target_dir . $user['profile_pic']);
            }

            $stmt = $conn->prepare("UPDATE users SET profile_pic = ? WHERE id = ?");
            $stmt->bind_param("si", $filename, $user_id);
            $stmt->execute();
            $stmt->close();

            $_SESSION['profile_pic'] = $filename;
            $profile_pic = $target;
            $success = "Foto profil berhasil diubah!";
        } else {
            $error = "Gagal upload foto!";
        }
    }
}

// === GANTI PASSWORD ===
if (isset($_POST['change_password'])) {
    $old = $_POST['old_password'] ?? '';
    $new = $_POST['new_password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';

    $stmt = $conn->prepare("SELECT password FROM users WHERE id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $hash = $stmt->get_result()->fetch_assoc()['password'];
    $stmt->close();

    if (!password_verify($old, $hash)) {
        $error = "Password lama salah!";
    } elseif ($new !== $confirm) {
        $error = "Konfirmasi password tidak cocok!";
    } elseif (strlen($new) < 6) {
        $error = "Password minimal 6 karakter!";
    } else {
        $hashed = password_hash($new, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
        $stmt->bind_param("si", $hashed, $user_id);
        $stmt->execute();
        $stmt->close();
        $success = "Password berhasil diubah!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Saya - Klik Kantin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
    *{margin:0;padding:0;box-sizing:border-box;font-family:'Segoe UI',sans-serif;}
    body{background:#f8f9fa;padding-top:100px;min-height:100vh;}

    /* === CONTAINER DIPERKECIL === */
    .container{
        max-width:420px;
        margin:30px auto;
        background:white;
        border-radius:20px;
        padding:30px;
        box-shadow:0 12px 35px rgba(0,0,0,0.12);
        text-align:center;
    }

    .profile-pic{
        width:130px;height:130px;border-radius:50%;
        object-fit:cover;border:5px solid #ff8c00;
        box-shadow:0 10px 25px rgba(255,140,0,0.3);
        margin-bottom:25px;
    }

    .info{margin:25px 0;}
    .info strong{color:#ff8c00;font-size:18px;display:block;margin-bottom:5px;}
    .info div{font-size:17px;color:#333;margin:12px 0;}

    .form-section{margin-top:35px;}
    .form-section h3{color:#ff8c00;font-size:21px;margin-bottom:18px;}

    input[type="file"],input[type="password"]{
        width:100%;
        padding:13px;
        margin:10px 0;
        border:2px solid #ddd;
        border-radius:10px;
        font-size:15px;
    }

    input:focus{
        border-color:#ff8c00;
        outline:none;
        box-shadow:0 0 0 3px rgba(255,140,0,0.18);
    }

    button{
        background:#ff8c00;color:white;padding:13px;
        width:100%;border:none;border-radius:40px;
        font-size:17px;font-weight:700;cursor:pointer;
        transition:0.3s;margin-top:5px;
    }
    button:hover{background:#e67e22;transform:translateY(-2px);}

    .btn-back{
        display:inline-block;background:#28a745;color:white;
        padding:14px 45px;border-radius:40px;text-decoration:none;
        font-weight:700;font-size:17px;margin-top:30px;
    }
    .btn-back:hover{background:#218838;}

    .alert-success,.alert-error{
        padding:14px;border-radius:10px;margin:18px 0;font-weight:600;font-size:15px;
    }
    .alert-success{background:#d4edda;color:#155724;}
    .alert-error{background:#f8d7da;color:#721c24;}
</style>
</head>
<body>

<?php
// Foto navbar
$navbar_pic = 'assets/default-profile.png';
if (isset($_SESSION['user_id'])) {
    $stmt = $conn->prepare("SELECT profile_pic FROM users WHERE id = ?");
    $stmt->bind_param("i", $_SESSION['user_id']);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($row = $result->fetch_assoc()) {
        if (!empty($row['profile_pic']) && file_exists('uploads/profile/' . $row['profile_pic'])) {
            $navbar_pic = 'uploads/profile/' . $row['profile_pic'] . '?v=' . time();
        }
    }
    $stmt->close();
}
?>

<nav style="position:fixed;top:0;left:0;width:100%;height:80px;background:#ff8c00;display:flex;
     align-items:center;justify-content:space-between;padding:0 30px;box-shadow:0 4px 15px rgba(0,0,0,0.2);z-index:1000;">

    <a href="<?= ($_SESSION['role'] ?? '') === 'admin' ? 'admin/dashboard.php' : 'index.php' ?>">
        <img src="assets/logo-white.png" style="height:60px;">
    </a>

    <div style="position:relative;" onmouseover="showDropdown()" onmouseout="hideDropdown()">
        <img src="<?= $navbar_pic ?>" style="width:50px;height:50px;border-radius:50%;border:3px solid white;
             box-shadow:0 4px 12px rgba(0,0,0,0.3);object-fit:cover;cursor:pointer;">

        <div id="dropdownMenu" style="position:absolute;top:65px;right:0;background:white;border-radius:12px;
             box-shadow:0 10px 30px rgba(0,0,0,0.25);min-width:170px;overflow:hidden;
             opacity:0;visibility:hidden;transform:translateY(-10px);transition:0.25s;">

            <a href="profile.php" style="display:block;padding:12px 18px;color:#333;text-decoration:none;font-weight:600;border-bottom:1px solid #eee;">Profil</a>
            <a href="logout.php" style="display:block;padding:12px 18px;color:#dc3545;text-decoration:none;font-weight:600;">Logout</a>
        </div>
    </div>
</nav>

<script>
function showDropdown(){
    let d=document.getElementById('dropdownMenu');
    d.style.opacity='1'; d.style.visibility='visible'; d.style.transform='translateY(0)';
}
function hideDropdown(){
    let d=document.getElementById('dropdownMenu');
    d.style.opacity='0'; d.style.visibility='hidden'; d.style.transform='translateY(-10px)';
}
</script>

<style>
#dropdownMenu a:hover { background:#ff8c00 !important; color:white !important; }
</style>

<div class="container">

    <img src="<?= htmlspecialchars($profile_pic) ?>?v=<?= time() ?>" class="profile-pic">

    <div class="info">
        <div><strong>Username</strong><?= htmlspecialchars($username) ?></div>
        <div><strong>Email</strong><?= htmlspecialchars($email) ?></div>
        <div><strong>No. HP</strong><?= htmlspecialchars($phone) ?></div>
    </div>

    <div class="form-section">
        <h3>Ubah Foto Profil</h3>
        <form method="POST" enctype="multipart/form-data">
            <input type="file" name="profile_pic" accept="image/*" required>
            <button type="submit" name="upload_photo">Upload Foto Baru</button>
        </form>
    </div>

    <div class="form-section">
        <h3>Ganti Password</h3>
        <form method="POST">
            <input type="password" name="old_password" placeholder="Password Lama" required>
            <input type="password" name="new_password" placeholder="Password Baru" required minlength="6">
            <input type="password" name="confirm_password" placeholder="Konfirmasi Password Baru" required>
            <button type="submit" name="change_password">Ubah Password</button>
        </form>
    </div>

    <?php if($success): ?><div class="alert-success"><?= $success ?></div><?php endif; ?>
    <?php if($error): ?><div class="alert-error"><?= $error ?></div><?php endif; ?>

    <a href="<?= $_SESSION['role'] === 'admin' ? 'admin/dashboard.php' : 'index.php' ?>" class="btn-back">
        Kembali ke Dashboard
    </a>
</div>

</body>
</html>
