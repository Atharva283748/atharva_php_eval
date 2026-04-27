<?php
    include "db.php";

    if($_SERVER["REQUEST_METHOD"]=="POST"){
        $email =$_POST["email"];
        $password =$_POST["password"];


        if(empty($email)|| empty($password)){
            echo '<script>alert("All Feilds are required")</script>';
        }else {
            
            $sql = $conn -> prepare("select id,password from users where email=?");
            $sql -> bind_param("s",$email);

            $sql -> execute();
            $sql -> store_result();
            $sql -> bind_result($id,$db_pass);

            if($sql->fetch() && password_verify($password,$db_pass)){
                $_SESSION["id"]=$id;
                header("Location:home.php");
            }
        }

    }
?>

<!doctype html>
<html lang="en">

<head>
  <title>Title</title>
  <!-- Required meta tags -->
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

  <!-- Bootstrap CSS v5.2.1 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">

</head>

<body>
  <header>
    <!-- place navbar here -->
  </header>
  <main>
    <h1 class="text-center mt-4">Login Form</h1>
    <div class="container col-6 p-4 mt-4 border rounded shadow">
        <form method="POST">

            <div class="mb-3">
              <label for="" class="form-label">Email</label>
              <input type="email"
                class="form-control" name="email" id="" aria-describedby="helpId" placeholder="">
            </div>

            <div class="mb-3">
              <label for="" class="form-label">Password</label>
              <input type="password" class="form-control" name="password" id="" placeholder="">
            </div>

            <div class="d-grid gap-2">
              <button type="submit" name="" id="" class="btn btn-primary">Login</button>
            </div>
            

        </form>
    </div>
  </main>
  <footer>
    <!-- place footer here -->
  </footer>
  <!-- Bootstrap JavaScript Libraries -->
  <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
    integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous">
  </script>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.min.js"
    integrity="sha384-BBtl+eGJRgqQAUMxJ7pMwbEyER4l1g+O15P+16Ep7Q9Q+zqX6gSbd85u4mG4QzX+" crossorigin="anonymous">
  </script>
</body>

</html>