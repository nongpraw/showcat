<?php
include "db_connect.php";

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
// ดึงข้อมูลสายพันธุ์แมวตาม ID
$result = $conn->query("SELECT * FROM CatBreeds WHERE id=$id AND is_visible=1");

if (!$result || $result->num_rows === 0) {
    echo "<div style='text-align:center; padding:50px;'>
            <h3>ไม่พบข้อมูลสายพันธุ์แมว</h3>
            <a href='index.php'>กลับหน้าหลัก</a>
          </div>";
    exit;
}
$row = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($row['name_th']) ?> - Cat Encyclopedia</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f8fafc;
            font-family: 'Segoe UI', Tahoma, sans-serif;
            color: #334155;
        }

        .hero-container {
            max-height: 500px;
            overflow: hidden;
            border-radius: 30px;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
            margin-bottom: -50px; /* ให้การ์ดข้อมูลซ้อนทับรูปนิดหน่อยดูมีมิติ */
            position: relative;
            z-index: 1;
        }

        .hero-img {
            width: 100%;
            height: 500px;
            object-fit: cover;
        }

        .detail-card {
            border: none;
            border-radius: 30px;
            background: #ffffff;
            position: relative;
            z-index: 2;
            padding: 40px;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.05);
        }

        .section-title {
            font-weight: 800;
            color: #1e293b;
            border-left: 5px solid #4f46e5;
            padding-left: 15px;
            margin-bottom: 20px;
            margin-top: 30px;
        }

        .breed-name-th {
            font-size: 2.5rem;
            font-weight: 800;
            color: #1e293b;
            margin-bottom: 5px;
        }

        .breed-name-en {
            font-size: 1.2rem;
            color: #64748b;
            font-style: italic;
        }

        .btn-back {
            border-radius: 50px;
            padding: 10px 25px;
            font-weight: 600;
            transition: 0.3s;
        }

        .content-text {
            line-height: 1.8;
            font-size: 1.05rem;
            color: #475569;
        }
    </style>
</head>
<body>

<div class="container py-5">
    <a href="index.php" class="btn btn-outline-primary btn-back mb-4">
        ← กลับหน้าหลัก
    </a>

    <div class="hero-container shadow-lg">
        <?php 
            // ป้องกันปัญหา Path ใน DB ผิดพลาด
            $image_file = basename($row['image_url']); 
        ?>
        <img src="uploads/<?= htmlspecialchars($image_file) ?>" 
             class="hero-img" 
             alt="<?= htmlspecialchars($row['name_th']) ?>"
             onerror="this.src='https://via.placeholder.com/1200x600?text=No+Image+Available'">
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card detail-card shadow">
                <div class="text-center mb-4">
                    <h1 class="breed-name-th"><?= htmlspecialchars($row['name_th']) ?></h1>
                    <div class="breed-name-en"><?= htmlspecialchars($row['name_en']) ?></div>
                </div>

                <hr class="my-4" style="opacity: 0.1;">

                <div class="content-section">
                    <h4 class="section-title">ข้อมูลทั่วไป</h4>
                    <p class="content-text"><?= nl2br(htmlspecialchars($row['description'])) ?></p>

                    <h4 class="section-title">ลักษณะเด่น</h4>
                    <p class="content-text"><?= nl2br(htmlspecialchars($row['characteristics'])) ?></p>

                    <h4 class="section-title">การดูแลรักษา</h4>
                    <p class="content-text"><?= nl2br(htmlspecialchars($row['care_instructions'])) ?></p>
                </div>
                
                <div class="text-center mt-5">
                    <p class="text-muted small">บันทึกข้อมูลเมื่อ: <?= date('d/m/Y', strtotime($row['created_at'] ?? 'now')) ?></p>
                </div>
            </div>
        </div>
    </div>
</div>

<footer class="text-center py-5 text-muted">
    <small>© 2026 Cat Encyclopedia - All Rights Reserved</small>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>