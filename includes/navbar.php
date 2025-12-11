<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../db.php';

$is_admin_page = str_contains($_SERVER['SCRIPT_NAME'] ?? '', '/admin/');
$base = $is_admin_page ? '../' : './';

$navbar_pic = $base . 'assets/default-profile.png';
$username_display = $_SESSION['username'] ?? 'User';

if (!empty($_SESSION['user_id']) && isset($conn) && $conn instanceof mysqli) {
    $stmt = $conn->prepare("SELECT username, profile_pic FROM users WHERE id = ? LIMIT 1");
    if ($stmt) {
        $stmt->bind_param("i", $_SESSION['user_id']);
        $stmt->execute();
        $res = $stmt->get_result();
        if ($row = $res->fetch_assoc()) {
            $username_display = $row['username'] ?? $username_display;
            if (!empty($row['profile_pic'])) {
                $foto = is_string($row['profile_pic']) ? basename($row['profile_pic']) : '';
                if ($foto !== '') {
                    $real_path = __DIR__ . '/../uploads/profile/' . $foto;
                    if (file_exists($real_path)) {
                        $navbar_pic = $base . 'uploads/profile/' . $foto . '?v=' . filemtime($real_path);
                    }
                }
            }
        }
        $stmt->close();
    }
}
?>

<nav style="position:fixed;top:0;left:0;width:100%;height:80px;background:#ff8c00;display:flex;align-items:center;justify-content:space-between;padding:0 30px;box-shadow:0 4px 15px rgba(0,0,0,0.2);z-index:1000;">
    <a href="<?= ($_SESSION['role'] ?? '') === 'admin' ? $base.'admin/dashboard.php' : $base.'index.php' ?>">
        <img src="<?= $base ?>assets/logo-white.png" alt="Klik Kantin" style="height:60px;">
    </a>

    <div style="display:flex;align-items:center;gap:20px;color:white;font-weight:600;position:relative;">
        <span style="font-size:16px;">
            Halo, <strong style="color:#fff8e1;"><?= htmlspecialchars($username_display) ?></strong>
        </span>

        <div style="position:relative;" onmouseover="showDrop()" onmouseout="hideDrop()">
            <img src="<?= $navbar_pic ?>" alt="Profil" style="width:55px;height:55px;border-radius:50%;border:4px solid white;box-shadow:0 5px 15px rgba(0,0,0,0.3);object-fit:cover;cursor:pointer;">

            <div id="profileDropdown" style="position:absolute;top:70px;right:-20px;background:white;border-radius:12px;box-shadow:0 10px 30px rgba(0,0,0,0.2);min-width:190px;overflow:hidden;opacity:0;visibility:hidden;transform:translateY(-10px);transition:all .25s ease;z-index:9999;">
                <a href="<?= $base ?>profile.php" style="display:block;padding:14px 20px;color:#333;text-decoration:none;font-weight:600;border-bottom:1px solid #eee;">Lihat Profil</a>
                <a href="<?= $base ?>logout.php" style="display:block;padding:14px 20px;color:#dc3545;text-decoration:none;font-weight:600;">Logout</a>
            </div>
        </div>
    </div>
</nav>

<script>
function showDrop() { document.getElementById('profileDropdown')?.style && (document.getElementById('profileDropdown').style.opacity='1', document.getElementById('profileDropdown').style.visibility='visible', document.getElementById('profileDropdown').style.transform='translateY(0)'); }
function hideDrop() { document.getElementById('profileDropdown')?.style && (document.getElementById('profileDropdown').style.opacity='0', document.getElementById('profileDropdown').style.visibility='hidden', document.getElementById('profileDropdown').style.transform='translateY(-10px)'); }
</script>

<style>#profileDropdown a:hover{background:#ff8c00 !important;color:white !important;}</style>