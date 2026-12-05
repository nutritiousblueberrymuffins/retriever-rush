<?php
//author: tony & erick

session_start();

$email = $_GET['email'];
$password = $_GET['password'];

$conn = mysqli_connect("studentdb-maria.gl.umbc.edu", "tonyn1", "tonyn1", "tonyn1");

/*
if (!$conn) {
   die("Connection failed: " . mysqli_connect_error());
}
else {
   echo "Connected successfully";
}
*/
$sql = "SELECT email, `password` FROM users WHERE email='$email' AND `password`='$password' ";

$query_for_user = mysqli_query($conn, $sql);

$user_has_account = mysqli_num_rows($query_for_user);

printf("Result set has %d rows.\n", $user_has_account);



if ($user_has_account == 1) {
    $_SESSION['email'] = $email;
    header('Location: ../food/marketplace.html');
    exit;
}

elseif ($user_has_account > 1){
    echo 'duplicate';
}
else { 
    header('Location: ../groceries/signup.html');
    exit;
}

?>