<?php
//author: tony
session_start();

$name = $_POST['name'];
$email = $_POST['email'];
$password = $_POST['password'];

$conn = mysqli_connect("studentdb-maria.gl.umbc.edu", "ME62770", "ME62770", "ME62770");


if (!$conn) {
   die("Connection failed: " . mysqli_connect_error());
}
else {
   echo "Connected successfully";
}


$sql1 = "SELECT email, `password` FROM users WHERE email='$email' AND `password`='$password' ";

$query_for_existing_account = mysqli_query($conn, $sql1);

$check_if_account_exists = mysqli_num_rows($query_for_existing_account);

if ($check_if_account_exists == 1) {
    echo 'account exists';
}

else {

    $sql2 = "INSERT INTO users (name, email, `password`) VALUES ('$name', '$email', '$password')";

    $created_account = mysqli_query($conn, $sql2);

    if ($created_account) {
        $_SESSION['email'] = $email;
        header('Location: groceries.html');
        exit;
    }

   else {
       echo 'sign-up failed';
   }

}

mysqli_close($conn);
?>