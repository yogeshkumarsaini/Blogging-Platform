<?php
include '../includes/db.php';
?>

<!DOCTYPE html>
<html>
<head>
<title>Comments</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

<h2>All Comments</h2>

<table class="table table-bordered">
<tr>
<th>ID</th>
<th>User</th>
<th>Comment</th>
<th>Date</th>
</tr>

<?php
$result = mysqli_query($conn,"SELECT * FROM comments ORDER BY id DESC");

while($row = mysqli_fetch_assoc($result)){
?>

<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['user_name']; ?></td>
<td><?php echo $row['comment']; ?></td>
<td><?php echo $row['created_at']; ?></td>
</tr>

<?php } ?>

</table>

</div>

</body>
</html>