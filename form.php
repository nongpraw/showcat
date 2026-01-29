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

/* Buttons */
.btn-save{
    background:#3b82f6;
    color:#fff;
    border-radius:30px;
    padding:12px 34px;
}

.btn-save:hover{
    background:#2563eb;
    color:#fff;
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

<!-- Header -->
<div class="form-header">
    <h3>Add New Cat Breed</h3>
    <small>Fill in the information below</small>
</div>

<!-- Body -->
<div class="form-body">

<form action="save.php" method="post" enctype="multipart/form-data">

<div class="mb-3">
    <label class="form-label">Name (Thai)</label>
    <input type="text" name="name_th" class="form-control" required>
</div>

<div class="mb-3">
    <label class="form-label">Name (English)</label>
    <input type="text" name="name_en" class="form-control" required>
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
    <label class="form-label">Image</label>
    <input type="file" name="image" class="form-control">
</div>

<div class="mb-4">
    <label class="form-label">Status</label>
    <select name="is_visible" class="form-select">
        <option value="1">Active</option>
        <option value="0">Hidden</option>
    </select>
</div>

<div class="d-flex justify-content-between">
    <a href="admin_index.php" class="btn btn-outline-secondary btn-cancel">
        Cancel
    </a>
    <button type="submit" class="btn btn-save">
        Save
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
