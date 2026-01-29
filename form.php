<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>เพิ่มข้อมูลสายพันธุ์แมว</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
<div class="card shadow col-md-8 mx-auto">
  <div class="card-header bg-primary text-white">
    <h5 class="mb-0">เพิ่มข้อมูลสายพันธุ์แมว</h5>
  </div>

  <div class="card-body">
    <form action="save.php" method="post" enctype="multipart/form-data">

      <div class="mb-3">
        <label class="form-label">ชื่อสายพันธุ์ (ไทย)</label>
        <input type="text" name="name_th" class="form-control" required>
      </div>

      <div class="mb-3">
        <label class="form-label">ชื่อสายพันธุ์ (อังกฤษ)</label>
        <input type="text" name="name_en" class="form-control" required>
      </div>

      <div class="mb-3">
        <label class="form-label">คำอธิบาย</label>
        <textarea name="description" class="form-control" rows="3" required></textarea>
      </div>

      <div class="mb-3">
        <label class="form-label">ลักษณะและพฤติกรรม</label>
        <textarea name="characteristics" class="form-control" rows="3"></textarea>
      </div>

      <div class="mb-3">
        <label class="form-label">คำแนะนำการเลี้ยงดู</label>
        <textarea name="care_instructions" class="form-control" rows="3"></textarea>
      </div>

      <div class="mb-3">
        <label class="form-label">รูปภาพสายพันธุ์แมว</label>
        <input type="file" name="image" class="form-control" accept="image/*">
      </div>

      <div class="mb-3">
        <label class="form-label">สถานะการแสดงผล</label>
        <select name="is_visible" class="form-select">
          <option value="1">แสดง</option>
          <option value="0">ไม่แสดง</option>
        </select>
      </div>

      <button type="submit" class="btn btn-primary w-100">บันทึกข้อมูล</button>
    </form>
  </div>
</div>
</div>

</body>
</html>
