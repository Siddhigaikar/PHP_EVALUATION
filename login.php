<?php
session_start();
include "db.php";

$error="";

if($_SERVER['REQUEST_METHOD']==="POST"){

    $email=$_POST["email"];
    $password=$_POST["password"];

    $sql=$conn->prepare("select id,password from users where email=?");
    $sql->bind_param('s',$email);
    $sql->execute();

    $sql->bind_result($id,$hashed_password);
    $sql->fetch();

    if(password_verify($password,$hashed_password)){
        $_SESSION["user_id"]=$id;
        header("location:home.php");
    }else{
        $error="Invalid Credentials";
    }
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
            <div class="container mt-5 border shadow p-4">
                <h2 class="text-center">Login</h2>
                <?php if($error!=""){ ?>
<div class="alert alert-danger"><?php echo $error; ?></div>
<?php } ?>
<form method="post">
    <div class="form-floating mb-3">
        <input
            type="email"
            class="form-control"
            name="email"
            id="formId1"
            placeholder=""
        />
        <label for="formId1">Email</label>
    </div>
    <div class="form-floating mb-3">
        <input
            type="password"
            class="form-control"
            name="password"
            id="formId1"
            placeholder=""
        />
        <label for="formId1">Password</label>
    </div>
    <button class="btn btn-success">Login</button>

    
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










