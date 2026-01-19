<?php
session_start();
if (!isset($_SESSION['admin'])) {
  header("Location: login.php");
  exit();
}

include "db/config.php";

/* COUNTS */
$pending = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS total FROM requests WHERE status='Pending'")
)['total'];

$approved = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS total FROM requests WHERE status='Approved'")
)['total'];

$released = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS total FROM requests WHERE status='Released'")
)['total'];
?>

<!DOCTYPE html>
<html>
<head>
  <title>Admin Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<nav class="navbar navbar-dark bg-dark">
  <div class="container d-flex justify-content-between">
    <span class="navbar-brand fw-bold">Barangay System</span>

    <div>
      <a href="change_password.php" class="btn btn-outline-light btn-sm me-2">Change Password</a>
      <form action="logout.php" method="POST" class="d-inline">
        <button class="btn btn-outline-light btn-sm">Logout</button>
      </form>
    </div>
  </div>
</nav>

<div class="container mt-4">
  <h4 class="fw-bold mb-3">Admin Dashboard</h4>

  <div class="row mb-4">
    <div class="col-md-4">
      <div class="card shadow text-center border-0">
        <div class="card-body">
          <h6 class="text-muted">Pending</h6>
          <h2 class="text-warning fw-bold"><?= $pending ?></h2>
        </div>
      </div>
    </div>

    <div class="col-md-4">
      <div class="card shadow text-center border-0">
        <div class="card-body">
          <h6 class="text-muted">Approved</h6>
          <h2 class="text-success fw-bold"><?= $approved ?></h2>
        </div>
      </div>
    </div>

    <div class="col-md-4">
      <div class="card shadow text-center border-0">
        <div class="card-body">
          <h6 class="text-muted">Released</h6>
          <h2 class="text-primary fw-bold"><?= $released ?></h2>
        </div>
      </div>
    </div>
  </div>

  <div class="card shadow rounded-4">
    <div class="card-body">

      <table class="table table-hover align-middle">
        <thead class="table-dark">
          <tr>
            <th>Control No</th>
            <th>Name</th>
            <th>Document</th>
            <th>Purpose</th>
            <th>Contact</th>
            <th>Status</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
        <?php
        $res = mysqli_query($conn, "SELECT * FROM requests ORDER BY id DESC");
        while ($row = mysqli_fetch_assoc($res)) {
          echo "<tr>
            <td>".htmlspecialchars($row['control_no'])."</td>
            <td>".htmlspecialchars($row['fullname'])."</td>
            <td>".htmlspecialchars($row['document_type'])."</td>
            <td style='max-width:250px;'>".htmlspecialchars($row['purpose'])."</td>
            <td>".htmlspecialchars($row['contact'])."</td>
            <td>";

          if ($row['status'] == "Pending")    echo "<span class='badge bg-warning'>Pending</span>";
          elseif ($row['status'] == "Approved")echo "<span class='badge bg-success'>Approved</span>";
          elseif ($row['status'] == "Released")echo "<span class='badge bg-primary'>Released</span>";
          elseif ($row['status'] == "Rejected")echo "<span class='badge bg-danger'>Rejected</span>";

          echo "</td>
            <td>
              <a href='update.php?id={$row['id']}' class='btn btn-sm btn-outline-primary'>Update</a>
            </td>
          </tr>";
        }
        ?>
        </tbody>
      </table>

    </div>
  </div>
</div>

<footer class="text-center mt-5 text-muted">
  © 2026 Barangay Document System
</footer>

</body>
</html>
