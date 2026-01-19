<?php include "db/config.php"; ?>
<!DOCTYPE html>
<html>
<head>
  <title>Track Request</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<nav class="navbar navbar-dark bg-dark">
  <div class="container">
    <span class="navbar-brand fw-bold">Barangay Document System</span>
  </div>
</nav>

<div class="container mt-5">
  <div class="row justify-content-center">
    <div class="col-md-4">

      <div class="card shadow rounded-4">
        <div class="card-body text-center">

          <h4 class="fw-bold mb-3">Track Your Request</h4>

          <form method="POST">
            <input type="text" name="code" class="form-control mb-3"
              placeholder="Enter Tracking Code" required>

            <button name="track" class="btn btn-success w-100">
              Track
            </button>
          </form>

          <?php
          if (isset($_POST['track'])) {
            $res = mysqli_query($conn,
              "SELECT status FROM requests WHERE tracking_code='$_POST[code]'");

            if (mysqli_num_rows($res)>0) {
              $row = mysqli_fetch_assoc($res);
              echo "<div class='alert alert-info mt-3'>
                Current Status: <b>{$row['status']}</b>
              </div>";
            } else {
              echo "<div class='alert alert-danger mt-3'>
                Invalid Tracking Code
              </div>";
            }
          }
          ?>

        </div>
      </div>

    </div>
  </div>
</div>

<footer class="text-center mt-5 text-muted">
  © 2026 Barangay Document System
</footer>

</body>
</html>
