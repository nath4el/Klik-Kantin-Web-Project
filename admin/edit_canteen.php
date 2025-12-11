<?php
session_start();
require_once '../db.php';

// Proteksi akses admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../login.php');
    exit();
}

// Sanitasi & validasi ID
$canteen_id = max(1, (int)($_GET['id'] ?? 0));
if ($canteen_id <= 0) {
    die('<div class="alert alert-danger text-center">ID kantin tidak valid!</div>');
}

// Ambil data kantin
$stmt = $conn->prepare("SELECT id, name, contact, wa_link, photo FROM canteens WHERE id = ?");
$stmt->bind_param("i", $canteen_id);
$stmt->execute();
$result = $stmt->get_result();
$canteen = $result->fetch_assoc();

if (!$canteen) {
    die('<div class="alert alert-danger text-center">Kantin tidak ditemukan!</div>');
}

// Proses update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name    = trim($_POST['name'] ?? '');
    $contact = trim($_POST['contact'] ?? '');
    $wa_link = trim($_POST['wa_link'] ?? '');
    $photo   = $canteen['photo'];

    // Upload foto baru
    if (!empty($_FILES['photo']['name']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
        $ext = strtolower(pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
        if (in_array($ext, $allowed)) {
            $photo = 'canteen_' . $canteen_id . '_' . time() . '.' . $ext;
            $target = "../images/" . $photo;
            if (move_uploaded_file($_FILES['photo']['tmp_name'], $target)) {
                if (!empty($canteen['photo']) && file_exists("../images/" . $canteen['photo'])) {
                    @unlink("../images/" . $canteen['photo']);
                }
            }
        }
    }

    // Update database
    $update_stmt = $conn->prepare("UPDATE canteens SET name = ?, contact = ?, wa_link = ?, photo = ? WHERE id = ?");
    $update_stmt->bind_param("ssssi", $name, $contact, $wa_link, $photo, $canteen_id);
    
    if ($update_stmt->execute()) {
        header("Location: dashboard.php?success=canteen_updated");
        exit();
    } else {
        $error = "Gagal menyimpan perubahan. Silakan coba lagi.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Kantin - <?php echo htmlspecialchars($canteen['name']); ?> | Klik Kantin</title>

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

        .container {
            max-width: 700px;
            margin: 0 auto;
            padding: 30px 20px;
        }

        h2 {
            text-align: center;
            color: #ff8c00;
            margin: 2rem 0;
            font-size: 28px;
        }

        .form-group {
            margin-bottom: 22px;
        }

        .form-group label {
            display: block;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 14px;
            border: 2px solid #ddd;
            border-radius: 12px;
            font-size: 15px;
            transition: .3s;
        }

        .form-group input:focus,
        .form-group textarea:focus {
            border-color: #ff8c00;
            box-shadow: 0 0 0 4px rgba(255,140,0,.15);
        }

        /* ======================================================= */
        /*                 TOMBOL SIMPAN (HIJAU)                  */
        /* ======================================================= */
        .btn-simpan {
            display: block;
            width: 100%;
            padding: 16px;
            background: #28a745;
            color: white;
            border: none;
            border-radius: 50px;
            font-weight: 700;
            font-size: 16px;
            cursor: pointer;
            transition: .3s;
            box-shadow: 0 6px 15px rgba(40,167,69,.3);
        }

        .btn-simpan:hover {
            background: #218838;
            transform: translateY(-4px);
            box-shadow: 0 10px 20px rgba(40,167,69,0.4);
        }

        /* ======================================================= */
        /*                 TOMBOL KEMBALI (ABU-ABU)               */
        /* ======================================================= */
        .btn-kembali {
            display: inline-block;
            width: auto;
            padding: 12px 32px;
            background: #6c757d;
            color: white;
            border: none;
            border-radius: 50px;
            font-weight: 600;
            font-size: 15px;
            margin-top: 20px;
            transition: .3s;
            text-decoration: none;
        }

        .btn-kembali:hover {
            background: #5a6268;
        }

        .current-photo {
            max-width: 200px;
            margin-top: 10px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,.1);
        }
    </style>
</head>

<body>

    <?php include '../includes/navbar.php'; ?>

    <div class="container">

        <h2>Edit Kantin<br><strong><?php echo htmlspecialchars($canteen['name']); ?></strong></h2>

        <?php if (isset($error)): ?>
            <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <form action="" method="POST" enctype="multipart/form-data">
            
            <div class="form-group">
                <label for="name">Nama Kantin</label>
                <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($canteen['name']); ?>" required>
            </div>

            <div class="form-group">
                <label for="contact">Kontak</label>
                <input type="text" id="contact" name="contact" value="<?php echo htmlspecialchars($canteen['contact'] ?? ''); ?>">
            </div>

            <div class="form-group">
                <label for="wa_link">Link WhatsApp</label>
                <input type="url" id="wa_link" name="wa_link" value="<?php echo htmlspecialchars($canteen['wa_link'] ?? ''); ?>" 
                       placeholder="https://wa.me/628123456789">
            </div>

            <div class="form-group">
                <label for="photo">Foto Kantin (Biarkan kosong jika tidak ingin ganti)</label>
                <input type="file" id="photo" name="photo" accept="image/*">

                <?php if (!empty($canteen['photo'])): ?>
                    <div style="margin-top:10px;">
                        <p>Foto saat ini:</p>
                        <img src="../images/<?php echo htmlspecialchars($canteen['photo']); ?>" 
                             alt="Foto kantin" class="current-photo">
                    </div>
                <?php endif; ?>
            </div>

            <button type="submit" class="btn-simpan">Simpan Perubahan</button>
        </form>

        <div style="text-align:center;">
            <a href="dashboard.php" class="btn-kembali">Kembali ke Dashboard</a>
        </div>

    </div>

</body>
</html>
