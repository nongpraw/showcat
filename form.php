<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>Add Cat Breed</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    background: linear-gradient(120deg,#dbeafe,#fef3c7);
    font-family:'Segoe UI',Tahoma,sans-serif;
}

/* Card */
.form-card{
    border:none;
    border-radius:24px;
    box-shadow:0 20px 45px rgba(0,0,0,.15);
    overflow:hidden;
}

/* Header */
.form-header{
    background: linear-gradient(90deg,#3b82f6,#22c55e);
    color:#fff;
    padding:28px 32px;
}

.form-header h3{
    margin:0;
    font-weight:700;
}

/* Body */
.form-body{
    padding:32px;
}

/* Labels */
.form-label{
    font-weight:600;
    color:#374151;
}

/* Inputs */
.form-control,
.form-select{
    border-radius:14px;
    padding:12px 14px;
    border:1px solid #d1d5db;
}

.form-control:focus,
.form-select:focus{
    border-color:#6366f1;
    box-shadow:0 0 0 .2rem rgba(99,102,241,.25);
}

/* ปรับแต่งส่วน Preview รูปภาพ */
#imagePreview {
    width: 100%;
    max-height: 250px;
    object-fit: cover;
    border-radius: 14px;
    display: none; /* ซ่อนไว้ก่อนจนกว่าจะเลือกรูป */
    margin-bottom: 15px;
    border: 2px dashed #d1d5db;
}

/* Buttons */
.btn-save{
    background:#3b82f6;
    color:#fff;
    border-radius:30px;
    padding:12px 34px;
    border: none;
    transition: 0.3s;
}

.btn-save:hover{
    background:#2563eb;
    transform: translateY(-2px);
}

.btn-cancel{
    border-radius:30px;
    padding:12px 34px;
}
</style>
</head>

<body>

<div class="container py-5">
<div class="row justify-content-center">
<div class="col-lg-8 col-xl-7">

<div class="card form-card">

<div class="form-header text-center">
    <h3>Add New Cat Breed</h3>
    <p class="mb-0 opacity-75">เพิ่มข้อมูลสายพันธุ์แมวใหม่เข้าสู่ระบบ</p>
</div>

<div class="form-body">

<form action="save.php" method="post" enctype="multipart/form-data">

    <div class="text-center">
        <img id="imagePreview" src="#" alt="Image Preview">
    </div>

    <div class="row">
        <div class="col-md-6 mb-3">
            <label class="form-label">Name (Thai)</label>
            <input type="text" name="name_th" class="form-control" placeholder="เช่น แมววิเชียรมาศ" required>
        </div>

        <div class="col-md-6 mb-3">
            <label class="form-label">Name (English)</label>
            <input type="text" name="name_en" class="form-control" placeholder="เช่น Siamese Cat" required>
        </div>
    </div>

    <div class="mb-3">
        <label class="form-label">Description (รายละเอียด)</label>
        <textarea name="description" class="form-control" rows="3" placeholder="ประวัติความเป็นมา..." required></textarea>
    </div>

    <div class="mb-3">
        <label class="form-label">Characteristics (ลักษณะเด่น)</label>
        <textarea name="characteristics" class="form-control" rows="2" placeholder="นิสัยหรือลักษณะภายนอก..."></textarea>
    </div>

    <div class="mb-3">
        <label class="form-label">Care Instructions (การดูแล)</label>
        <textarea name="care_instructions" class="form-control" rows="2" placeholder="วิธีการเลี้ยงดูที่เหมาะสม..."></textarea>
    </div>

    <div class="mb-3">
        <label class="form-label">Image (รูปภาพ)</label>
        <input type="file" name="image" id="imageInput" class="form-control" accept="image/*" required>
        <small class="text-muted">* แนะนำรูปทรงสี่เหลี่ยมแนวนอน</small>
    </div>

    <div class="mb-4">
        <label class="form-label">Status (การแสดงผล)</label>
        <select name="is_visible" class="form-select">
            <option value="1">Active (แสดงหน้าเว็บ)</option>
            <option value="0">Hidden (ซ่อนไว้ก่อน)</option>
        </select>
    </div>

    <div class="d-flex justify-content-between pt-2">
        <a href="admin_index.php" class="btn btn-outline-secondary btn-cancel">
            Cancel
        </a>
        <button type="submit" class="btn btn-save shadow-sm">
            Save Breed
        </button>
    </div>

</form>

</div>
</div>

</div>
</div>
</div>

<script>
    const imageInput = document.getElementById('imageInput');
    const imagePreview = document.getElementById('imagePreview');

    imageInput.onchange = evt => {
        const [file] = imageInput.files;
        if (file) {
            imagePreview.src = URL.createObjectURL(file);
            imagePreview.style.display = 'block';
        }
    }
</script>

</body>
</html>