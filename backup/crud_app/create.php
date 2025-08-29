<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>My PHP CRUD</title>
  
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body class="bg-light">
  
  <?php include "db.php"; ?>

  <?php 
  if ($_SERVER['REQUEST_METHOD']=='POST'){
      $name = $_POST['name'];
      $email = $_POST['email'];

      $sql = "INSERT INTO users (name, email) VALUES ('$name', '$email')";
      mysqli_query($conn, $sql);

      header("Location: read.php");
      exit;
  }
  ?>

  <div class="container mt-5">
    <div class="row justify-content-center">
      <div class="col-md-6">
        <div class="card shadow">
          <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Create User</h4>
          </div>
          <div class="card-body">
            <form method="POST" action="">
              <div class="mb-3">
                <label for="name" class="form-label">Name</label>
                <input type="text" name="name" id="name" class="form-control" placeholder="Enter name" required>
              </div>
              <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" name="email" id="email" class="form-control" placeholder="Enter email" required>
              </div>
              <button type="submit" class="btn btn-success">Create User</button>
              <a href="read.php" class="btn btn-secondary">View Users</a>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>

</body>
</html>
