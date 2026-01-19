<?php
include "db/config.php";
?>

<!DOCTYPE html>
<html>
<head>
  <title>Barangay Document Request</title>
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
    <div class="col-md-7">

      <div class="card shadow rounded-4">
        <div class="card-body p-4">

          <h4 class="fw-bold text-center mb-4">Request Barangay Document</h4>

          <form method="POST">

            <input type="text" name="fullname" class="form-control mb-3"
              placeholder="Full Name" required>

            <textarea name="address" class="form-control mb-3"
              placeholder="Complete Address" required></textarea>

            <input type="text" name="contact" class="form-control mb-3"
              placeholder="Contact Number" required>

            <select name="document_type" class="form-select mb-3" required>
              <option value="">-- Select Document --</option>
              <option>Barangay Clearance</option>
              <option>Certificate of Residency</option>
              <option>Indigency Certificate</option>
              <option>Business Permit</option>
            </select>

            <textarea name="purpose" class="form-control mb-3"
              placeholder="Purpose of Request" required></textarea>

            <select name="valid_id" class="form-select mb-3" required>
              <option value="">-- Valid ID Presented --</option>
              <option>Barangay ID</option>
              <option>National ID</option>
              <option>Voter's ID</option>
              <option>Driver's License</option>
            </select>

            <button name="submit" class="btn btn-primary w-100">Submit Request</button>

          </form>

          <?php
          if (isset($_POST['submit'])) {

            $control_no = "BRGY-" . date("Y") . "-" . rand(10000,99999);

            $fullname = mysqli_real_escape_string($conn, $_POST['fullname']);
            $address  = mysqli_real_escape_string($conn, $_POST['address']);
            $contact  = mysqli_real_escape_string($conn, $_POST['contact']);
            $document = mysqli_real_escape_string($conn, $_POST['document_type']);
            $purpose  = mysqli_real_escape_string($conn, $_POST['purpose']);
            $valid_id = mysqli_real_escape_string($conn, $_POST['valid_id']);

            $sql = "INSERT INTO requests
              (control_no, fullname, address, contact, document_type, purpose, valid_id)
              VALUES
              ('$control_no','$fullname','$address','$contact','$document','$purpose','$valid_id')";

            if (mysqli_query($conn, $sql)) {
              echo "<div class='alert alert-success mt-3 text-center'>
                <strong>Request Submitted!</strong><br>
                Your Control No: <b>$control_no</b>
              </div>";
            } else {
              echo "<div class='alert alert-danger mt-3'>
                Error: " . mysqli_error($conn) . "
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
