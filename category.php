<?php
include 'includes/db.php';
include 'includes/header.php';

$slug = $_GET['slug'];

$cat = mysqli_query($conn,"SELECT * FROM categories WHERE slug='$slug'");
$category = mysqli_fetch_assoc($cat);
?>

<h2><?php echo $category['name']; ?></h2>

<div class="row">

<?php
$posts = mysqli_query($conn,"SELECT * FROM posts
WHERE category_id='".$category['id']."' ");

while($post = mysqli_fetch_assoc($posts)){
?>

<div class="col-md-4 mb-4">
<div class="card shadow">

<img src="uploads/<?php echo $post['image']; ?>" class="card-img-top">

<div class="card-body">
<h5><?php echo $post['title']; ?></h5>

<a href="post.php?slug=<?php echo $post['slug']; ?>" class="btn btn-primary">Read More</a>

</div>
</div>
</div>

<?php } ?>

</div>

<?php include 'includes/footer.php'; ?>