<?php
include 'db.php';

$id=$_GET['id'];

$row=$conn->query("select * from menu_items where id=$id")->fetch_assoc();

if($_SERVER["REQUEST_METHOD"]==="POST"){

$name=$_POST["name"];
$price=$_POST["price"];
$category=$_POST["category"];

$sql=$conn->prepare("update menu_items set item_name=?,price=?,category=? where id=?");
$sql->bind_param("sdsi",$name,$price,$category,$id);

$sql->execute();

header("location:home.php");
}
?>
<!doctype html>
<html lang="en" data-bs-theme="light">
    <head>
        <title>Title</title>
        <!-- Required meta tags -->
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />

        <!-- Bootstrap CSS v5.3.8 -->
        <link
            href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
            rel="stylesheet"
            integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
            crossorigin="anonymous"
        />
    </head>

    <body>
        <header>
            <!-- place navbar here -->
        </header>
        <main>
            <form method="POST">

<input name="name" value="<?php echo $row['item_name']; ?>">
<input name="price" value="<?php echo $row['price']; ?>">
<input name="category" value="<?php echo $row['category']; ?>">

<button>Update</button>

</form>

        </main>
        <footer>
            <!-- place footer here -->
        </footer>
        <!-- Bootstrap JavaScript Bundle (includes Popper) -->
        <script
            src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
            integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
            crossorigin="anonymous"
        ></script>
    </body>
</html>


