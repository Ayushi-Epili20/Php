<?php
include 'db.php';
if($_SERVER["REQUEST_METHOD"]==="POST"){
    $Adminame=$_POST['adminame'];
    $Email=$_POST['email'];
    $Password=password_hash('[$_POST"password"]',PASSWORD_DEFAULT);
}
$sql=conn->prepare('INSERT INTO Restaurent VALUES WHERE= (?,?,?)');
$sql->bind_param('ssi', "$adminname, $email, $password");
if($sql->execute()){
    header("Location:login.php");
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

    <body><form action="" method="POST">
        <h3 class=text-align center>Registration!!!</h3>
        <div class="mb-3">
            <label for="" class="form-label">Adminame</label>
            <input
                type="text"
                class="form-control"
                name="adminname"
                id=""
                aria-describedby="helpId"
                placeholder=""
            />
        
        </div>
        <div class="mb-3">
            <label for="" class="form-label">Email</label>
            <input
                type="email"
                class="form-control"
                name="email"
                id=""
                aria-describedby="emailHelpId"
                placeholder="abc@mail.com"
            />
            
        </div>
        <div class="mb-3">
            <label for="" class="form-label">Password</label>
            <input
                type="password"
                class="form-control"
                name="password"
                id=""
                placeholder=""
            />
        </div>
        <button
            type="submit"
            class="btn btn-primary"
        >
            Submit
        </button>
        
        </form>
        
        
        
        <header>
            <!-- place navbar here -->
        </header>
        <main></main>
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
