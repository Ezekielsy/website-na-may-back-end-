<?php
include "db/config.php";
?>
<!DOCTYPE html>
<html>
<head>
  <title>Register</title>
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

          <h4 class="fw-bold text-center mb-3">Register Account</h4>

          <form method="POST">
            <input type="text" name="fullname" class="form-control mb-3" placeholder="Full Name" required>
            <input type="email" name="email" class="form-control mb-3" placeholder="Email" required>
            <input type="text" name="username" class="form-control mb-3" placeholder="Username" required>
            <input type="password" name="password" class="form-control mb-3" placeholder="Password" required>

            <button name="register" class="btn btn-primary w-100">Register</button>
          </form>

          <?php
          if (isset($_POST['register'])) {
            $code = md5(rand());
            $pass = password_hash($_POST['password'], PASSWORD_DEFAULT);

            mysqli_query($conn,
              "INSERT INTO users (fullname,email,username,password,verification_code)
               VALUES ('$_POST[fullname]','$_POST[email]','$_POST[username]','$pass','$code')"
            );

            // DEMO EMAIL (thesis friendly)
            echo "<div class='alert alert-info mt-3'>
              Verification Link:<br>
              <a href='verify.php?code=$code'>Click to Verify</a>
            </div>";
          }
          ?>

          <p class="text-center mt-3">
            <a href="login.php">Back to Login</a>
          </p>

        </div>
      </div>

    </div>
  </div>
</div>

</body>
</html>
