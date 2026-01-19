<?php
include "db/config.php";

$code = $_GET['code'];

$res = mysqli_query($conn,
  "SELECT * FROM users WHERE verification_code='$code'");

if (mysqli_num_rows($res)==1) {
  mysqli_query($conn,
    "UPDATE users SET is_verified=1 WHERE verification_code='$code'");
  echo "Email verified. <a href='login.php'>Login now</a>";
} else {
  echo "Invalid verification link";
}
?>
