<?php
include "db_connect.php";
// ดึงเฉพาะข้อมูลที่ตั้งค่าให้แสดงผล (is_visible = 1) และเรียงจากใหม่ไปเก่า
$result = $conn->query("SELECT * FROM CatBreeds WHERE is_visible = 1 ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cat Breeds - คลังข้อมูลสายพันธุ์แมว</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <style>
        body {
            background: linear-gradient(120deg, #f6f9ff, #eef2ff);
            font-family: 'Segoe UI', Tahoma, sans-serif;
            color: #334155;
        }

        .header-section {
            text-align: center;
            padding: 80px 20px 50px;
        }

        .header-section h1 {
            font-weight: 800;
            color: #1e293b;
            font-size: 3rem;
            margin-bottom: 15px;
        }

        .header-section p {
            color: #64748b;
            font-size: 1.2rem;
            max-width: 600px;
            margin: 0 auto;
        }

        /* การตั้งค่า Card */
        .cat-card {
            border: none;
            border-radius: 25px;
            overflow: hidden;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            background: #ffffff;
            box-shadow: 0 10px 25px rgba(0,0,0,0.05);
        }

        .cat-card:hover {
            transform: translateY(-12px);
            box-shadow: 0 20px 40px rgba(79, 70, 229, 0.15);
        }

        /* จัดการรูปภาพให้เต็มกรอบ */
        .img-container {
            height: 240px;
            overflow: hidden;
            background-color: #f1f5f9;
        }

        .cat-img {
            width: 100%;
            height: 100%;
            object-fit: cover; /* รูปเต็มกรอบพอดี ไม่เบี้ยว */
            transition: transform 0.6s ease;
        }

        .cat-card:hover .cat-img {
            transform: scale(1.1);
        }

        .card-body {
            padding: 1.8rem;
        }

        .cat-name {
            font-weight: 700;
            font-size: 1.4rem;
            color: #1e293b;
            margin-bottom: 8px;
        }

        .cat-desc {
            color: #64748b;
            font-size: 0.95rem;
            line-height: 1.6;
            margin-bottom: 20px;
            /* ตัดข้อความให้เหลือ 3 บรรทัด */
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .btn-view {
            background: #4f46e5;
            color: #ffffff;
            border: none;
            border-radius: 50px;
            padding: 10px 25px;
            font-weight: 600;
            transition: 0.3s;
            text-decoration: none;
            display: inline-block;
            text-align: center;
        }

        .btn-view:hover {
            background: #4338ca;
            color: #ffffff;
            box-shadow: 0 5px 15px rgba(79, 70, 229, 0.4);
        }
    </style>
</head>
<body>

<div class="container">
    <header class="header-section">
        <h1><span class="text-primary">Cat</span> Breeds</h1>
        <p>สำรวจโลกของเหล่าน้องแมว ค้นพบสายพันธุ์ที่ใช่และลักษณะนิสัยที่น่ารัก</p>
    </header>

    <div class="row g-4 pb-5">
        <?php if ($result->num_rows > 0): ?>
            <?php while($row = $result->fetch_assoc()): ?>
                <div class="col-md-6 col-lg-4">
                    <div class="cat-card h-100 shadow-sm">
                        <div class="img-container">
                            <?php 
                                // ใช้ basename เพื่อดึงเฉพาะชื่อไฟล์ ป้องกันปัญหา path ใน DB ผิด
                                $image_file = basename($row['image_url']); 
                            ?>
                            <img src="uploads/<?= htmlspecialchars($image_file) ?>" 
                                 class="cat-img" 
                                 alt="<?= htmlspecialchars($row['name_th']) ?>"
                                 onerror="this.src='https://via.placeholder.com/400x300?text=No+Image'">
                        </div>

                        <div class="card-body d-flex flex-column">
                            <h5 class="cat-name"><?= htmlspecialchars($row['name_th']) ?></h5>
                            <p class="text-muted small mb-2"><?= htmlspecialchars($row['name_en']) ?></p>
                            
                            <p class="cat-desc">
                                <?= strip_tags($row['description']) ?>
                            </p>

                            <div class="mt-auto">
                                <a href="detail.php?id=<?= $row['id'] ?>" class="btn-view w-100">
                                    ดูรายละเอียดเพิ่มเติม
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="col-12 text-center py-5">
                <div class="p-5 bg-white rounded-5 shadow-sm">
                    <h4 class="text-muted">ขออภัย ยังไม่มีข้อมูลสายพันธุ์แมวในขณะนี้</h4>
                    <p>กรุณากลับมาตรวจสอบใหม่อีกครั้ง</p>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<footer class="text-center py-4 text-muted">
    <small>© 2026 Cat Encyclopedia - All Rights Reserved</small>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>