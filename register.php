<?php
include 'db.php';

if($_SERVER["REQUEST_METHOD"]==="POST"){

    $name=$_POST["name"];
    $email=$_POST["email"];
    $password=password_hash($_POST["password"],PASSWORD_DEFAULT);

    $sql=$conn->prepare("insert into users(name,email,password) values(?,?,?)");
    $sql->bind_param("sss",$name,$email,$password);

    if($sql->execute()){
        header("location:login.php");
    }else{
        echo "Registration Failed";
    }
}
?>

<!doctype html>
<html>
<head>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5 border shadow p-4">
<h2 class="text-center">Register Admin</h2>

<form method="POST">

<input type="text" name="name" class="form-control mb-3" placeholder="Name">
<input type="email" name="email" class="form-control mb-3" placeholder="Email">
<input type="password" name="password" class="form-control mb-3" placeholder="Password">

<button class="btn btn-primary">Register</button>

</form>
</div>

</body>
</html>