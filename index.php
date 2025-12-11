<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

// INCLUDE DB.PHP DULU (sebelum navbar)
require_once 'db.php';

// Query kantin
$result = $conn->query("SELECT * FROM canteens ORDER BY id ASC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Klik Kantin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        *{box-sizing:border-box;margin:0;padding:0;}
        body{font-family:'Segoe UI',Arial,sans-serif;background:#f4f4f4;padding-top:90px;min-height:100vh;}
        .container{max-width:1100px;margin:0 auto;padding:20px;}

        /* JUDUL HALAMAN */
        .page-title{
            text-align:center;
            font-size:32px;
            font-weight:800;
            color:#ff8c00;
            margin-bottom:25px;
            text-transform:uppercase;
            letter-spacing:1px;
        }

        .canteens{display:flex;flex-wrap:wrap;justify-content:center;gap:30px;margin-top:20px;}
        .canteen-item{background:white;border-radius:16px;width:300px;overflow:hidden;box-shadow:0 8px 25px rgba(0,0,0,.12);transition:.3s;text-align:center;}
        .canteen-item:hover{transform:translateY(-10px);box-shadow:0 18px 35px rgba(0,0,0,.18);}
        .canteen-item img{width:100%;height:170px;object-fit:cover;border-bottom:4px solid #ff8c00;}
        .canteen-item h3{padding:20px 15px 12px;font-size:21px;font-weight:700;}

        /* HAPUS GARIS BAWAH */
        .canteen-item .btn{
            display:block;
            margin:15px auto;
            width:85%;
            padding:14px;
            background:#ff8c00;
            color:white;
            border-radius:50px;
            font-weight:700;
            text-decoration: none;
        }

        .canteen-item .btn:hover{background:#e67e22;}
        .btn-success{background:#28a745!important;text-decoration:none;}
    </style>
</head>
<body>

    <?php include 'includes/navbar.php'; ?>

    <div class="container">

        <!-- JUDUL YANG DITAMBAHKAN -->
        <h1 class="page-title">Daftar Kantin</h1>

        <?php if ($result && $result->num_rows > 0): ?>
            <div class="canteens">
                <?php while ($row = $result->fetch_assoc()): ?>
                    <div class="canteen-item">
                        <img src="<?= !empty($row['photo']) ? 'images/'.$row['photo'] : 'https://via.placeholder.com/300x170/ff8c00/ffffff?text=No+Image' ?>" 
                             alt="<?= htmlspecialchars($row['name']) ?>">

                        <h3><?= htmlspecialchars($row['name']) ?></h3>

                        <a href="view_canteen.php?id=<?= $row['id'] ?>" class="btn">Lihat Menu</a>

                        <?php if(($_SESSION['role']??'')==='admin'): ?>
                            <a href="admin/edit_canteen.php?id=<?= $row['id'] ?>" class="btn btn-success">Edit Kantin</a>
                        <?php endif; ?>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <div style="text-align:center;padding:100px;background:white;border-radius:16px;">
                <h3 style="color:#ff8c00;">Belum Ada Kantin</h3>
                <p>Belum ada kantin yang terdaftar.</p>
            </div>
        <?php endif; ?>
    </div>

</body>
</html>
