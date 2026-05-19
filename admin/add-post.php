<?php
session_start();

include '../includes/db.php';
include '../includes/functions.php';

if(!isset($_SESSION['user_id'])){
    header("Location: ../login.php");
    exit();
}

if(isset($_POST['add_post'])){

    $title = mysqli_real_escape_string($conn, $_POST['title']);

    $slug = createSlug($title);

    $content = mysqli_real_escape_string($conn, $_POST['content']);

    $category_id = $_POST['category_id'];

    // Image Upload
    $image = $_FILES['image']['name'];
    $tmp = $_FILES['image']['tmp_name'];

    if($image != ''){
        move_uploaded_file($tmp, "../uploads/".$image);
    }

    $query = "INSERT INTO posts
    (user_id, category_id, title, slug, content, image)
    VALUES
    (
        '".$_SESSION['user_id']."',
        '$category_id',
        '$title',
        '$slug',
        '$content',
        '$image'
    )";

    mysqli_query($conn, $query);

    echo "
    <div class='alert alert-success text-center'>
        Post Added Successfully
    </div>
    ";
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Add Post</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="../assets/style.css">

</head>
<body>

<div class="container mt-5">

<div class="card shadow">

<div class="card-header bg-primary text-white">
<h3>Add Blog Post</h3>
</div>

<div class="card-body">

<form method="POST" enctype="multipart/form-data">

<div class="mb-3">
<label>Title</label>

<input
type="text"
name="title"
class="form-control"
required>
</div>

<div class="mb-3">
<label>Category</label>

<select name="category_id" class="form-control" required>

<?php
$cat = mysqli_query($conn,"SELECT * FROM categories");

while($c = mysqli_fetch_assoc($cat)){
?>

<option value="<?php echo $c['id']; ?>">

<?php echo $c['name']; ?>

</option>

<?php } ?>

</select>
</div>

<div class="mb-3">
<label>Content</label>

<textarea
name="content"
rows="8"
class="form-control"
required></textarea>
</div>

<div class="mb-3">
<label>Image</label>

<input
type="file"
name="image"
class="form-control">
</div>

<button
type="submit"
name="add_post"
class="btn btn-success">

Publish

</button>

<a href="dashboard.php" class="btn btn-secondary">
Back
</a>

</form>

</div>
</div>

</div>

</body>
</html>