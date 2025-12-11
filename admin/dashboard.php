<?php 
session_start();
if (!isset($_SESSION['username']) || ($_SESSION['role'] ?? '') !== 'admin') {
    header("Location: ../login.php");
    exit();
}
require_once '../db.php';

$result = $conn->query("SELECT * FROM canteens ORDER BY id ASC");
$ratings_result = $conn->query("SELECT r.*, c.name AS canteen_name FROM ratings r JOIN canteens c ON r.canteen_id = c.id ORDER BY r.id DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Klik Kantin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@700;900&display=swap" rel="stylesheet">
    <style>
        *{box-sizing:border-box;margin:0;padding:0;}
        body{
            font-family:'Segoe UI',Arial,sans-serif;
            background:#f4f4f4;
            color:#333;
            line-height:1.6;
            padding-top:90px;      /* SEBELUMNYA INI YANG HILANG → agar konten tidak tertutup navbar */
            min-height:100vh;
        }
        .container{
            max-width:1200px;
            margin:0 auto;
            padding:30px 20px;
        }

        /* Tombol Tambah Kantin di kanan atas */
        .top-action{
            text-align:right;
            margin-bottom:30px;
        }

        .canteens{
            display:flex;
            flex-wrap:wrap;
            justify-content:center;
            gap:30px;
            margin:40px 0;
        }
        .canteen-item{
            background:white;
            border-radius:15px;
            width:300px;
            overflow:hidden;
            box-shadow:0 8px 25px rgba(0,0,0,0.12);
            text-align:center;
            transition:0.3s;
        }
        .canteen-item:hover{
            transform:translateY(-10px);
            box-shadow:0 15px 35px rgba(0,0,0,0.18);
        }
        .canteen-item img{
            width:100%;
            height:200px;
            object-fit:cover;
            border-bottom:4px solid #ff8c00;
        }
        .canteen-item h3{
            padding:18px 10px 10px;
            font-size:20px;
            color:#333;
        }

        .btn{
            display:inline-block;
            padding:11px 24px;
            margin:6px 4px;
            border-radius:50px;
            text-decoration:none;
            font-weight:700;
            font-size:15px;
            transition:0.3s;
        }
        .btn-orange{background:#ff8c00;color:white;}
        .btn-orange:hover{background:#e67e22;}
        .btn-blue{background:#007bff;color:white;}
        .btn-blue:hover{background:#0069d9;}
        .btn-green{background:#28a745;color:white;}
        .btn-green:hover{background:#218838;}
        .btn-red{background:#dc3545;color:white;}
        .btn-red:hover{background:#c82333;}

        .comments-section{
            background:white;
            padding:35px;
            border-radius:15px;
            box-shadow:0 8px 25px rgba(0,0,0,0.12);
            margin-top:60px;
        }
        .comments-section h3{
            color:#ff8c00;
            margin-bottom:25px;
            font-size:24px;
            text-align:center;
        }
        .comment-item{
            background:#f8f9fa;
            padding:20px;
            margin:15px 0;
            border-radius:12px;
            border-left:5px solid #ff8c00;
        }
        .no-data{
            text-align:center;
            color:#888;
            font-size:18px;
            padding:50px 0;
        }
    </style>
</head>
<body>

    <!-- NAVBAR YANG SAMA DENGAN SEMUA HALAMAN -->
    <?php include '../includes/navbar.php'; ?>

    <div class="container">

        <!-- TOMBOL TAMBAH KANTIN (TIDAK TERTUTUP NAVBAR LAGI) -->
        <div class="top-action">
            <a href="add_canteen.php" class="btn btn-green">
                <i class="fas fa-plus"></i> Tambah Kantin
            </a>
        </div>

        <!-- DAFTAR KANTIN -->
        <?php if ($result->num_rows > 0): ?>
            <div class="canteens">
                <?php while ($row = $result->fetch_assoc()): ?>
                    <div class="canteen-item">
                        <img src="<?= !empty($row['photo']) ? '../images/'.$row['photo'] : 'https://via.placeholder.com/300x200/ff8c00/fff?text=No+Image' ?>" 
                             alt="<?= htmlspecialchars($row['name']) ?>">
                        <h3><?= htmlspecialchars($row['name']) ?></h3>

                        <a href="../view_canteen.php?id=<?= $row['id'] ?>" class="btn btn-blue" target="_blank">
                            Lihat Kantin
                        </a>
                        <a href="edit_menu.php?canteen_id=<?= $row['id'] ?>" class="btn btn-orange">Edit Menu</a>
                        <a href="edit_canteen.php?id=<?= $row['id'] ?>" class="btn btn-green">Edit Kantin</a>
                        <a href="delete_canteen.php?id=<?= $row['id'] ?>" class="btn btn-red"
                           onclick="return confirm('Yakin hapus kantin ini? Semua menu & rating akan ikut terhapus!')">
                           Hapus
                        </a>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <div style="text-align:center;padding:100px;background:white;border-radius:20px;box-shadow:0 8px 25px rgba(0,0,0,0.12);">
                <h3 style="font-size:28px;color:#ff8c00;">Belum Ada Kantin</h3>
                <p style="margin:25px 0;color:#666;font-size:18px;">Yuk tambah kantin pertama kamu sekarang!</p>
                <a href="add_canteen.php" class="btn btn-green" style="padding:16px 50px;font-size:19px;">
                    <i class="fas fa-plus"></i> Tambah Kantin
                </a>
            </div>
        <?php endif; ?>

        <!-- KELOLA KOMENTAR & RATING -->
        <div class="comments-section">
            <h3>Kelola Komentar & Rating</h3>
            <?php if ($ratings_result && $ratings_result->num_rows > 0): ?>
                <?php while ($r = $ratings_result->fetch_assoc()): ?>
                    <div class="comment-item">
                        <strong><?= htmlspecialchars($r['user_name']) ?> — <?= htmlspecialchars($r['canteen_name']) ?></strong>
                        <p style="margin:10px 0;font-style:italic;">"<?= htmlspecialchars($r['comment']) ?>"</p>
                        <small>Rating: <?= str_repeat('★', $r['rating']) . str_repeat('☆', 5-$r['rating']) ?> (<?= $r['rating'] ?>/5)</small>
                        <div style="margin-top:12px;">
                            <form action="../upload.php" method="POST" style="display:inline;">
                                <input type="hidden" name="rating_id" value="<?= $r['id'] ?>">
                                <button type="submit" name="delete_rating_admin" class="btn btn-red" 
                                        style="padding:8px 18px;font-size:14px;"
                                        onclick="return confirm('Yakin hapus komentar ini?')">
                                    Hapus Komentar
                                </button>
                            </form>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p class="no-data">Belum ada komentar dari pengguna.</p>
            <?php endif; ?>
        </div>

    </div>
</body>
</html>