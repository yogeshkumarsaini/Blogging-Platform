<?php
include '../includes/db.php';
include '../includes/functions.php';

if(isset($_POST['add_category'])){

    $name = $_POST['name'];
    $slug = createSlug($name);

    $query = "INSERT INTO categories(name,slug)
    VALUES('$name','$slug')";

    mysqli_query($conn,$query);
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Categories</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

<h2>Categories</h2>

<form method="POST">

<div class="mb-3">
<input type="text" name="name" class="form-control" placeholder="Category Name">
</div>

<button type="submit" name="add_category" class="btn btn-primary">Add Category</button>

</form>

<hr>

<table class="table table-bordered">
<tr>
<th>ID</th>
<th>Name</th>
<th>Slug</th>
</tr>

<?php
$result = mysqli_query($conn,"SELECT * FROM categories");

while($row = mysqli_fetch_assoc($result)){
?>
<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['name']; ?></td>
<td><?php echo $row['slug']; ?></td>
</tr>
<?php } ?>

</table>

</div>
</body>
</html>