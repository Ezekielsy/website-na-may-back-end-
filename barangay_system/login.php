<?php
session_start();
include "db/config.php";
?>
<!DOCTYPE html>
<html>
<head>
  <title>Admin Login</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<nav class="navbar navbar-dark bg-dark">
  <div class="container">
    <span class="navbar-brand fw-bold">Barangay System</span>
  </div>
</nav>

<div class="container mt-5">
  <div class="row justify-content-center">
    <div class="col-md-4">

      <div class="card shadow rounded-4">
        <div class="card-body p-4">

          <h4 class="fw-bold text-center mb-3">Admin Login</h4>

          <form method="POST">
            <input type="text" name="user" class="form-control mb-3" placeholder="Username" required>
            <input type="password" name="pass" class="form-control mb-3" placeholder="Password" required>

            <button name="login" class="btn btn-dark w-100">Login</button>
          </form>

          <!-- REGISTER LINK -->
          <p class="text-center mt-3">
            No account?
            <a href="register.php">Register here</a>
          </p>

          <?php
          if (isset($_POST['login'])) {
            $u = $_POST['user'];
            $p = $_POST['pass'];

            $res = mysqli_query($conn,
              "SELECT * FROM users WHERE username='$u'");

            if (mysqli_num_rows($res)==1) {
              $row = mysqli_fetch_assoc($res);

              if ($row['is_verified']==0) {
                echo "<div class='alert alert-warning mt-3'>
                      Please verify your email first
                      </div>";
              } elseif (password_verify($p, $row['password'])) {
                $_SESSION['admin'] = $row['id'];
                header("Location: admin.php");
                exit();
              }
            }
            echo "<div class='alert alert-danger mt-3'>Invalid Login</div>";
          }
          ?>

        </div>
      </div>

    </div>
  </div>
</div>

</body>
</html>
