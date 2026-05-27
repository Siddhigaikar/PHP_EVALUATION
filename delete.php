<?php
include 'db.php';

$id=$_GET['id'];

$conn->query("delete from menu_items where id=$id");

header("location:home.php");
?>