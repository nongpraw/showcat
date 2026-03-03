<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>Add New Cat Breed</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: linear-gradient(120deg,#dbeafe,#fef3c7); font-family:'Segoe UI',sans-serif; }
        .form-card { border:none; border-radius:24px; box-shadow:0 20px 45px rgba(0,0,0,.15); }
        .form-header { background: linear-gradient(90deg,#3b82f6,#22c55e); color:#fff; padding:28px; }
        #imagePreview { width: 100%; max-height: 250px; object-fit: cover; border-radius: 14px; display: none; margin-bottom: 15px; border: 2px dashed #d1d5db; }
    </style>
</head>
<body>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card form-card">
                <div class="form-header text-center">
                    <h3>Add New Cat Breed</h3>
                    <p class="mb-0 opacity-75">เพิ่มข้อมูลสายพันธุ์แมวใหม่</p>
                </div>
                <div class="card-body p-4">
                    <form action="save.php" method="post" enctype="multipart/form-data">
                        
                        <div class="text-center">
                            <img id="imagePreview" src="#" alt="Image Preview">
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Name (Thai)</label>
                                <input type="text" name="name_th" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Name (English)</label>
                                <input type="text" name="name_en" class="form-control" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Description</label>
                            <textarea name="description" class="form-control" rows="3" required></textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Characteristics</label>
                            <textarea name="characteristics" class="form-control" rows="2"></textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Care Instructions</label>
                            <textarea name="care_instructions" class="form-control" rows="2"></textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Image (รูปภาพ)</label>
                            <input type="file" name="image" id="imageInput" class="form-control" accept="image/*" required>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Status</label>
                            <select name="is_visible" class="form-select">
                                <option value="1">Active (แสดงหน้าเว็บ)</option>
                                <option value="0">Hidden (ซ่อน)</option>
                            </select>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="admin_index.php" class="btn btn-outline-secondary px-4">Cancel</a>
                            <button type="submit" class="btn btn-primary px-4">Save Breed</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // สคริปต์โชว์รูปทันทีที่เลือกไฟล์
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