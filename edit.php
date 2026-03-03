<?php
include "db_connect.php";
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$row = $conn->query("SELECT * FROM CatBreeds WHERE id=$id")->fetch_assoc();
if (!$row) exit("Data not found");
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>Edit Cat Breed - Full Info</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: linear-gradient(120deg,#e0e7ff,#fef3c7); min-height: 100vh; font-family: 'Segoe UI', Tahoma, sans-serif; }
        .preview-img { width: 100%; max-height: 350px; object-fit: cover; border-radius: 16px; box-shadow: 0 10px 20px rgba(0,0,0,0.1); border: 4px solid #fff; }
        .edit-card { border-radius: 22px; border: none; box-shadow: 0 15px 35px rgba(0,0,0,0.1); }
        .form-label { font-weight: 600; color: #4b5563; margin-top: 10px; }
        .card-header { background: linear-gradient(90deg,#6366f1,#22c55e); border-radius: 22px 22px 0 0 !important; }
    </style>
</head>
<body>
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card edit-card">
                <div class="card-header text-white text-center py-4">
                    <h3 class="mb-0">แก้ไขข้อมูลสายพันธุ์แมว</h3>
                    <p class="mb-0 opacity-75">จัดการรายละเอียดข้อมูลให้ครบถ้วน</p>
                </div>
                <div class="card-body p-4 p-md-5">
                    
                    <div class="mb-4 text-center">
                        <?php 
                            $img_name = basename($row['image_url']);
                            $current_img = "uploads/" . $img_name;
                            // ตรวจสอบว่ามีไฟล์จริงหรือไม่
                            $display_img = (!empty($img_name) && file_exists($current_img)) ? $current_img : "https://via.placeholder.com/600x350?text=No+Current+Image";
                        ?>
                        <img id="imagePreview" src="<?= $display_img ?>" class="preview-img mb-2">
                        <div class="text-muted small mt-2">รูปภาพปัจจุบัน: <?= htmlspecialchars($img_name) ?></div>
                    </div>

                    <form action="update.php" method="post" enctype="multipart/form-data">
                        <input type="hidden" name="id" value="<?= $row['id'] ?>">
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">ชื่อสายพันธุ์ (ภาษาไทย)</label>
                                <input type="text" name="name_th" class="form-control" value="<?= htmlspecialchars($row['name_th']) ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">ชื่อสายพันธุ์ (English)</label>
                                <input type="text" name="name_en" class="form-control" value="<?= htmlspecialchars($row['name_en']) ?>" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">รายละเอียด (Description)</label>
                            <textarea name="description" class="form-control" rows="4" required><?= htmlspecialchars($row['description']) ?></textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">ลักษณะเด่น (Characteristics)</label>
                            <textarea name="characteristics" class="form-control" rows="3"><?= htmlspecialchars($row['characteristics']) ?></textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">การดูแล (Care Instructions)</label>
                            <textarea name="care_instructions" class="form-control" rows="3"><?= htmlspecialchars($row['care_instructions']) ?></textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">เปลี่ยนรูปภาพ (ปล่อยว่างไว้ถ้าไม่ต้องการเปลี่ยน)</label>
                            <input type="file" name="image" id="imageInput" class="form-control" accept="image/*">
                        </div>

                        <div class="mb-4">
                            <label class="form-label">สถานะการแสดงผล</label>
                            <select name="is_visible" class="form-select">
                                <option value="1" <?= $row['is_visible'] == 1 ? 'selected' : '' ?>>Active (แสดงหน้าเว็บ)</option>
                                <option value="0" <?= $row['is_visible'] == 0 ? 'selected' : '' ?>>Hidden (ซ่อน)</option>
                            </select>
                        </div>

                        <hr class="my-4">

                        <div class="d-flex justify-content-between align-items-center">
                            <a href="admin_index.php" class="btn btn-outline-secondary px-4 rounded-pill">ยกเลิก</a>
                            <button type="submit" class="btn btn-primary px-5 rounded-pill shadow">บันทึกข้อมูล</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // สคริปต์ Preview รูปภาพใหม่ทันทีเมื่อมีการเลือกไฟล์
    const imageInput = document.getElementById('imageInput');
    const imagePreview = document.getElementById('imagePreview');

    imageInput.onchange = evt => {
        const [file] = imageInput.files;
        if (file) {
            imagePreview.src = URL.createObjectURL(file);
        }
    }
</script>
</body>
</html>