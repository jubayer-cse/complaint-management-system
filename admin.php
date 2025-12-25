<?php
include 'db_connect.php';
$result=mysqli_query($conn,"SELECT * FROM complaints");
echo "<h2>Admin Dashboard</h2><table>
<tr><th>ID</th><th>Name</th><th>Subject</th><th>Status</th><th>Action</th></tr>";
while($row=mysqli_fetch_assoc($result)){
echo "<tr>
<td>{$row['id']}</td>
<td>{$row['name']}</td>
<td>{$row['subject']}</td>
<td>{$row['status']}</td>
<td>
<a href='update.php?id={$row['id']}'>Resolve</a> |
<a href='delete.php?id={$row['id']}'>Delete</a>
</td>
</tr>";
}
echo "</table>";
?>