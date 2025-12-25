<?php
include 'db_connect.php';
$id=$_GET['id'];
mysqli_query($conn,"DELETE FROM complaints WHERE id=$id");
header("Location: admin.php");
?>