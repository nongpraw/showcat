<?php
include "db_connect.php";

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$result = $conn->query("SELECT * FROM CatBreeds WHERE id=$id");

if ($result->num_rows === 0) {
    echo "<h3 style='text-align:center'>Data not found</h3>";
    exit;
}
$row = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>Edit Cat Breed</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    background: linear-gradient(120deg,#e0e7ff,#fef3c7);
    font-family:'Segoe UI',Tahoma,sans-serif;
}

/* Main card */
.edit-card{
    border:none;
    border-radius:22px;
    box-shadow:0 20px 40px rgba(0,0,0,.15);
    overflow:hidden;
}

/* Header */
.edit-header{
    background: linear-gradient(90deg,#6366f1,#22c55e);
    color:#fff;
    padding:25px 30px;
}

/* Image preview */
.preview-img{
    width:100%;
    height:300px; /* ปรับให้สูงขึ้นนิดหน่อยให้เห็นรูปชัดๆ */
    object-fit:cover;
    border-radius:16px;
    box-shadow:0 10px 20px rgba(0,0,0,.2);
    background-color: #f8f9fa;
}

/* Form controls */
.form-control,
.form-select{
    border-radius:14px;
    padding:12px 14px;
}

.form-label{
    font-weight:600;
    color:#374151;
}

/* Buttons */
.btn-save{
    background:#6366f1;
    color:#fff;
    border-radius:30px;
    padding:12px 30px;
    border: none;
}

.btn-save:hover{
    background:#4f46e5;
    color:#fff;
}

.btn-cancel{
    border-radius:30px;
    padding:12px 30px;
}
</style>
</head>

<body>

<div class="container py-5">
<div class="row justify-content-center">
<div class="col-lg-8">

<div class="card edit-card">

<div class="edit-header text-center">
    <h3 class="mb-1">Edit Cat Breed Information</h3>
    <p class="mb-0 opacity-75">แก้ไขข้อมูลและจัดการการมองเห็นของสายพันธุ์แมว</p>
</div>

<div class="card-body p-4 p-md-5">

<div class="mb-4 text-center">
    <?php 
        // ใช้ basename ดึงแค่ชื่อไฟล์ออกมา เพื่อแก้ปัญหารูปงานเก่าไม่ขึ้น
        $clean_img = basename($row['image_url']); 
    ?>
    <img src="uploads/<?= htmlspecialchars($clean_img) ?>"
         class="preview-img"
         onerror="this.src='https://via.placeholder.com/600x300?text=No+Image+Found'">
    <div class="mt-2 text-muted small">รูปภาพปัจจุบัน</div>
</div>

<form action="update.php" method="post" enctype="multipart/form-data">

<input type="hidden" name="id" value="<?= $row['id'] ?>">

<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label">Name (Thai)</label>
        <input type="text" name="name_th" class="form-control"
               value="<?= htmlspecialchars($row['name_th']) ?>" required>
    </div>

    <div class="col-md-6 mb-3">
        <label class="form-label">Name (English)</label>
        <input type="text" name="name_en" class="form-control"
               value="<?= htmlspecialchars($row['name_en']) ?>" required>
    </div>
</div>

<div class="mb-3">
    <label class="form-label">Description (ประวัติ/รายละเอียด)</label>
    <textarea name="description" class="form-control" rows="4" required><?= htmlspecialchars($row['description']) ?></textarea>
</div>

<div class="mb-3">
    <label class="form-label">Characteristics (ลักษณะเด่น)</label>
    <textarea name="characteristics" class="form-control" rows="2"><?= htmlspecialchars($row['characteristics']) ?></textarea>
</div>

<div class="mb-3">
    <label class="form-label">Care Instructions (การดูแล)</label>
    <textarea name="care_instructions" class="form-control" rows="2"><?= htmlspecialchars($row['care_instructions']) ?></textarea>
</div>

<div class="mb-3">
    <label class="form-label">Change Image (อัปโหลดรูปใหม่)</label>
    <input type="file" name="image" class="form-control" accept="image/*">
    <small class="text-muted">* ปล่อยว่างไว้หากไม่ต้องการเปลี่ยนรูปภาพ</small>
</div>

<div class="mb-4">
    <label class="form-label">Status (สถานะการแสดงผล)</label>
    <select name="is_visible" class="form-select">
        <option value="1" <?= $row['is_visible'] == 1 ? 'selected' : '' ?>>Active (แสดง)</option>
        <option value="0" <?= $row['is_visible'] == 0 ? 'selected' : '' ?>>Hidden (ซ่อน)</option>
    </select>
</div>

<hr class="my-4">

<div class="d-flex justify-content-between align-items-center">
    <a href="admin_index.php" class="btn btn-outline-secondary btn-cancel">
        Cancel
    </a>
    <button type="submit" class="btn btn-save shadow-sm">
        Save changes
    </button>
</div>

</form>

</div>
</div>

</div>
</div>
</div>

</body>
</html>