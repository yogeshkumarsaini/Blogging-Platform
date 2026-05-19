<?php
include '../includes/db.php';
?>

<!DOCTYPE html>
<html>
<head>
<title>Posts</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

<h2>All Posts</h2>

<table class="table table-bordered table-striped">
<tr>
<th>ID</th>
<th>Title</th>
<th>Image</th>
<th>Created</th>
<th>Action</th>
</tr>

<?php
$query = "SELECT * FROM posts ORDER BY id DESC";
$result = mysqli_query($conn,$query);

while($row = mysqli_fetch_assoc($result)){
?>
<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['title']; ?></td>
<td>
<img src="../uploads/<?php echo $row['image']; ?>" width="100">
</td>
<td><?php echo $row['created_at']; ?></td>
<td>
<a href="edit-post.php?id=<?php echo $row['id']; ?>" class="btn btn-primary btn-sm">Edit</a>
<a href="delete-post.php?id=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm">Delete</a>
</td>
</tr>
<?php } ?>

</table>

</div>
</body>
</html>