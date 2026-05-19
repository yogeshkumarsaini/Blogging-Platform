<?php
session_start();

if(!isset($_SESSION['user_id'])){
    header("Location: ../login.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

<div class="d-flex justify-content-between">
<h2>Welcome <?php echo $_SESSION['name']; ?></h2>
<a href="logout.php" class="btn btn-danger">Logout</a>
</div>

<hr>

<a href="add-post.php" class="btn btn-primary">Add Post</a>
<a href="posts.php" class="btn btn-success">Manage Posts</a>
<a href="categories.php" class="btn btn-warning">Categories</a>
<a href="comments.php" class="btn btn-info">Comments</a>

</div>

</body>
</html>