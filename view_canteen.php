<?php
session_start();

// Cek login
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

require_once 'db.php';

// Ambil ID kantin dari URL
$canteen_id = intval($_GET['id'] ?? 0);

$stmt = $conn->prepare("SELECT * FROM canteens WHERE id = ?");
$stmt->bind_param("i", $canteen_id);
$stmt->execute();
$canteen = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$canteen) {
    die("<h2 style='text-align:center;color:#e74c3c;padding:100px;'>Kantin tidak ditemukan!</h2>");
}

// Ambil menu
$stmt_menus = $conn->prepare("SELECT * FROM menus WHERE canteen_id = ? ORDER BY name ASC");
$stmt_menus->bind_param("i", $canteen_id);
$stmt_menus->execute();
$menus = $stmt_menus->get_result();
$stmt_menus->close();

// Ambil rating & ulasan
$stmt_ratings = $conn->prepare("SELECT * FROM ratings WHERE canteen_id = ? ORDER BY created_at DESC");
$stmt_ratings->bind_param("i", $canteen_id);
$stmt_ratings->execute();
$ratings = $stmt_ratings->get_result();
$stmt_ratings->close();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($canteen['name']) ?> - Klik Kantin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        *{margin:0;padding:0;box-sizing:border-box;font-family:'Segoe UI',Arial,sans-serif;}
        body{background:#f4f4f4;color:#333;line-height:1.6;padding-top:90px;min-height:100vh;}

        .container{max-width:1100px;margin:0 auto;padding:20px 20px 60px;}

        .canteen-header{
            text-align:center;margin-bottom:40px;background:#fff;padding:30px 20px;
            border-radius:20px;box-shadow:0 8px 25px rgba(0,0,0,0.12);
        }
        .canteen-header h1{
            font-size:34px;color:#ff8c00;margin-bottom:12px;font-weight:800;
        }
        .canteen-image{
            width:100%;max-width:650px;height:320px;object-fit:cover;border-radius:20px;
            margin:25px auto;display:block;box-shadow:0 12px 30px rgba(0,0,0,0.2);
        }

        /* Informasi Kontak Kantin */
        .canteen-info{
            display:flex;flex-wrap:wrap;gap:20px;justify-content:center;align-items:center;
            margin:20px 0;font-size:17px;
        }
        .info-item{
            display:flex;align-items:center;gap:10px;background:#fff;padding:12px 20px;
            border-radius:50px;box-shadow:0 4px 15px rgba(0,0,0,0.08);font-weight:600;
        }
        .info-item i{color:#ff8c00;font-size:20px;}
        .wa-button{
            background:#25d366;color:white;padding:14px 28px;border-radius:50px;
            text-decoration:none;font-weight:700;display:inline-flex;align-items:center;gap:10px;
            box-shadow:0 6px 20px rgba(37,211,102,0.4);transition:.3s;
        }
        .wa-button:hover{background:#128c7e;transform:translateY(-3px);}

        h2{
            color:#ff8c00;font-size:27px;font-weight:700;text-align:center;
            border-bottom:4px solid #ff8c00;padding-bottom:10px;max-width:320px;
            margin:50px auto 30px;
        }

        .menu-grid, .rating-grid{
            display:grid;grid-template-columns:repeat(auto-fill,minmax(270px,1fr));gap:28px;margin-bottom:60px;
        }

        .card{
            background:white;border-radius:16px;overflow:hidden;box-shadow:0 6px 20px rgba(0,0,0,0.12);
            transition:.3s;
        }
        .card:hover{transform:translateY(-10px);box-shadow:0 18px 35px rgba(0,0,0,0.2);}

        .card img{width:100%;height:190px;object-fit:cover;}
        .card h4{padding:18px 15px 8px;font-size:18px;font-weight:600;color:#333;}
        .card p{padding:0 15px 18px;color:#ff8c00;font-weight:700;font-size:17px;}

        .rating-badge{
            display:inline-block;background:#ff8c00;color:white;padding:8px 18px;
            border-radius:50px;font-weight:600;margin:0 15px 15px;
        }

        .form-rating{
            max-width:560px;margin:0 auto 60px;background:white;padding:40px;border-radius:20px;
            box-shadow:0 8px 25px rgba(0,0,0,0.12);
        }
        .form-group{margin-bottom:25px;}
        .form-group label{display:block;margin-bottom:8px;font-weight:600;}
        .form-group input,.form-group textarea,.form-group select{
            width:100%;padding:14px;border:2px solid #ddd;border-radius:10px;font-size:16px;
        }
        .form-group input:focus,.form-group textarea:focus{
            border-color:#ff8c00;outline:none;
        }

        .btn{
            background:#ff8c00;color:white;padding:16px;border:none;border-radius:50px;
            font-size:17px;font-weight:700;cursor:pointer;transition:.3s;width:100%;
        }
        .btn:hover{background:#e67e22;}

        .btn-back{
            display:inline-block;padding:14px 35px;background:#6c757d;color:white;
            border-radius:50px;text-decoration:none;font-weight:600;transition:.3s;
        }
        .btn-back:hover{
            background:#5a6268;transform:translateY(-3px);
            box-shadow:0 8px 18px rgba(0,0,0,0.18);
        }

        .no-data{text-align:center;color:#888;font-size:18px;padding:40px;background:#fff;border-radius:16px;}
        .placeholder-photo{
            width:100%;max-width:650px;height:320px;background:#eee;border-radius:20px;
            margin:25px auto;display:flex;align-items:center;justify-content:center;color:#aaa;
            font-size:22px;font-style:italic;
        }
    </style>
</head>
<body>

    <?php include 'includes/navbar.php'; ?>

    <div class="container">

        <div class="canteen-header">
            <h1><?= htmlspecialchars($canteen['name']) ?></h1>

            <?php if (!empty($canteen['photo']) && file_exists('images/'.$canteen['photo'])): ?>
                <img src="images/<?= htmlspecialchars($canteen['photo']) ?>" class="canteen-image" alt="<?= htmlspecialchars($canteen['name']) ?>">
            <?php else: ?>
                <div class="placeholder-photo">Tidak ada foto kantin</div>
            <?php endif; ?>

            <!-- Informasi Kontak Kantin -->
            <div class="canteen-info">
                <?php if (!empty($canteen['contact'])): ?>
                    <div class="info-item">
                        <i class="fas fa-phone"></i>
                        <span><?= htmlspecialchars($canteen['contact']) ?></span>
                    </div>
                <?php endif; ?>

                <?php if (!empty($canteen['wa_link'])): ?>
                    <a href="<?= htmlspecialchars($canteen['wa_link']) ?>" target="_blank" class="wa-button">
                        <i class="fab fa-whatsapp"></i> Pesan via WhatsApp
                    </a>
                <?php endif; ?>
            </div>
        </div>

        <h2>Daftar Menu</h2>
        <?php if ($menus->num_rows > 0): ?>
            <div class="menu-grid">
                <?php while ($m = $menus->fetch_assoc()): ?>
                    <div class="card">
                        <?php if (!empty($m['photo']) && file_exists('images/'.$m['photo'])): ?>
                            <img src="images/<?= htmlspecialchars($m['photo']) ?>" alt="<?= htmlspecialchars($m['name']) ?>">
                        <?php else: ?>
                            <div style="height:190px;background:#f0f0f0;display:flex;align-items:center;justify-content:center;color:#aaa;">
                                Tanpa Foto
                            </div>
                        <?php endif; ?>
                        <h4><?= htmlspecialchars($m['name']) ?></h4>
                        <?php if (!empty($m['description'])): ?>
                            <p style="padding:0 15px 10px;font-size:14px;color:#666;font-weight:normal;">
                                <?= htmlspecialchars($m['description']) ?>
                            </p>
                        <?php endif; ?>
                        <p>Rp <?= number_format($m['price'], 0, ',', '.') ?></p>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <p class="no-data">Belum ada menu yang ditambahkan oleh kantin ini.</p>
        <?php endif; ?>

        <h2>Rating & Ulasan</h2>
        <?php if ($ratings->num_rows > 0): ?>
            <div class="rating-grid">
                <?php while ($r = $ratings->fetch_assoc()): ?>
                    <div class="card">
                        <?php if (!empty($r['photo']) && file_exists('images/'.$r['photo'])): ?>
                            <img src="images/<?= htmlspecialchars($r['photo']) ?>">
                        <?php endif; ?>
                        <h4><?= htmlspecialchars($r['user_name']) ?></h4>
                        <p style="font-style:italic;padding:0 15px;color:#555;">"<?= nl2br(htmlspecialchars($r['comment'])) ?>"</p>
                        <span class="rating-badge">Rating <?= $r['rating'] ?>/5</span>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <p class="no-data">Belum ada ulasan. Jadilah yang pertama!</p>
        <?php endif; ?>

        <!-- Form Rating -->
        <div class="form-rating">
            <h2 style="text-align:center;margin-bottom:25px;">Beri Rating & Ulasan</h2>
            <form action="upload.php" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="canteen_id" value="<?= $canteen_id ?>">

                <div class="form-group">
                    <label>Nama Anda</label>
                    <input type="text" name="user_name" value="<?= htmlspecialchars($_SESSION['username']) ?>" required>
                </div>

                <div class="form-group">
                    <label>Komentar</label>
                    <textarea name="comment" rows="4" placeholder="Tulis pengalamanmu di sini..." required></textarea>
                </div>

                <div class="form-group">
                    <label>Rating (1-5)</label>
                    <input type="number" name="rating" min="1" max="5" value="5" required>
                </div>

                <div class="form-group">
                    <label>Foto Makanan (opsional)</label>
                    <input type="file" name="photo" accept="image/*">
                </div>

                <button type="submit" name="submit_rating" class="btn">Kirim Ulasan</button>
            </form>
        </div>

        <div style="text-align:center;">
            <?php 
            $back = ($_SESSION['role'] ?? '') === 'admin' ? 'admin/dashboard.php' : 'index.php'; 
            ?>
            <a href="<?= $back ?>" class="btn-back">Kembali</a>
        </div>

    </div>
</body>
</html>