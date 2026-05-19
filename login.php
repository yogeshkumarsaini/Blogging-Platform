<?php
session_start();
include 'includes/db.php';

if(isset($_POST['login'])){

    $email = $_POST['email'];
    $password = $_POST['password'];

    $query = "SELECT * FROM users WHERE email='$email'";
    $result = mysqli_query($conn,$query);

    if(mysqli_num_rows($result) > 0){

        $user = mysqli_fetch_assoc($result);

        if(password_verify($password, $user['password'])){

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['name'] = $user['name'];

            header("Location: admin/dashboard.php");
        }
        else{
            echo "Invalid Password";
        }
    }
    else{
        echo "User Not Found";
    }
}
?>

<?php include 'includes/header.php'; ?>

<div class="row justify-content-center">
<div class="col-md-6">

<div class="card shadow">
<div class="card-header bg-success text-white">
<h4>Login</h4>
</div>

<div class="card-body">
<form method="POST">

<div class="mb-3">
<label>Email</label>
<input type="email" name="email" class="form-control" required>
</div>

<div class="mb-3">
<label>Password</label>
<input type="password" name="password" class="form-control" required>
</div>

<button type="submit" name="login" class="btn btn-success">Login</button>

</form>
</div>
</div>
</div>
</div>

<?php include 'includes/footer.php'; ?>