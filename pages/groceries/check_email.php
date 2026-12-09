<?php
// Author: Tony Nguyen - Ajax endpoint: is this email already registered?
$conn = mysqli_connect("studentdb-maria.gl.umbc.edu", "ME62770", "ME62770", "ME62770");
if (!$conn) {
    exit;
}

$email = isset($_GET['email']) ? trim($_GET['email']) : '';
$email = mysqli_real_escape_string($conn, $email);

$result = mysqli_query($conn, "SELECT id FROM users WHERE email='$email'");

if (mysqli_num_rows($result) > 0) {
    echo "taken";
} else {
    echo "available";
}

mysqli_close($conn);
?>
