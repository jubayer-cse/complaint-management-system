<?php
include 'db_connect.php';
$sql="INSERT INTO complaints(name,email,subject,description) VALUES(
'$_POST[name]','$_POST[email]','$_POST[subject]','$_POST[description]')";
mysqli_query($conn,$sql);
echo "<h2>Complaint Submitted Successfully</h2>";
?>