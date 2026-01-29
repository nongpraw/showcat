<?php
include "db_connect.php";
$id = $_GET['id'];
$conn->query("DELETE FROM CatBreeds WHERE id=$id");
header("Location: admin_index.php");
