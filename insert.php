<?php
include 'db.php';
session_start();

if($_SERVER["REQUEST_METHOD"]==="POST"){

    $name=$_POST["name"];
    $desc=$_POST["desc"];
    $price=$_POST["price"];
    $category=$_POST["category"];

    $image=$_FILES["image"]["name"];
    $tmp=$_FILES["image"]["tmp_name"];

    move_uploaded_file($tmp,"uploads/".$image);

    $uid=$_SESSION["user_id"];

    $sql=$conn->prepare("insert into menu_items(item_name,description,price,category,image,user_id) values(?,?,?,?,?,?)");

    $sql->bind_param("ssds si",$name,$desc,$price,$category,$image,$uid);

    $sql->execute();

    header("location:home.php");
}
?>

<form method="POST" enctype="multipart/form-data">
<input name="name" placeholder="Item" class="form-control">
<input name="desc" placeholder="Description" class="form-control">
<input name="price" type="number" class="form-control">
<input name="category" class="form-control">
<input type="file" name="image" class="form-control">

<button class="btn btn-primary">Add</button>
</form>