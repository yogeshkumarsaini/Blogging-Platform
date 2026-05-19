<?php
session_start();

include '../includes/db.php';
include '../includes/functions.php';

if(!isset($_SESSION['user_id'])){
    header("Location: ../login.php");
}

$id = $_GET['id'];

$result = mysqli_query($conn, "SELECT * FROM posts WHERE id='$id'");
$post = mysqli_fetch_assoc($result);

if(isset($_POST['update_post'])){

    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $slug = createSlug($title);

    $content = mysqli_real_escape_string($conn, $_POST['content']);
    $category_id = $_POST['category_id'];

    // Old Image
    $image = $post['image'];

    // New Image Upload
    if($_FILES['image']['name'] != ''){

        $new_image = $_FILES['image']['name'];
        $tmp = $_FILES['image']['tmp_name'];

        move_uploaded_file($tmp, "../uploads/".$new_image);

        $image = $new_image;
    }

    $update = "UPDATE posts SET
    title='$title',
    slug='$slug',
    content='$content',
    category_id='$category_id',
    image='$image'
    WHERE id='$id'";

    mysqli_query($conn, $update);

    header("Location: posts.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Post</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="../assets/style.css">

</head>
<body>

<div class="container mt-5">

<div class="card shadow">

<div class="card-header bg-warning text-dark">
<h3>Edit Blog Post</h3>
</div>

<div class="card-body">

<form method="POST" enctype="multipart/form-data">

<div class="mb-3">
<label>Title</label>

<input type="text"
name="title"
value="<?php echo $post['title']; ?>"
class="form-control"
required>
</div>

<div class="mb-3">
<label>Category</label>

<select name="category_id" class="form-control">

<?php
$cat = mysqli_query($conn, "SELECT * FROM categories");

while($c = mysqli_fetch_assoc($cat)){
?>

<option value="<?php echo $c['id']; ?>"
<?php if($c['id'] == $post['category_id']) echo 'selected'; ?>>

<?php echo $c['name']; ?>

</option>

<?php } ?>

</select>
</div>

<div class="mb-3">
<label>Content</label>

<textarea name="content"
rows="8"
class="form-control"
required><?php echo $post['content']; ?></textarea>
</div>

<div class="mb-3">
<label>Current Image</label>
<br>

<img src="../uploads/<?php echo $post['image']; ?>"
width="150"
class="img-thumbnail">
</div>

<div class="mb-3">
<label>New Image</label>

<input type="file"
name="image"
class="form-control">
</div>

<button type="submit"
name="update_post"
class="btn btn-success">

Update Post

</button>

<a href="posts.php" class="btn btn-secondary">
Back
</a>

</form>

</div>
</div>
</div>

</body>
</html>