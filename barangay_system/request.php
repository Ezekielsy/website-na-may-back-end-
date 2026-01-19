<?php include "db/config.php"; ?>

<!DOCTYPE html>
<html>
<head>
  <title>Request Document</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">
  <div class="card shadow rounded-4">
    <div class="card-body">

      <h4 class="fw-bold mb-4">Barangay Document Request</h4>

      <form method="POST">

        <div class="mb-3">
          <label class="form-label">Full Name</label>
          <input type="text" name="fullname" class="form-control" required>
        </div>

        <div class="mb-3">
          <label class="form-label">Address</label>
          <textarea name="address" class="form-control" required></textarea>
        </div>

        <div class="mb-3">
          <label class="form-label">Contact Number</label>
          <input type="text" name="contact" class="form-control" required>
        </div>

        <div class="mb-3">
          <label class="form-label">Document Type</label>
          <select name="document_type" class="form-select" required>
            <option>Barangay Clearance</option>
            <option>Certificate of Residency</option>
            <option>Indigency Certificate</option>
          </select>
        </div>

        <div class="mb-3">
          <label class="form-label">Purpose</label>
          <textarea name="purpose" class="form-control" required></textarea>
        </div>

        <div class="mb-3">
          <label class="form-label">Valid ID Presented</label>
          <select name="valid_id" class="form-select" required>
            <option>Barangay ID</option>
            <option>National ID</option>
            <option>Voter's ID</option>
          </select>
        </div>

        <button name="submit" class="btn btn-primary w-100">
          Submit Request
        </button>

      </form>

    </div>
  </div>
</div>

</body>
</html>

<?php
if (isset($_POST['submit'])) {

  // Generate Control No
  $control_no = "BRGY-" . date("Y") . "-" . rand(10000,99999);

  mysqli_query($conn, "
    INSERT INTO requests
    (control_no, fullname, address, contact, document_type, purpose, valid_id)
    VALUES
    ('$control_no','$_POST[fullname]','$_POST[address]','$_POST[contact]',
     '$_POST[document_type]','$_POST[purpose]','$_POST[valid_id]')
  ");

  echo "<script>alert('Request submitted! Control No: $control_no');</script>";
}
?>
