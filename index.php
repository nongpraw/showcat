<?php include "db_connect.php"; ?>
<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>จัดการสายพันธุ์แมว</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-4">
<div class="card shadow">
  <div class="card-header d-flex justify-content-between align-items-center">
    <strong>รายการสายพันธุ์แมว</strong>
    <a href="form.php" class="btn btn-success btn-sm">+ เพิ่มข้อมูล</a>
  </div>

  <div class="card-body p-0">
    <table class="table table-hover mb-0 text-center align-middle">
      <thead class="table-primary">
        <tr>
          <th>ID</th>
          <th>รูป</th>
          <th>ชื่อ (TH)</th>
          <th>ชื่อ (EN)</th>
          <th>สถานะ</th>
        </tr>
      </thead>
      <tbody>
      <?php
      $res = $conn->query("SELECT * FROM CatBreeds ORDER BY id DESC");
      while($row = $res->fetch_assoc()):
      ?>
        <tr>
          <td><?= $row['id'] ?></td>
          <td>
            <?php if($row['image_url']): ?>
              <img src="uploads/<?= $row['image_url'] ?>" width="80">
            <?php endif; ?>
          </td>
          <td><?= $row['name_th'] ?></td>
          <td><?= $row['name_en'] ?></td>
          <td>
            <?= $row['is_visible'] ? 'แสดง' : 'ไม่แสดง' ?>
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
