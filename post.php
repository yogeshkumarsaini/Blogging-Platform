<?php
if(isset($_POST['add_comment'])){

    $user_name = $_POST['user_name'];
    $comment = $_POST['comment'];

    mysqli_query($conn,"INSERT INTO comments(post_id,user_name,comment)
    VALUES('".$post['id']."','$user_name','$comment')");
}
?>

<?php include 'includes/header.php'; ?>

<div class="row">
<div class="col-md-8 mx-auto">

<div class="card shadow">

<img src="uploads/<?php echo $post['image']; ?>" class="card-img-top">

<div class="card-body">

<h2><?php echo $post['title']; ?></h2>

<p>
Category:
<b><?php echo $post['category_name']; ?></b>
</p>

<p><?php echo $post['content']; ?></p>

</div>
</div>

<hr>

<h4>Comments</h4>

<?php
$comments = mysqli_query($conn,"SELECT * FROM comments
WHERE post_id='".$post['id']."'");

while($c = mysqli_fetch_assoc($comments)){
?>

<div class="card mb-2">
<div class="card-body">

<h6><?php echo $c['user_name']; ?></h6>
<p><?php echo $c['comment']; ?></p>

</div>
</div>

<?php } ?>

<hr>

<h4>Add Comment</h4>

<form method="POST">

<div class="mb-3">
<input type="text" name="user_name" class="form-control" placeholder="Your Name">
</div>

<div class="mb-3">
<textarea name="comment" class="form-control" rows="5"></textarea>
</div>

<button type="submit" name="add_comment" class="btn btn-primary">Submit</button>

</form>

</div>
</div>

<?php include 'includes/footer.php'; ?>