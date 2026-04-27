<?php
include "db.php";

if($_SERVER["REQUEST_METHOD"]=="POST"){
    $iname = $_POST["iname"];
    $desc = $_POST["desc"];
    $price = $_POST["price"];
    $category = $_POST["category"];
    $id = $_SESSION["id"];

    $sql = $conn -> prepare("insert into menu_items(item_name,description,price,user_id) values(?,?,?,?)");
    $sql -> bind_param("ssii",$iname,$desc,$price,$id);

    if($sql->execute()){
        header("Location:view.php");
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
    <nav class="navbar navbar-expand-sm navbar-light bg-light">
          <div class="container">
            <button class="navbar-toggler d-lg-none" type="button" data-bs-toggle="collapse" data-bs-target="#collapsibleNavId" aria-controls="collapsibleNavId"
                aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="collapsibleNavId">
                <ul class="navbar-nav me-auto mt-2 mt-lg-0">
                    <li class="nav-item">
                        <a class="nav-link" href="home.php" aria-current="page">Home <span class="visually-hidden">(current)</span></a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="#" aria-current="page">Add Menu Item <span class="visually-hidden">(current)</span></a>
                    </li>
                    <li class="nav-item active">
                        <a class="nav-link" href="view.php" aria-current="page">View Menu <span class="visually-hidden">(current)</span></a>
                    </li>
                    

                </ul>
                <form class="d-flex my-2 my-lg-0">
                    <a name="" id="" class="btn btn-primary mx-2" href="export.php" role="button">Export</a>
                    <a name="" id="" class="btn btn-danger mx-2" href="logout.php" role="button">Logout</a>
                </form>
            </div>
      </div>
    </nav>
    v
  </header>
  <main>
    <h1 class="text-center mt-4">Add Item</h1>
    <div class="container p-4 mt-4 border rounded shadow">
        <form action="" method="POST">
            <div class="mb-3">
              <label for="" class="form-label">Item Name</label>
              <input type="text"
                class="form-control" name="iname" id="" aria-describedby="helpId" placeholder="">
            </div>
            <div class="mb-3">
              <label for="" class="form-label">Description</label>
              <textarea class="form-control" name="desc" id="" rows="3"></textarea>
            </div>
            <div class="mb-3">
              <label for="" class="form-label">Price</label>
              <input type="number"
                class="form-control" name="price" id="" aria-describedby="helpId" placeholder="">
            </div>
            <div class="mb-3">
                <label for="" class="form-label">Category</label>
                <select class="form-select form-select-lg" name="category" id="">
                    <option selected>Select one</option>
                    <option value="starter">Starter</option>
                    <option value="main">Main Course</option>
                    <option value="dessert">Dessert</option>
                    <option value="drinks">Drinks</option>
                </select>
            </div>

            <div class="d-grid gap-2">
              <button type="submit" name="" id="" class="btn btn-primary">Add</button>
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