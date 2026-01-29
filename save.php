<?php
include "db_connect.php";

if (!is_dir("uploads")) mkdir("uploads");

$image = null;
if (!empty($_FILES['image']['name'])) {
    $image = time()."_".$_FILES['image']['name'];
    move_uploaded_file($_FILES['image']['tmp_name'], "uploads/".$image);
}

$stmt = $conn->prepare(
"INSERT INTO CatBreeds
(name_th,name_en,description,characteristics,care_instructions,image_url,is_visible)
VALUES (?,?,?,?,?,?,?)"
);

$stmt->bind_param(
"ssssssi",
$_POST['name_th'],
$_POST['name_en'],
$_POST['description'],
$_POST['characteristics'],
$_POST['care_instructions'],
$image,
$_POST['is_visible']
);
$stmt->execute();

header("Location: admin_index.php");
