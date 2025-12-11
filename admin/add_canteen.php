<?php
ob_start(); 
session_start();
require_once '../db.php';

if ($_SESSION['role'] != 'admin') {
    ob_end_clean();
    header("Location: ../login.php");
    exit();
}

if (isset($_POST['add'])) {
    $name = trim($_POST['name']);
    $contact = trim($_POST['contact'] ?? '');
    $wa_link = trim($_POST['wa_link'] ?? '');
    $photo = null;

    // Escape name
    $escaped_name = $conn->real_escape_string($name);

    // Upload foto
    if (!empty($_FILES['photo']['name']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
        $ext = strtolower(pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];

        if (in_array($ext, $allowed)) {
            $photo = 'canteen_' . time() . '.' . $ext;
            $target = "../images/" . $photo;

            move_uploaded_file($_FILES['photo']['tmp_name'], $target);
        }
    }

    // Insert
    $stmt = $conn->prepare("INSERT INTO canteens (name, contact, wa_link, photo) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $escaped_name, $contact, $wa_link, $photo);
    $stmt->execute();
    $stmt->close();

    ob_end_clean();
    header("Location: dashboard.php?success=canteen_added");
    exit();
}

ob_end_flush();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Kantin Baru | Klik Kantin</title>

    <link rel="stylesheet" href="../style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@700;900&display=swap" rel="stylesheet">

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

        .form-group input {
            width: 100%;
            padding: 14px;
            border: 2px solid #ddd;
            border-radius: 12px;
            font-size: 15px;
            transition: .3s;
        }

        .form-group input:focus {
            border-color: #ff8c00;
            box-shadow: 0 0 0 4px rgba(255,140,0,.15);
        }

        /* Tombol Simpan (Hijau) */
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
            margin-top: 10px;
            box-shadow: 0 6px 15px rgba(40,167,69,.3);
        }

        .btn-simpan:hover {
            background: #218838;
            transform: translateY(-4px);
            box-shadow: 0 10px 20px rgba(40,167,69,0.4);
        }

        /* Tombol Kembali */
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
    </style>
</head>

<body>

    <?php include '../includes/navbar.php'; ?>

    <div class="container">

        <h2>Tambah Kantin Baru</h2>

        <form method="POST" enctype="multipart/form-data">

            <div class="form-group">
                <label for="name">Nama Kantin</label>
                <input type="text" id="name" name="name" placeholder="Masukkan nama kantin" required>
            </div>

            <div class="form-group">
                <label for="contact">Kontak</label>
                <input type="text" id="contact" name="contact" placeholder="Nomor HP / Telepon">
            </div>

            <div class="form-group">
                <label for="wa_link">Link WhatsApp</label>
                <input type="url" id="wa_link" name="wa_link" placeholder="https://wa.me/628123456789">
            </div>

            <div class="form-group">
                <label for="photo">Foto Kantin</label>
                <input type="file" id="photo" name="photo" accept="image/*">
            </div>

            <button type="submit" name="add" class="btn-simpan">Tambah Kantin</button>
        </form>

        <div style="text-align:center;">
            <a href="dashboard.php" class="btn-kembali">Kembali ke Dashboard</a>
        </div>

    </div>

</body>
</html>
