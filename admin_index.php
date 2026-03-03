<?php
include "db_connect.php";
$result = $conn->query("SELECT * FROM CatBreeds ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>Admin Panel - Show_cat2</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; font-family: 'Segoe UI', sans-serif; }
        .admin-header { background: #6366f1; color: white; padding: 40px 0; border-radius: 0 0 20px 20px; margin-bottom: 30px; }
        .cat-thumb { width: 80px; height: 60px; object-fit: cover; border-radius: 8px; background: #eee; }
    </style>
</head>
<body>
<div class="admin-header text-center">
    <h1>Admin Panel</h1>
    <p>จัดการข้อมูลสายพันธุ์แมว (Show_cat2)</p>
    <a href="form.php" class="btn btn-success rounded-pill px-4 shadow-sm">+ Add new breed</a>
</div>

<div class="container">
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-0">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">ID</th>
                        <th>Image</th>
                        <th>Name</th>
                        <th>Status</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td class="ps-4 align-middle"><?= $row['id'] ?></td>
                        <td class="align-middle">
                            <?php 
                                $img_name = basename($row['image_url']); 
                                $img_path = "uploads/" . $img_name;
                                $src = (!empty($img_name) && file_exists($img_path)) ? $img_path : "https://via.placeholder.com/80x60?text=No+Img";
                            ?>
                            <img src="<?= $src ?>" class="cat-thumb shadow-sm">
                        </td>
                        <td class="align-middle">
                            <div class="fw-bold"><?= htmlspecialchars($row['name_th']) ?></div>
                            <small class="text-muted"><?= htmlspecialchars($row['name_en']) ?></small>
                        </td>
                        <td class="align-middle">
                            <span class="badge rounded-pill <?= $row['is_visible'] ? 'bg-success' : 'bg-secondary' ?>">
                                <?= $row['is_visible'] ? 'Active' : 'Hidden' ?>
                            </span>
                        </td>
                        <td class="text-center align-middle">
                            <div class="btn-group border rounded-pill overflow-hidden bg-white shadow-sm">
                                <a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm text-white px-3">Edit</a>
                                <a href="delete.php?id=<?= $row['id'] ?>" class="btn btn-danger btn-sm px-3" onclick="return confirm('ลบหรือไม่?')">Delete</a>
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