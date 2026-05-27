<?php
session_start();
include "db.php";

if(!isset($_SESSION["user_id"])){
    header("location:login.php");
    exit();
}
?>

<!doctype html>
<html>
<head>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
.card:hover{transform:scale(1.03); transition:0.3s;}

.table-header{
    background: linear-gradient(270deg,#ff4e50,#1f1c2c,#24c6dc);
    color:white;
    animation:move 6s infinite;
}

@keyframes move{
    0%{background-position:0%;}
    50%{background-position:100%;}
    100%{background-position:0%;}
}
</style>
</head>

<body>

<nav class="navbar navbar-dark bg-dark">
<div class="container">
<a class="navbar-brand">Restaurant Admin</a>

<div>
<a href="insert.php" class="btn btn-success">Add Menu</a>
<a href="pdf.php" class="btn btn-warning">Export PDF</a>
<a href="logout.php" class="btn btn-danger">Logout</a>
</div>

</div>
</nav>


<div class="container mt-3">
<div id="c" class="carousel slide" data-bs-ride="carousel">

<div class="carousel-inner">
<div class="carousel-item active">
<img src="https://www.yummytummyaarthi.com/wp-content/uploads/2022/11/red-sauce-pasta-1.jpg" class="d-block w-100"
height=900
width=300>

</div>

<div class="carousel-item">
<img src="https://content.jdmagicbox.com/v2/comp/mumbai/k9/022pxx22.xx22.220811094333.w9k9/catalogue/the-royal-thali-pure-veg-andheri-east-mumbai-north-indian-delivery-restaurants-y6dsqh4upa.jpg" class="d-block w-100
height=900
width=300">
</div>

<div class="carousel-item">
<img src="https://www.tasteofhome.com/wp-content/uploads/2019/05/Fried-Ice-Cream-Dessert-Bars-_EXPS_SDJJ19_232652_B02_06_1b_rms-2.jpg" class="d-block w-100
height=900
width=300">
</div>
</div>

</div>
</div>


<div class="container mt-4">
<div class="row">

<?php
$res=$conn->query("select * from menu_items");

while($row=$res->fetch_assoc()){
?>

<div class="col-md-4 mb-3">
<div class="card shadow">

<img src="uploads/<?php echo $row['image']; ?>" height="200">

<div class="card-body">
<h5><?php echo $row['item_name']; ?></h5>
<p><?php echo $row['description']; ?></p>
<p><b>₹<?php echo $row['price']; ?></b></p>

<a href="update.php?id=<?php echo $row['id']; ?>" class="btn btn-warning">Edit</a>
<a href="delete.php?id=<?php echo $row['id']; ?>" class="btn btn-danger">Delete</a>
</div>

</div>
</div>

<?php } ?>

</div>
</div>


<div class="container mt-5">

<h3 class="text-center">Menu Table</h3>

<table class="table table-bordered text-center">

<thead class="table-header">
<tr>
<th>ID</th>
<th>Name</th>
<th>Price</th>
<th>Category</th>
</tr>
</thead>

<tbody>

<?php
$res=$conn->query("select * from menu_items");

while($row=$res->fetch_assoc()){
?>

<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['item_name']; ?></td>
<td><?php echo $row['price']; ?></td>
<td><?php echo $row['category']; ?></td>
</tr>

<?php } ?>

</tbody>

</table>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>