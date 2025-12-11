<?php
session_start();
require_once '../db.php';

// Proteksi akses admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../login.php');
    exit();
}

// Sanitasi & validasi canteen_id
$canteen_id = max(1, (int)($_GET['canteen_id'] ?? 0));
if ($canteen_id <= 0) {
    die('<div class="alert alert-danger text-center">ID kantin tidak valid!</div>');
}

// Ambil data kantin
$stmt = $conn->prepare("SELECT id, name FROM canteens WHERE id = ?");
$stmt->bind_param("i", $canteen_id);
$stmt->execute();
$canteen = $stmt->get_result()->fetch_assoc();

if (!$canteen) {
    die('<div class="alert alert-danger text-center">Kantin tidak ditemukan!</div>');
}

// Flash message
$error   = isset($_GET['error']) ? $_GET['error'] : null;
$success = isset($_GET['success']) ? $_GET['success'] : null;

// Ambil semua menu
$menu_stmt = $conn->prepare("SELECT id, name, price, photo FROM menus WHERE canteen_id = ? ORDER BY name ASC");
$menu_stmt->bind_param("i", $canteen_id);
$menu_stmt->execute();
$menus = $menu_stmt->get_result();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Menu - <?php echo htmlspecialchars($canteen['name']); ?> | Klik Kantin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@700;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../style.css">
    <style>
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background: #f4f4f4;
            color: #333;
            padding-top: 90px;
            min-height: 100vh;
        }
        .container { max-width: 1200px; margin: 0 auto; padding: 30px 20px; }
        h2 { text-align: center; color: #ff8c00; margin: 2rem 0; font-size: 28px; }
        
        .btn-tambah {
            display: inline-block;
            background: #28a745;
            color: white;
            padding: 14px 32px;
            border-radius: 50px;
            font-weight: 700;
            font-size: 16px;
            text-decoration: none;
            box-shadow: 0 6px 15px rgba(40,167,69,0.3);
            transition: all 0.3s ease;
        }
        .btn-tambah:hover {
            background: #218838;
            transform: translateY(-4px);
            box-shadow: 0 10px 20px rgba(40,167,69,0.4);
        }
        .btn-kembali {
            display: inline-block;
            background: #6c757d;
            color: white;
            padding: 12px 30px;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 700;
            margin-top: 3rem;
            transition: all 0.3s ease;
        }
        .btn-kembali:hover {
            background: #5a6268;
            transform: translateY(-3px);
        }
        .table { width: 100%; border-collapse: collapse; margin-top: 20px; background: white; border-radius: 15px; overflow: hidden; box-shadow: 0 8px 25px rgba(0,0,0,0.12); }
        .table th, .table td { padding: 15px; text-align: left; border-bottom: 1px solid #ddd; }
        .table th { background: #ff8c00; color: white; }
        .table tr:hover { background: #f8f9fa; }
        .img-thumbnail { border-radius: 8px; }
    </style>
</head>
<body>

    <!-- NAVBAR SAMA PERSIS DENGAN DASHBOARD.PHP -->
    <?php include '../includes/navbar.php'; ?>

    <div class="container">

        <h2>Edit Menu Kantin<br><strong><?php echo htmlspecialchars($canteen['name']); ?></strong></h2>

        <!-- Flash Messages -->
        <?php if ($success === 'menu_deleted'): ?>
            <div class="alert alert-success">Menu berhasil dihapus!</div>
        <?php elseif ($success === 'menu_saved'): ?>
            <div class="alert alert-success">Menu berhasil disimpan!</div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="alert alert-danger">
                <?php
                if ($error === 'menu_not_found') {
                    echo 'Menu tidak ditemukan!';
                } elseif ($error === 'delete_failed') {
                    echo 'Gagal menghapus menu.';
                } elseif ($error === 'param_missing') {
                    echo 'Parameter tidak lengkap.';
                } else {
                    echo 'Terjadi kesalahan: ' . htmlspecialchars($error);
                }
                ?>
            </div>
        <?php endif; ?>

        <!-- Tombol Tambah Menu (HIJAU + BULAT) -->
        <div style="text-align:center; margin:30px 0;">
            <a href="add_menu.php?canteen_id=<?php echo $canteen_id; ?>" class="btn-tambah">
                Tambah Menu Baru
            </a>
        </div>

        <!-- Tabel Daftar Menu -->
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Nama Menu</th>
                        <th>Harga</th>
                        <th>Foto</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($menus->num_rows > 0): ?>
                        <?php while ($m = $menus->fetch_assoc()): ?>
                            <tr>
                                <td><strong><?php echo htmlspecialchars($m['name']); ?></strong></td>
                                <td>Rp <?php echo number_format($m['price'], 0, ',', '.'); ?></td>
                                <td>
                                    <?php 
                                    $photo = !empty($m['photo']) 
                                        ? '../images/' . htmlspecialchars($m['photo']) 
                                        : 'https://via.placeholder.com/120x90/eeeeee/999999?text=Tanpa+Gambar';
                                    ?>
                                    <img src="<?php echo $photo; ?>" width="120" height="90" class="img-thumbnail" alt="<?php echo htmlspecialchars($m['name']); ?>">
                                </td>
                                <td>
                                    <a href="add_menu.php?edit_id=<?php echo $m['id']; ?>&canteen_id=<?php echo $canteen_id; ?>" 
                                       class="btn btn-sm btn-warning" style="border-radius:30px;padding:8px 16px;">Edit</a>
                                    <a href="delete_menu.php?id=<?php echo $m['id']; ?>&canteen_id=<?php echo $canteen_id; ?>" 
                                       class="btn btn-sm btn-danger" style="border-radius:30px;padding:8px 16px;"
                                       onclick="return confirm('Yakin hapus menu ini?')">Hapus</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="4" style="text-align:center; padding:60px; color:#888;">
                                Belum ada menu. Yuk tambah menu pertama!
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Tombol Kembali -->
        <div style="text-align:center; margin-top:50px;">
            <a href="dashboard.php" class="btn-kembali">Kembali ke Dashboard</a>
        </div>

    </div>
</body>
</html>