<?php
include "db_connect.php";
// ดึงข้อมูลทั้งหมดจาก CatBreeds
$result = $conn->query("SELECT * FROM CatBreeds ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>Admin Panel - Manage Cat Breeds</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    background: linear-gradient(120deg,#eef2ff,#f8fafc);
    font-family:'Segoe UI', Tahoma, sans-serif;
}

/* Header */
.admin-header{
    background: linear-gradient(90deg,#4338ca,#6366f1);
    color:#fff;
    padding:30px;
    border-radius:20px;
    margin-bottom:30px;
}

/* Card */
.card{
    border:none;
    border-radius:18px;
    box-shadow:0 10px 25px rgba(0,0,0,.08);
}

/* Table */
.table thead{
    background:#f1f5f9;
}

.table th{
    color:#334155;
    font-weight:600;
}

.table td{
    vertical-align:middle;
}

/* ปรับแต่งรูปภาพในตารางให้เต็มกรอบ */
.table img{
    width:90px;
    height:65px;
    object-fit: cover; /* ทำให้รูปเต็มกรอบพอดี ไม่เบี้ยว */
    border-radius:10px;
    box-shadow:0 4px 10px rgba(0,0,0,.15);
    background-color: #eee;
}

/* Status badge */
.badge-active{
    background:#22c55e;
    padding:6px 12px;
}

.badge-hidden{
    background:#64748b;
    padding:6px 12px;
}

/* Buttons */
.btn-add{
    background:#22c55e;
    color:#fff;
    border-radius:30px;
    padding:10px 20px;
    text-decoration: none;
}

.btn-add:hover{
    background:#16a34a;
    color:#fff;
}

.btn-action{
    border-radius:20px;
    padding:6px 14px;
    font-size:14px;
}
</style>
</head>

<body>

<div class="container py-4">

<div class="admin-header d-flex justify-content-between align-items-center">
    <div>
        <h2 class="mb-1">Admin Panel</h2>
        <p class="mb-0">Manage cat breed information</p>
    </div>
    <a href="form.php" class="btn btn-add shadow-sm">
        + Add new breed
    </a>
</div>

<div class="card shadow-sm">
<div class="card-body">

<table class="table table-hover text-center align-middle">
<thead>
<tr>
    <th>ID</th>
    <th>Image</th>
    <th>Name</th>
    <th>Status</th>
    <th>Actions</th>
</tr>
</thead>

<tbody>
<?php while($row = $result->fetch_assoc()): ?>
<tr>
    <td><?= $row['id'] ?></td>

    <td>
        <?php 
            /* แก้ปัญหาตรงนี้: ใช้ basename() เพื่อดึงเฉพาะชื่อไฟล์ 
               เช่น 'cat_1/cat.jpg' จะเหลือแค่ 'cat.jpg' 
            */
            $image_file = basename($row['image_url']); 
            $image_path = "uploads/" . $image_file;
        ?>
        <img src="<?= $image_path ?>"
             onerror="this.src='https://via.placeholder.com/90x65?text=No+Image'">
    </td>

    <td class="text-start">
        <strong><?= htmlspecialchars($row['name_th']) ?></strong><br>
        <small class="text-muted"><?= htmlspecialchars($row['name_en']) ?></small>
    </td>

    <td>
        <?php if($row['is_visible']): ?>
            <span class="badge badge-active text-white rounded-pill">Active</span>
        <?php else: ?>
            <span class="badge badge-hidden text-white rounded-pill">Hidden</span>
        <?php endif; ?>
    </td>

    <td>
        <div class="btn-group gap-1">
            <a href="edit.php?id=<?= $row['id'] ?>" 
               class="btn btn-warning btn-sm btn-action">
               Edit
            </a>

            <a href="toggle.php?id=<?= $row['id'] ?>" 
               class="btn btn-info btn-sm btn-action text-white">
               Toggle
            </a>

            <a href="delete.php?id=<?= $row['id'] ?>" 
               class="btn btn-danger btn-sm btn-action"
               onclick="return confirm('คุณแน่ใจหรือไม่ที่จะลบรายการนี้?')">
               Delete
            </a>
        </div>
    </td>
</tr>
<?php endwhile; ?>
</tbody>
</table>

</div>
</div>

</div>

</body>
</html>