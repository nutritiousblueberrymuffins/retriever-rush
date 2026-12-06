<?php
// Author: Tony Nguyen - Ajax endpoint: suggests past food searches as the user types
$conn = mysqli_connect("studentdb-maria.gl.umbc.edu", "tonyn1", "tonyn1", "tonyn1");
if (!$conn) {
    exit;
}

$q = isset($_GET['q']) ? trim($_GET['q']) : '';
if (strlen($q) < 2) {
    exit;
}

$q = mysqli_real_escape_string($conn, $q);
$sql = "SELECT DISTINCT searched FROM search_results
        WHERE searched LIKE '$q%' ORDER BY searched LIMIT 5";
$result = mysqli_query($conn, $sql);

while ($row = mysqli_fetch_array($result)) {
    echo $row['searched'] . "\n";
}

mysqli_close($conn);
?>
