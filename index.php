<?php include 'includes/db.php'; ?>
<?php include 'includes/header.php'; ?>

<h2 class="mb-4">Latest Blog Posts</h2>

<div class="row">

<?php
$query = "SELECT posts.*, categories.name AS category_name
FROM posts
LEFT JOIN categories ON posts.category_id = categories.id
ORDER BY posts.id DESC";

$result = mysqli_query($conn,$query);

while($row = mysqli_fetch_assoc($result)){
?>

<div class="col-md-4 mb-4">
<div class="card shadow h-100">

<img src="uploads/<?php echo $row['image']; ?>" class="card-img-top" height="220">

<div class="card-body">

<h5><?php echo $row['title']; ?></h5>

<p>
Category:
<b><?php echo $row['category_name']; ?></b>
</p>

<a href="post.php?slug=<?php echo $row['slug']; ?>" class="btn btn-primary">Read More</a>

</div>
</div>
</div>

<?php } ?>

</div>

<?php include 'includes/footer.php'; ?>