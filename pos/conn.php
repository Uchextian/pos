<?php
$msg = "";

$conn = mysqli_connect("localhost", "root", "", "pos");
if (!$conn) {
    $error = "Not connected".mysqli_error($conn);
    $msg = "<div class='alert alert-danger'>$error</div>";
}

?>