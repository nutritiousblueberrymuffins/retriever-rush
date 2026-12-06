<?php
//author: tony

session_start();

  if (!isset($_SESSION['email'])) {
      header('Location: ../groceries/login.html');
      exit;
  }

$conn = mysqli_connect("studentdb-maria.gl.umbc.edu", "tonyn1", "tonyn1", "tonyn1");

/*
if (!$conn) {
   die("Connection failed: " . mysqli_connect_error());
}
else {
   echo "Connected successfully";
}
*/

if (isset($_SESSION['user-session'])) {
	$_SESSION['user-session'] += 1;
}

else {
	$_SESSION['user-session'] = 1;
}

if(isset($_COOKIE["user"]))
{
	$user = $_COOKIE["user"];   
}

else
{
    setcookie("user","Jay Leno", time() + 3000);
    $user = 'guest';        
}


$searched = $_GET['food-query'];


$username = mysqli_real_escape_string($conn, $user);
$searched = mysqli_real_escape_string($conn, $searched);

$sql = "INSERT INTO search_results (username, searched)
       VALUES ('$username', '$searched')";


if ($searched) {
    mysqli_query($conn, $sql);   // save the search (used by suggest.php)
    echo "Welcome, " . $user . "!";
    echo "You entered. " . htmlspecialchars($searched);
    echo '<a href="menu.html">Menu. </a>';
    echo "Visits: " . $_SESSION['user-session'];
}




?>

